<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     * Eloquent assumes the table is 'books' by default.
     *
     * @var string
     */
    protected $table = 'books';

    /**
     * The attributes that are mass assignable.
     * These fields can be set during creation or update (e.g., Book::create([...])).
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'title',
        'image',
        'description',
        'author',
        // 'id' is handled automatically by Eloquent as the primary key.
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'id' => 'integer',
        // Note: Title, image, description, and author are all strings by default.
    ];

    // You can add accessor or mutator methods here if needed, 
    // for example, to format the author's name.
}