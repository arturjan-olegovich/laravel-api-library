<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BookCopy extends Model
{
    protected $fillable = [
        'book_id',
        'inventory_number',
        'condition',
        'status',
    ];

    public function book(): BelongsTo {
        return $this->belongsTo(Book::class);
    }

    public function loans(): HasMany {
        return $this->hasMany(Loan::class);
    }
}
