<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Machine extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'status',
        'current_order_id',
        'unit_id',
    ];

    public function scopeByUnit($query)
    {
        return $query->orderBy('unit_id')->orderBy('name');
    }

    protected $casts = [
        'status' => 'string',
    ];

    public function currentOrder()
    {
        return $this->belongsTo(Order::class, 'current_order_id');
    }
}

