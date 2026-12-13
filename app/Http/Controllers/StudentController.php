<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class StudentController extends Controller
{
    // Menampilkan data siswa
    public function index(Request $request)
    {
        $query = User::where('role', 'siswa');

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('nis', 'like', "%{$search}%");
            });
        }

        $students = $query->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('admin.students.index', compact('students'));
    }

    // Menampilkan form tambah siswa
    public function create()
    {
        return view('admin.students.create');
    }

    // Menampilkan form edit siswa
    public function edit(User $student)
    {
        return view('admin.students.edit', compact('student'));
    }

    // Memperbarui data siswa
    public function update(Request $request, User $student)
    {
        abort_unless($student->role === 'siswa', 404);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'nis' => 'required|unique:users,nis,' . $student->id_user . ',id_user',
            'email' => 'required|email|unique:users,email,' . $student->id_user . ',id_user',
        ]);

        $student->update($validated);

        return redirect()->route('students.index')
            ->with('success', 'Data siswa berhasil diperbarui.');
    }

    // Menyimpan data siswa
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'nis' => 'required|unique:users,nis',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8',
        ]);

        $validated['password'] = Hash::make($validated['password']);
        $validated['role'] = 'siswa';

        User::create($validated);

        return redirect()->route('students.index')
            ->with('success', 'Data siswa berhasil ditambahkan.');
    }

    // Reset password siswa oleh Admin
    public function resetPassword(User $student)
    {
        abort_unless($student->role === 'siswa', 404);

        $temporaryPassword = Str::random(12);

        $student->password = Hash::make($temporaryPassword);
        $student->save();

        return redirect()->route('students.index')
            ->with('temporary_password', [
                'name' => $student->name,
                'password' => $temporaryPassword,
            ])
            ->with('success', 'Password siswa berhasil direset.');
    }

    // Menghapus data siswa
    public function destroy(User $student)
    {
        abort_unless($student->role === 'siswa', 404);

        $student->delete();

        return redirect()->route('students.index')
            ->with('success', 'Data siswa berhasil dihapus.');
    }
}