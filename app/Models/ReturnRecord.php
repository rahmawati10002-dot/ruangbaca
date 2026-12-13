<?php

namespace App\Models;

use App\Models\ReturnDetail;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ReturnRecord extends Model
{
    protected $table = 'returns';

    protected $primaryKey = 'id_return';

    protected $fillable = [
        'id_borrowing',
        'id_admin',
        'tanggal_pengembalian',
        'catatan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_pengembalian' => 'date',
        ];
    }

    public function borrowing(): BelongsTo
    {
        return $this->belongsTo(
            Borrowing::class,
            'id_borrowing',
            'id_borrowing'
        );
    }

    public function admin(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'id_admin',
            'id_user'
        );
    }

    public function details(): HasMany
    {
        return $this->hasMany(
            ReturnDetail::class,
            'id_return',
            'id_return'
        );
    }
}
