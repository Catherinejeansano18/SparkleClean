<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name',
        'sku',
        'description',
        'quantity',
        'price',
        'category',
    ];

    // Optional: If you want to format the price automatically when calling it
    public function getFormattedPriceAttribute()
    {
        return '$' . number_format($this->price, 2);
    }
}