<?php


namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Borrowing extends Model
{
   protected $fillable = ['book_id', 'member_id', 'borrowed_at', 'due_date', 'returned_at'];

    // Each borrowing belongs to one book
    public function book()
    {
        return $this->belongsTo(Book::class);
    }

    // Each borrowing belongs to one member
    public function member()
    {
        return $this->belongsTo(Member::class);
    }
}

