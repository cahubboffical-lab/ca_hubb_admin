@extends('layouts.main')

@section('title')
    {{ __('Inspection Payment Settings') }}
@endsection

@section('content')
<div class="page-content">
    <div class="page-header">
        <h3 class="page-title">
            {{ __('Inspection Payment Settings') }}
        </h3>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <form
        method="POST"
        action="{{ route('inspection-settings.payments.save') }}"
    >
        @csrf

        @php
            $providers = [
                'jazzcash' => [
                    'label' => 'JazzCash',
                    'method' => 'inspection_jazzcash',
                    'account_label' => 'Merchant / Account Number',
                ],
                'easypaisa' => [
                    'label' => 'EasyPaisa',
                    'method' => 'inspection_easypaisa',
                    'account_label' => 'Merchant / Account Number',
                ],
                'ubl' => [
                    'label' => 'UBL',
                    'method' => 'inspection_ubl',
                    'account_label' => 'Account Number / IBAN',
                ],
            ];
        @endphp

        @foreach($providers as $key => $provider)
            @php
                $config =
                    $configs[$provider['method']] ?? null;
            @endphp

            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">
                        {{ $provider['label'] }}
                    </h5>
                </div>

                <div class="card-body">
                    <div class="row">

                        <div class="col-md-6 mb-3">
                            <label class="form-label">
                                {{ $provider['account_label'] }}
                            </label>

                            <input
                                type="text"
                                class="form-control"
                                name="providers[{{ $key }}][account]"
                                value="{{ old(
                                    "providers.$key.account",
                                    $config?->additional_data_1
                                ) }}"
                            >
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">
                                {{ __('Account Title') }}
                            </label>

                            <input
                                type="text"
                                class="form-control"
                                name="providers[{{ $key }}][title]"
                                value="{{ old(
                                    "providers.$key.title",
                                    $config?->additional_data_2
                                ) }}"
                            >
                        </div>

                        @if($key !== 'ubl')

                            <div class="col-md-6 mb-3">
                                <label class="form-label">
                                    {{ __('Merchant/API Key') }}
                                </label>

                                <input
                                    type="text"
                                    class="form-control"
                                    name="providers[{{ $key }}][api_key]"
                                    value="{{ old(
                                        "providers.$key.api_key",
                                        $config?->api_key
                                    ) }}"
                                >
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">
                                    {{ __('Secret / Secure Hash') }}
                                </label>

                                <input
                                    type="password"
                                    class="form-control"
                                    name="providers[{{ $key }}][secret_key]"
                                    value="{{ old(
                                        "providers.$key.secret_key",
                                        $config?->secret_key
                                    ) }}"
                                >
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">
                                    {{ __('Username / Merchant ID') }}
                                </label>

                                <input
                                    type="text"
                                    class="form-control"
                                    name="providers[{{ $key }}][username]"
                                    value="{{ old(
                                        "providers.$key.username",
                                        $config?->username
                                    ) }}"
                                >
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">
                                    {{ __('Password') }}
                                </label>

                                <input
                                    type="password"
                                    class="form-control"
                                    name="providers[{{ $key }}][password]"
                                    value="{{ old(
                                        "providers.$key.password",
                                        $config?->password
                                    ) }}"
                                >
                            </div>

                        @endif

                        <div class="col-md-4 mb-3">
                            <label class="form-label">
                                {{ __('Mode') }}
                            </label>

                            <select
                                class="form-control"
                                name="providers[{{ $key }}][mode]"
                            >
                                <option
                                    value="sandbox"
                                    @selected(
                                        ($config?->payment_mode ?? 'sandbox')
                                        === 'sandbox'
                                    )
                                >
                                    Sandbox
                                </option>

                                <option
                                    value="live"
                                    @selected(
                                        $config?->payment_mode === 'live'
                                    )
                                >
                                    Live
                                </option>
                            </select>
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="form-label d-block">
                                {{ __('Enabled') }}
                            </label>

                            <input
                                type="checkbox"
                                name="providers[{{ $key }}][enabled]"
                                value="1"
                                @checked((bool) $config?->status)
                            >
                        </div>

                    </div>
                </div>
            </div>
        @endforeach

        <button
            type="submit"
            class="btn btn-primary"
        >
            {{ __('Save Payment Settings') }}
        </button>
    </form>
</div>
@endsection
