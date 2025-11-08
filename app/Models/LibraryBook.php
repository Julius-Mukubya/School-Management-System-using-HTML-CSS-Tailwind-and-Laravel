<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LibraryBook extends Model
{
    use HasFactory;

    protected $fillable = [
        'title', 'author', 'isbn', 'category', 'quantity', 'available'
    ];

    public function bookIssues()
    {
        return $this->hasMany(BookIssue::class, 'book_id');
    }
}
