<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 
        'slug', 
        'description'
    ];

    // Aloqa — bitta categoryda ko‘p productlar bo‘ladi
    public function products()
    {
        return $this->hasMany(Products::class);
    }
}
