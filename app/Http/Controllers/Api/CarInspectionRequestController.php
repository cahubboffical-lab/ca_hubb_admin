<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\StoreCarInspectionRequest;
use App\Models\CarInspectionRequest;
use App\Models\CarInspectionPriceRule;
use App\Models\ServicePackage;
use Illuminate\Http\Request;

class CarInspectionRequestController extends ServiceRequestController
{
    public function store(StoreCarInspectionRequest $request)
    {
        return $this->createRequest($request);
    }


    public function quote(Request $request)
    {
        $validated = $request->validate([
            'car_model_id' => ['required', 'integer', 'exists:car_models,id'],
            'service_package_id' => [
                'nullable',
                'integer',
                'exists:service_packages,id',
            ],
        ]);

        $package = null;

        if (! empty($validated['service_package_id'])) {
            $package = ServicePackage::query()
                ->whereKey($validated['service_package_id'])
                ->where('type', ServicePackage::TYPE_CAR_INSPECTION)
                ->first();
        }

        $rule = CarInspectionPriceRule::query()
            ->where('car_model_id', $validated['car_model_id'])
            ->where('is_active', true)
            ->where(function ($query) use ($validated) {
                if (! empty($validated['service_package_id'])) {
                    $query
                        ->where(
                            'service_package_id',
                            $validated['service_package_id']
                        )
                        ->orWhereNull('service_package_id');
                } else {
                    $query->whereNull('service_package_id');
                }
            })
            ->orderByRaw(
                'CASE WHEN service_package_id IS NULL THEN 1 ELSE 0 END'
            )
            ->first();

        $price = $rule
            ? (float) $rule->price
            : ($package ? (float) $package->price : 0);

        return response()->json([
            'error' => false,
            'message' => __('Inspection price fetched successfully.'),
            'data' => [
                'price' => $price,
                'currency' => 'PKR',
                'source' => $rule ? 'car_model_rule' : 'package_fallback',
                'car_model_id' => (int) $validated['car_model_id'],
                'service_package_id' =>
                    $validated['service_package_id'] ?? null,
            ],
        ]);
    }

    protected function modelClass(): string
    {
        return CarInspectionRequest::class;
    }
}
