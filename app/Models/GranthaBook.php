<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GranthaBook extends Model
{
    protected $table = 'grantha_books';

    protected $fillable = ['book_title', 'author_name', 'shelf_code', 'borrowed_on', 'borrower', 'returned', 'subject'];

    protected $casts = ['borrowed_on' => 'date', 'returned' => 'boolean'];
}
