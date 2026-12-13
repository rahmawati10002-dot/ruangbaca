<?php

namespace App\Models;

use App\Models\BorrowingDetail;
use App\Models\ReturnRecord;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Borrowing extends Model
{
    protected $table = 'borrowings';

    protected $primaryKey = 'id_borrowing';

    protected $fillable = [
        'id_user',
        'id_admin',
        'tanggal_pengajuan',
        'tanggal_jatuh_tempo',
        'tanggal_diproses',
        'status',
        'catatan',
    ];

    protected function casts(): array
{
    return [
        'tanggal_pengajuan' => 'date',
        'tanggal_jatuh_tempo' => 'date',
        'tanggal_diproses' => 'date',
    ];
}

    public function student(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }

    public function admin(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_admin', 'id_user');
    }

    public function details(): HasMany
    {
        return $this->hasMany(BorrowingDetail::class, 'id_borrowing', 'id_borrowing');
    }

    public function returns(): HasMany
    {
        return $this->hasMany(ReturnRecord::class, 'id_borrowing', 'id_borrowing');
    }
}
