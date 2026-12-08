<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Book extends Model
{
    protected $fillable = [
        'title',
        'isbn',
        'year',
        'publisher',
    ];

    public function authors(): BelongsToMany {
        return $this->belongsToMany(Author::class)->withTimestamps();
    }

    public function genres(): BelongsToMany {
        return $this->belongsToMany(Genre::class)->withTimestamps();
    }

    public function copies(): HasMany {
        return $this->hasMany(BookCopy::class);
    }
}
