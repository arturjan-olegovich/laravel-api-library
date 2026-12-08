<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Loan extends Model
{
    protected $fillable = [
        'reader_id',
        'book_copy_id',
        'issue_date',
        'due_date',
        'returned_at',
    ];

    public function reader(): BelongsTo {
        return $this->belongsTo(Reader::class);
    }

    public function bookCopy(): BelongsTo {
        return $this->belongsTo(BookCopy::class);
    }
}
