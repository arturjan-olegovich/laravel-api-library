<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Author extends Model
{

    protected $fillable = [
        'full_name',
        'birth_date',
        'country',
    ];

    public function books(): BelongsToMany {
        return $this->belongsToMany(Book::class)->withTimestamps();
    }
}
