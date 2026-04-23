<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    public function book(){
        return $this->hasMany(Category::class);
    }

    protected $fillable = [
        'name',
        'description'
    ];
}
