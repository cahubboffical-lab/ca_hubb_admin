<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class CarInspectionReport extends Model
{
    protected $fillable = [
        'car_inspection_request_id',
        'user_id',
        'verification_token',
        'status',
        'vehicle_make',
        'vehicle_model',
        'vehicle_variant',
        'registration_number',
        'chassis_number',
        'engine_number',
        'model_year',
        'mileage',
        'fuel_type',
        'transmission',
        'color',
        'registered_city',
        'inspection_city',
        'overall_score',
        'category_scores',
        'checklist',
        'item_evidence',
        'issues_summary',
        'body_map',
        'body_evidence',
        'images',
        'inspector_notes',
        'inspector_name',
        'inspected_at',
        'published_at',
    ];

    protected $casts = [
        'category_scores' => 'array',
        'checklist' => 'array',
        'item_evidence' => 'array',
        'issues_summary' => 'array',
        'body_map' => 'array',
        'body_evidence' => 'array',
        'images' => 'array',
        'inspected_at' => 'datetime',
        'published_at' => 'datetime',
        'overall_score' => 'float',
    ];

    protected static function booted(): void
    {
        static::creating(function (CarInspectionReport $report) {
            if (empty($report->verification_token)) {
                $report->verification_token = Str::random(48);
            }
        });
    }

    public function inspectionRequest()
    {
        return $this->belongsTo(
            CarInspectionRequest::class,
            'car_inspection_request_id'
        );
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
