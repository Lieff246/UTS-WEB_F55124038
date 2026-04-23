<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    public function category(){
        return $this->belongsTo(Category::class);
    }
    protected $fillable = [
    'category_id',
    'title',
    'author',
    'publish_year',
    'stock'
];
}
