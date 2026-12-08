@extends('layouts.main')

@section('title')
{{ __('Car Inspection Reports') }}
@endsection

@section('content')
<div class="content-wrapper">
<section class="content-header">
<div class="container-fluid d-flex justify-content-between align-items-center">
    <div>
        <h1>{{ __('Car Inspection Reports') }}</h1>
        <p class="text-muted mb-0">
            {{ __('Create, review and publish verified inspection reports.') }}
        </p>
    </div>

    @can('car-inspection-report-create')
    <a
        href="{{ route('car-inspection-reports.create') }}"
        class="btn btn-primary"
    >
        {{ __('Create Report') }}
    </a>
    @endcan
</div>
</section>

<section class="content">
<div class="card">
<div class="card-body">

@if(session('success'))
<div class="alert alert-success">
    {{ session('success') }}
</div>
@endif

<div class="table-responsive">
<table class="table table-bordered table-hover align-middle">
<thead>
<tr>
    <th>#</th>
    <th>{{ __('Vehicle') }}</th>
    <th>{{ __('Registration') }}</th>
    <th>{{ __('Score') }}</th>
    <th>{{ __('Status') }}</th>
    <th>{{ __('Inspector') }}</th>
    <th>{{ __('Actions') }}</th>
</tr>
</thead>

<tbody>
@forelse($reports as $report)
<tr>
    <td>{{ $report->id }}</td>

    <td>
        <strong>
            {{ trim(($report->vehicle_make ?? '') . ' ' . ($report->vehicle_model ?? '')) ?: '-' }}
        </strong>
        <div class="small text-muted">
            {{ $report->model_year ?: '-' }}
        </div>
    </td>

    <td>{{ $report->registration_number ?: '-' }}</td>

    <td>
        @if($report->overall_score !== null)
            <strong>{{ number_format($report->overall_score,1) }}/10</strong>
        @else
            -
        @endif
    </td>

    <td>
        <span class="badge bg-{{ $report->status === 'published' ? 'success' : 'secondary' }}">
            {{ ucfirst($report->status) }}
        </span>
    </td>

    <td>{{ $report->inspector_name ?: '-' }}</td>

    <td class="d-flex flex-wrap gap-1">
        @can('car-inspection-report-update')
        <a
            href="{{ route('car-inspection-reports.edit',$report) }}"
            class="btn btn-sm btn-outline-primary"
        >
            {{ __('Edit') }}
        </a>
        @endcan

        @if($report->status === 'published')
        <a
            href="{{ route('car-inspection-reports.public',$report->verification_token) }}"
            target="_blank"
            class="btn btn-sm btn-outline-dark"
        >
            {{ __('View') }}
        </a>
        @endif

        @can('car-inspection-report-publish')
            @if($report->status !== 'published')
            <form
                method="POST"
                action="{{ route('car-inspection-reports.publish',$report) }}"
            >
                @csrf
                <button class="btn btn-sm btn-success">
                    {{ __('Publish') }}
                </button>
            </form>
            @endif
        @endcan
    </td>
</tr>
@empty
<tr>
    <td colspan="7" class="text-center py-5 text-muted">
        {{ __('No inspection reports found.') }}
    </td>
</tr>
@endforelse
</tbody>
</table>
</div>

{{ $reports->links() }}

</div>
</div>
</section>
</div>
@endsection
