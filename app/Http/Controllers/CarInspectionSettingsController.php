<?php

namespace App\Http\Controllers;

use App\Models\CarInspectionPriceRule;
use App\Models\CarModel;
use App\Models\PaymentConfiguration;
use App\Models\ServicePackage;
use Illuminate\Http\Request;

class CarInspectionSettingsController extends Controller
{
    public function payments()
    {
        $configs = PaymentConfiguration::query()
            ->whereIn('payment_method', [
                'inspection_jazzcash',
                'inspection_easypaisa',
                'inspection_ubl',
            ])
            ->get()
            ->keyBy('payment_method');

        return view(
            'car_inspection_settings.payments',
            compact('configs')
        );
    }

    public function savePayments(Request $request)
    {
        $validated = $request->validate([
            'providers' => ['required', 'array'],

            'providers.jazzcash.account' =>
                ['nullable', 'string', 'max:100'],
            'providers.jazzcash.title' =>
                ['nullable', 'string', 'max:150'],
            'providers.jazzcash.api_key' =>
                ['nullable', 'string', 'max:500'],
            'providers.jazzcash.secret_key' =>
                ['nullable', 'string', 'max:500'],
            'providers.jazzcash.username' =>
                ['nullable', 'string', 'max:255'],
            'providers.jazzcash.password' =>
                ['nullable', 'string', 'max:255'],

            'providers.easypaisa.account' =>
                ['nullable', 'string', 'max:100'],
            'providers.easypaisa.title' =>
                ['nullable', 'string', 'max:150'],
            'providers.easypaisa.api_key' =>
                ['nullable', 'string', 'max:500'],
            'providers.easypaisa.secret_key' =>
                ['nullable', 'string', 'max:500'],
            'providers.easypaisa.username' =>
                ['nullable', 'string', 'max:255'],
            'providers.easypaisa.password' =>
                ['nullable', 'string', 'max:255'],

            'providers.ubl.account' =>
                ['nullable', 'string', 'max:100'],
            'providers.ubl.title' =>
                ['nullable', 'string', 'max:150'],
        ]);

        foreach (
            [
                'jazzcash' => 'inspection_jazzcash',
                'easypaisa' => 'inspection_easypaisa',
                'ubl' => 'inspection_ubl',
            ]
            as $key => $method
        ) {
            $row = $validated['providers'][$key] ?? [];

            PaymentConfiguration::updateOrCreate(
                ['payment_method' => $method],
                [
                    'additional_data_1' =>
                        trim((string) ($row['account'] ?? '')),

                    'additional_data_2' =>
                        trim((string) ($row['title'] ?? '')),

                    'api_key' =>
                        $row['api_key'] ?? null,

                    'secret_key' =>
                        $row['secret_key'] ?? null,

                    'username' =>
                        $row['username'] ?? null,

                    'password' =>
                        $row['password'] ?? null,

                    'currency_code' => 'PKR',

                    'status' =>
                        $request->boolean(
                            "providers.$key.enabled"
                        )
                            ? 1
                            : 0,

                    'payment_mode' =>
                        $request->input(
                            "providers.$key.mode",
                            'sandbox'
                        ),
                ]
            );
        }

        return back()->with(
            'success',
            __('Inspection payment settings saved.')
        );
    }

    public function prices()
    {
        $rules = CarInspectionPriceRule::query()
            ->with(['carModel', 'servicePackage'])
            ->latest('id')
            ->get();

        $cars = CarModel::query()
            ->orderBy('brand_name')
            ->orderBy('name')
            ->get();

        $packages = ServicePackage::query()
            ->where(
                'type',
                ServicePackage::TYPE_CAR_INSPECTION
            )
            ->orderBy('name')
            ->get();

        return view(
            'car_inspection_settings.prices',
            compact('rules', 'cars', 'packages')
        );
    }

    public function savePrice(Request $request)
    {
        $validated = $request->validate([
            'car_model_id' =>
                ['required', 'integer', 'exists:car_models,id'],

            'service_package_id' =>
                ['nullable', 'integer', 'exists:service_packages,id'],

            'price' =>
                ['required', 'numeric', 'min:0'],
        ]);

        if (! empty($validated['service_package_id'])) {
            ServicePackage::query()
                ->whereKey($validated['service_package_id'])
                ->where(
                    'type',
                    ServicePackage::TYPE_CAR_INSPECTION
                )
                ->firstOrFail();
        }

        CarInspectionPriceRule::updateOrCreate(
            [
                'car_model_id' =>
                    $validated['car_model_id'],

                'service_package_id' =>
                    $validated['service_package_id'] ?? null,
            ],
            [
                'price' => $validated['price'],
                'is_active' => true,
            ]
        );

        return back()->with(
            'success',
            __('Inspection price saved.')
        );
    }

    public function deletePrice(
        CarInspectionPriceRule $rule
    ) {
        $rule->delete();

        return back()->with(
            'success',
            __('Inspection price removed.')
        );
    }
}
