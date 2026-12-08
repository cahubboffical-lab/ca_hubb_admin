<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreServiceRequestRequest;
use App\Models\ServicePackage;
use App\Models\CarInspectionPriceRule;
use App\Models\ServiceRequest;
use App\Models\PaymentTransaction;
use Illuminate\Support\Facades\DB;
use Throwable;

abstract class ServiceRequestController extends Controller
{
    /** @return class-string<ServiceRequest> */
    abstract protected function modelClass(): string;

    protected function createRequest(StoreServiceRequestRequest $request)
    {
        try {
            $user = $request->user();
            $modelClass = $this->modelClass();

            $serviceRequest = DB::transaction(function () use (
                $request,
                $user,
                $modelClass
            ) {
                $data = $request->validated();

                if (
                    ($data['payment_method'] ?? null) === 'bankTransfer' &&
                    method_exists($modelClass, 'serviceType')
                ) {
                    $data['payment_status'] = 'pending_payment';
                }

                /** @var ServiceRequest $serviceRequest */
                $serviceRequest = $modelClass::create($data + [
                    'user_id' => $user->id,
                    'status' => ServiceRequest::STATUS_PENDING,
                ]);

                if (
                    $serviceRequest->serviceType() === ServicePackage::TYPE_CAR_INSPECTION &&
                    ($serviceRequest->payment_method ?? null) === 'bankTransfer'
                ) {
                    $amount = (float) ($serviceRequest->service_charge ?? 0);

                    if ($amount <= 0 && $serviceRequest->servicePackage) {
                        $amount = (float) $serviceRequest->servicePackage->price;
                    }

                    $transaction = PaymentTransaction::create([
                        'user_id' => $user->id,
                        'package_id' => null,
                        'car_inspection_request_id' => $serviceRequest->id,
                        'amount' => $amount,
                        'payment_gateway' => 'BankTransfer',
                        'payment_status' => 'pending',
                        'order_id' => 'inspection-' . $serviceRequest->id . '-' . uniqid(),
                    ]);

                    $serviceRequest->update([
                        'payment_reference' => (string) $transaction->id,
                        'payment_status' => 'pending_payment',
                    ]);
                }

                return $serviceRequest->fresh();
            });

            return response()->json([
                'error' => false,
                'message' => $serviceRequest->serviceType() === ServicePackage::TYPE_CAR_INSPECTION
                    ? __('Booking created. Please upload your bank transfer receipt.')
                    : __('Service request submitted successfully.'),
                'data' => $this->responseData($serviceRequest),
            ], 201);
        } catch (Throwable $exception) {
            report($exception);

            return response()->json([
                'error' => true,
                'message' => __('Unable to submit the service request. Please try again.'),
            ], 500);
        }
    }

    private function responseData(ServiceRequest $serviceRequest): array
    {
        $data = [
            'id' => $serviceRequest->id,
            'service_type' => $serviceRequest->serviceType(),
            'service_package_id' => $serviceRequest->service_package_id,
            'service_charge' => $serviceRequest->service_charge,
            'payment_method' => $serviceRequest->payment_method,
            'payment_reference' => $serviceRequest->payment_reference,
            'payment_status' => $serviceRequest->payment_status,
            'full_name' => $serviceRequest->full_name,
            'phone_number' => $serviceRequest->phone_number,
            'city_id' => $serviceRequest->city_id,
            'car_model_id' => $serviceRequest->car_model_id,
            'model_year' => $serviceRequest->model_year,
            'car_variant' => $serviceRequest->car_variant,
            'car_condition' => $serviceRequest->car_condition,
            'inspection_location_type' => $serviceRequest->inspection_location_type,
            'payment_mobile' => $serviceRequest->payment_mobile,
            'visit_area' => $serviceRequest->visit_area,
            'visit_date' => $serviceRequest->visit_date?->format('Y-m-d'),
            'visit_start_time' => $serviceRequest->visit_start_time,
            'visit_end_time' => $serviceRequest->visit_end_time,
            'status' => $serviceRequest->status,
            'created_at' => $serviceRequest->created_at?->toIso8601String(),
        ];

        if ($serviceRequest->serviceType() === ServicePackage::TYPE_SELL_FOR_ME) {
            $data['registration_area'] = $serviceRequest->registration_area;
        }

        return $data;
    }
}
