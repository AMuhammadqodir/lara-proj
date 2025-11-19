<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Carts extends Model
{
    use HasFactory;
    protected $fillable = [
        'user_id',
        'product_id',
        'quantity',
    ];

    /**
     * Har bir Cart elementi bir foydalanuvchiga tegishli
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Har bir Cart elementi bitta mahsulotga tegishli
     */
    public function product()
    {
        return $this->belongsTo(Products::class);
    }
}
