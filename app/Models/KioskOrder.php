<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KioskOrder extends Model
{
    use HasFactory;

protected $fillable = [
        'unique_id',
        'customer_name',
        'phone',
        'service_type',
        'addons',
        'status',
        'total_price',
        'actual_weight',
    ];

    protected $casts = [
        'addons' => 'array',
        'total_price' => 'decimal:2',
    ];

    /**
     * Generate a unique ID for kiosk orders
     * Format: SPK-YYYYMMDD-XXXX
     */
    public static function generateUniqueId()
    {
        $date = now()->format('Ymd');
        $prefix = "SPK-{$date}-";

        // Get the last order for today
        $lastOrder = self::where('unique_id', 'like', "{$prefix}%")
            ->orderBy('unique_id', 'desc')
            ->first();

        if ($lastOrder) {
            // Extract the number part and increment
            $lastNumber = (int) substr($lastOrder->unique_id, -4);
            $newNumber = str_pad($lastNumber + 1, 4, '0', STR_PAD_LEFT);
        } else {
            // First order of the day
            $newNumber = '0001';
        }

        return $prefix . $newNumber;
    }

    /**
     * Calculate total price based on service and addons
     */
    public static function calculatePrice($serviceType, $addons)
    {
        $price = 0;

        // Base service prices
        $servicePrices = [
            'Wash' => 150,
            'Dry' => 100,
            'Wash & Dry' => 220,
        ];

        $price += $servicePrices[$serviceType] ?? 0;

        // Add-on prices
        $addonPrices = [
            'fabcon' => 30,
            'detergent' => 25,
            'bleach' => 20,
        ];

        if ($addons) {
            foreach ($addons as $addon => $quantity) {
                $price += ($addonPrices[$addon] ?? 0) * $quantity;
            }
        }

        return $price;
    }
}
