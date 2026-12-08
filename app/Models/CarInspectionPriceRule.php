<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CarInspectionPriceRule extends Model
{
    protected $fillable = [
        'car_model_id',
        'service_package_id',
        'price',
        'is_active',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'is_active' => 'boolean',
    ];
    public function carModel()
    {
        return $this->belongsTo(
            \App\Models\CarModel::class
        );
    }

    public function servicePackage()
    {
        return $this->belongsTo(
            \App\Models\ServicePackage::class
        );
    }
}

