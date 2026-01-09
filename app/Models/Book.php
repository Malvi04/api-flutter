<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    protected $fillable = [
        'title',
        'cover',
        'author',
        'category_id',
        'pages',
        'year',
        'stock'
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // url cover untuk peluter 

    public function getConverAttribute()
    {
        return $this->cover? url('storage/books/' . $this-cover) : null;
    }
}
