<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Member extends Model
{
    // Fields allowed for mass assignment
   protected $fillable = ['code', 'name', 'email', 'phone', 'joined_at'];

    // Automatically cast joined_at string from DB into a Carbon date object
    protected $casts = [
        'joined_at' => 'date',
    ];

    // One member can have many borrowing records
    public function borrowings()
    {
        return $this->hasMany(Borrowing::class);
    }
}
