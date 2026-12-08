@extends('layouts.main')

@section('title')
    {{ __('Car Inspection Prices') }}
@endsection

@section('content')
<div class="page-content">

    <div class="page-header">
        <h3 class="page-title">
            {{ __('Car Inspection Prices') }}
        </h3>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card mb-4">
        <div class="card-header">
            <h5 class="mb-0">
                {{ __('Add / Update Car Price') }}
            </h5>
        </div>

        <div class="card-body">
            <form
                method="POST"
                action="{{ route('inspection-settings.prices.save') }}"
            >
                @csrf

                <div class="row">

                    <div class="col-md-4 mb-3">
                        <label class="form-label">
                            {{ __('Car Model') }}
                        </label>

                        <select
                            class="form-control"
                            name="car_model_id"
                            required
                        >
                            <option value="">
                                {{ __('Select Car') }}
                            </option>

                            @foreach($cars as $car)
                                <option value="{{ $car->id }}">
                                    {{ trim(
                                        ($car->brand_name ?? '')
                                        .' '
                                        .($car->name ?? '')
                                    ) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">
                            {{ __('Inspection Package') }}
                        </label>

                        <select
                            class="form-control"
                            name="service_package_id"
                        >
                            <option value="">
                                {{ __('All / Default Package') }}
                            </option>

                            @foreach($packages as $package)
                                <option value="{{ $package->id }}">
                                    {{ $package->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">
                            {{ __('Price (PKR)') }}
                        </label>

                        <input
                            type="number"
                            step="0.01"
                            min="0"
                            class="form-control"
                            name="price"
                            required
                        >
                    </div>
                </div>

                <button
                    type="submit"
                    class="btn btn-primary"
                >
                    {{ __('Save Price') }}
                </button>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">
                {{ __('Configured Prices') }}
            </h5>
        </div>

        <div class="card-body table-responsive">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Car</th>
                        <th>Package</th>
                        <th>Price</th>
                        <th></th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($rules as $rule)
                        <tr>
                            <td>{{ $rule->id }}</td>

                            <td>
                                {{
                                    trim(
                                        ($rule->carModel?->brand_name ?? '')
                                        .' '
                                        .($rule->carModel?->name ?? '')
                                    )
                                }}
                            </td>

                            <td>
                                {{
                                    $rule->servicePackage?->name
                                    ?? __('Default')
                                }}
                            </td>

                            <td>
                                PKR {{
                                    number_format(
                                        (float) $rule->price,
                                        2
                                    )
                                }}
                            </td>

                            <td>
                                <form
                                    method="POST"
                                    action="{{
                                        route(
                                            'inspection-settings.prices.delete',
                                            $rule
                                        )
                                    }}"
                                >
                                    @csrf
                                    @method('DELETE')

                                    <button
                                        type="submit"
                                        class="btn btn-sm btn-danger"
                                    >
                                        {{ __('Delete') }}
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td
                                colspan="5"
                                class="text-center"
                            >
                                {{ __('No custom prices yet.') }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
