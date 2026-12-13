<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReturnDetail extends Model
{
    protected $table = 'return_details';

    protected $primaryKey = 'id_return_detail';

    protected $fillable = [
        'id_return',
        'id_detail',
        'jumlah_dikembalikan',
        'kondisi_buku',
    ];

    public function returnRecord(): BelongsTo
    {
        return $this->belongsTo(
            ReturnRecord::class,
            'id_return',
            'id_return'
        );
    }

    public function borrowingDetail(): BelongsTo
    {
        return $this->belongsTo(
            BorrowingDetail::class,
            'id_detail',
            'id_detail'
        );
    }
}
