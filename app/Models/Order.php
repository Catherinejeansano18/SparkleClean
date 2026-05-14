<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_name',
        'service_type',
        'total_price',
        'notes',
        'status',
        'weight',
        'phone',
        'machine_id',
    ];

    public function machine()
    {
        return $this->belongsTo(Machine::class);
    }
}
