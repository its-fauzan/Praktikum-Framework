<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Book extends Model
{
    protected $table = 'books';
    protected $fillable = ['judul'];

    public function peminjaman(): HasMany
    {
        return $this->hasMany(Peminjaman::class, 'book_id');
    }
}
