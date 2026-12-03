<?php

namespace App\Models;



use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Book extends Model
{
   // Allow mass assignment for these columns
    protected $fillable = ['isbn', 'title', 'author', 'category', 'year', 'copies', 'shelf'];

    // One book can have many borrowing records
    public function borrowings(): HasMany
    {
        return $this->hasMany(Borrowing::class);
    }
}
