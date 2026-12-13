<?php

namespace App\Models;

use App\Models\ReturnDetail;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BorrowingDetail extends Model
{
    protected $table = 'borrowing_details';

    protected $primaryKey = 'id_detail';

    protected $fillable = [
        'id_borrowing',
        'id_book',
        'jumlah',
        'status_item',
    ];

    public function borrowing(): BelongsTo
    {
        return $this->belongsTo(
            Borrowing::class,
            'id_borrowing',
            'id_borrowing'
        );
    }

    public function book(): BelongsTo
    {
        return $this->belongsTo(
            Book::class,
            'id_book',
            'id_book'
        );
    }

    public function returnDetails(): HasMany
    {
        return $this->hasMany(
            ReturnDetail::class,
            'id_detail',
            'id_detail'
        );
    }
}
