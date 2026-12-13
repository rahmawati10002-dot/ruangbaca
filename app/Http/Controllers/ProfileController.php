<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    // Menampilkan halaman profil siswa
    public function index()
    {
        $user = Auth::user();

        if (!$user instanceof User) {
            abort(403);
        }

        return view('siswa.profile.index', compact('user'));
    }

    // Menyimpan perubahan data profil siswa
    public function update(Request $request)
    {
        $user = Auth::user();

        if (!$user instanceof User) {
            abort(403);
        }

        // Validasi data profil
        $validated = $request->validate([
            'name' => 'required|string|max:255',

            'nis' => [
                'nullable',
                'string',
                Rule::unique('users', 'nis')
                    ->ignore($user->id_user, 'id_user'),
            ],

            'email' => [
                'required',
                'email',
                Rule::unique('users', 'email')
                    ->ignore($user->id_user, 'id_user'),
            ],

            'foto_profil' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
        ]);

        // Memperbarui data profil
        $user->name = $validated['name'];
        $user->nis = $validated['nis'] ?? null;
        $user->email = $validated['email'];

        // Memproses foto profil baru
        if ($request->hasFile('foto_profil')) {

            $fotoLama = $user->foto_profil;

            $fotoBaru = $request->file('foto_profil')
                ->store('foto-profil', 'public');

            if (!$fotoBaru) {
                return back()->withErrors([
                    'foto_profil' => 'Foto gagal disimpan.',
                ])->withInput();
            }

            $user->foto_profil = $fotoBaru;

            $user->save();

            // Menghapus foto lama setelah foto baru tersimpan
            if ($fotoLama) {
                Storage::disk('public')->delete($fotoLama);
            }

        } else {
            $user->save();
        }

        return redirect()
            ->route('siswa.profile.index')
            ->with('success', 'Profil berhasil diperbarui.');
    }

    // Mengubah password siswa
    public function updatePassword(Request $request)
    {
        $user = Auth::user();

        if (!$user instanceof User) {
            abort(403);
        }

        // Validasi password lama dan password baru
        $validated = $request->validate([
            'current_password' => [
                'required',
                'current_password',
            ],

            'password' => [
                'required',
                'string',
                'min:8',
                'confirmed',
            ],
        ], [
            'current_password.required' =>
                'Password lama wajib diisi.',

            'current_password.current_password' =>
                'Password lama tidak sesuai.',

            'password.required' =>
                'Password baru wajib diisi.',

            'password.min' =>
                'Password baru minimal 8 karakter.',

            'password.confirmed' =>
                'Konfirmasi password tidak sama.',
        ]);

        // Simpan password baru dalam bentuk hash
        $user->password = Hash::make($validated['password']);
        $user->save();

        return redirect()
            ->route('siswa.profile.index')
            ->with('password_success', 'Password berhasil diperbarui.');
    }
}
