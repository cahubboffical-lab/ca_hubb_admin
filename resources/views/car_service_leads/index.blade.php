@extends('layouts.main')

@section('title')
    {{ __('Car Inspection Leads') }}
@endsection

@section('content')
<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <h1>{{ __('Car Inspection Leads') }}</h1>
            <p class="text-muted mb-0">
                {{ __('Users who opened a car inspection flow, even if they did not submit the form.') }}
            </p>
        </div>
    </section>

    <section class="content">
        <div class="card">
            <div class="card-body">

                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                <form method="GET" class="row g-2 mb-3">
                    <div class="col-md-5">
                        <input
                            type="text"
                            name="search"
                            value="{{ request('search') }}"
                            class="form-control"
                            placeholder="{{ __('Search name, mobile or email') }}"
                        >
                    </div>

                    <div class="col-md-4">
                        <select name="status" class="form-control">
                            <option value="">{{ __('All Statuses') }}</option>
                            @foreach([
                                'opened' => 'Opened',
                                'details_started' => 'Details Started',
                                'booked' => 'Booked',
                                'contacted' => 'Contacted',
                                'inspection_scheduled' => 'Inspection Scheduled',
                                'inspected' => 'Inspected',
                                'report_ready' => 'Report Ready',
                                'cancelled' => 'Cancelled',
                            ] as $value => $label)
                                <option value="{{ $value }}"
                                    @selected(request('status') === $value)>
                                    {{ __($label) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-3">
                        <button class="btn btn-primary w-100">
                            {{ __('Filter') }}
                        </button>
                    </div>
                </form>

                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>{{ __('Customer') }}</th>
                                <th>{{ __('Mobile') }}</th>
                                <th>{{ __('Email') }}</th>
                                <th>{{ __('Service') }}</th>
                                <th>{{ __('Opened') }}</th>
                                <th>{{ __('Status') }}</th>
                            </tr>
                        </thead>

                        <tbody>
                        @forelse($leads as $lead)
                            <tr>
                                <td>{{ $lead->id }}</td>
                                <td>{{ $lead->name ?: '-' }}</td>
                                <td>{{ $lead->mobile ?: '-' }}</td>
                                <td>{{ $lead->email ?: '-' }}</td>
                                <td>{{ ucwords(str_replace('_', ' ', $lead->service_type)) }}</td>
                                <td>{{ optional($lead->last_opened_at)->format('d M Y h:i A') }}</td>
                                <td>
                                    @can('car-inspection-lead-update')
                                        <form method="POST"
                                              action="{{ route('car-inspection-leads.update', $lead) }}">
                                            @csrf
                                            @method('PATCH')

                                            <select
                                                name="status"
                                                class="form-control"
                                                onchange="this.form.submit()"
                                            >
                                                @foreach([
                                                    'opened' => 'Opened',
                                                    'details_started' => 'Details Started',
                                                    'booked' => 'Booked',
                                                    'contacted' => 'Contacted',
                                                    'inspection_scheduled' => 'Inspection Scheduled',
                                                    'inspected' => 'Inspected',
                                                    'report_ready' => 'Report Ready',
                                                    'cancelled' => 'Cancelled',
                                                ] as $value => $label)
                                                    <option value="{{ $value }}"
                                                        @selected($lead->status === $value)>
                                                        {{ __($label) }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </form>
                                    @else
                                        {{ ucwords(str_replace('_', ' ', $lead->status)) }}
                                    @endcan
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5 text-muted">
                                    {{ __('No car inspection leads found.') }}
                                </td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-3">
                    {{ $leads->links() }}
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
