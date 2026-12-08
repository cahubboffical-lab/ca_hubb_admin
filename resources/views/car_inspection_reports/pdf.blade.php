<!doctype html>
<html>
<head>
<meta charset="utf-8">
<style>
body {
    font-family: DejaVu Sans, sans-serif;
    color:#1f2937;
    font-size:12px;
}
.header {
    background:#111827;
    color:white;
    padding:20px;
    border-radius:8px;
}
.score {
    font-size:28px;
    font-weight:bold;
    color:#d6aa42;
}
.section {
    margin-top:18px;
    padding:14px;
    border:1px solid #e5e7eb;
    border-radius:8px;
}
table {
    width:100%;
    border-collapse:collapse;
}
td,th {
    padding:7px;
    border-bottom:1px solid #eee;
    text-align:left;
}
.pass { color:#17834c; }
.warning { color:#b7791f; }
.fail { color:#c53030; }

@media print {
    .no-print {
        display:none !important;
    }

    body {
        margin:0;
    }
}
</style>

</head>

<body>

<div class="no-print" style="
    max-width:900px;
    margin:15px auto;
    text-align:right;
">
    <button
        onclick="window.print()"
        style="
            background:#111827;
            color:white;
            border:0;
            padding:12px 18px;
            border-radius:8px;
            cursor:pointer;
            font-weight:700;
        "
    >
        Save as PDF / Print
    </button>
</div>


<div class="header">
    <div>CA HUBB VERIFIED VEHICLE INSPECTION</div>

    <h1>
        {{ trim(($report->vehicle_make ?? '') . ' ' . ($report->vehicle_model ?? '')) }}
    </h1>

    <div>
        {{ $report->vehicle_variant }}
        @if($report->model_year)
            • {{ $report->model_year }}
        @endif
    </div>

    <div class="score">
        {{ number_format($report->overall_score ?? 0,1) }}/10
    </div>
</div>

<div class="section">
<h2>Vehicle Details</h2>

<table>
<tr>
    <th>Registration</th>
    <td>{{ $report->registration_number ?: '-' }}</td>
    <th>Mileage</th>
    <td>{{ $report->mileage ? number_format($report->mileage).' km' : '-' }}</td>
</tr>

<tr>
    <th>Fuel</th>
    <td>{{ $report->fuel_type ?: '-' }}</td>
    <th>Transmission</th>
    <td>{{ $report->transmission ?: '-' }}</td>
</tr>

<tr>
    <th>Color</th>
    <td>{{ $report->color ?: '-' }}</td>
    <th>Inspection City</th>
    <td>{{ $report->inspection_city ?: '-' }}</td>
</tr>

<tr>
    <th>Inspection Date</th>
    <td>{{ optional($report->inspected_at)->format('d M Y') ?: '-' }}</td>
    <th>Inspector</th>
    <td>{{ $report->inspector_name ?: '-' }}</td>
</tr>
</table>
</div>

<div class="section">
<h2>Condition Scores</h2>

<table>
@foreach(($report->category_scores ?? []) as $key => $value)
<tr>
    <td>{{ ucwords(str_replace('_',' ',$key)) }}</td>
    <td><strong>{{ number_format((float)$value,0) }}%</strong></td>
</tr>
@endforeach
</table>
</div>


@if(!empty($report->body_map))
<div class="section">

<h2>Body & Paint Condition</h2>

<table>
@foreach($report->body_map as $panel => $detail)
<tr>
    <td>
        {{ ucwords(str_replace('_',' ',$panel)) }}
    </td>

    <td>
        <strong>
            {{ ucwords(str_replace('_',' ',$detail['status'] ?? 'original')) }}
        </strong>

        @if(!empty($detail['note']))
            <br>
            <small>{{ $detail['note'] }}</small>
        @endif
    </td>
</tr>
@endforeach
</table>

</div>
@endif

@if(!empty($report->issues_summary))
<div class="section">
<h2>Issues Found</h2>

@foreach($report->issues_summary as $issue)
<p>
    <strong>{{ $issue['title'] ?? $issue['name'] ?? 'Issue' }}</strong>

    @if(!empty($issue['note']))
        — {{ $issue['note'] }}
    @endif
</p>
@endforeach
</div>
@endif

<div class="section">
<h2>Detailed Inspection</h2>

@foreach(($report->checklist ?? []) as $section)
<h3>{{ $section['section'] ?? 'Inspection' }}</h3>

<table>
@foreach(($section['items'] ?? []) as $item)
@php
$status = strtolower($item['status'] ?? 'pass');
@endphp

<tr>
    <td>
        {{ $item['name'] ?? '-' }}

        @if(!empty($item['note']))
            <br>
            <small>{{ $item['note'] }}</small>
        @endif

        @php
        $currentSectionKey = match($section['section'] ?? '') {
            'Engine & Transmission' => 'engine_transmission_clutch',
            'Brakes' => 'brakes',
            'Suspension & Steering' => 'suspension_steering',
            'Exterior & Body' => 'exterior_body',
            'Interior' => 'interior',
            'AC & Heater' => 'ac_heater',
            'Electrical & Electronics' => 'electrical_electronics',
            'Tyres & Wheels' => 'tyres',
            default => strtolower(
                str_replace(
                    [' & ', ' '],
                    ['_', '_'],
                    $section['section'] ?? ''
                )
            ),
        };

        $itemEvidenceKey =
            $currentSectionKey . ':' . $loop->index;

        $itemEvidence =
            $item['images'] ??
            (($report->item_evidence ?? [])[$itemEvidenceKey] ?? []);
        @endphp

        @if(!empty($itemEvidence))
            <br><br>

            @foreach($itemEvidence as $evidenceImage)
                <img
                    src="{{ $evidenceImage }}"
                    style="
                        width:115px;
                        height:85px;
                        object-fit:cover;
                        margin-right:5px;
                        margin-bottom:5px;
                    "
                >
            @endforeach
        @endif
    </td>

    <td class="{{ $status }}">
        {{ strtoupper($status) }}
    </td>
</tr>
@endforeach
</table>
@endforeach
</div>


@if(!empty($report->images))
<div class="section">

<h2>Inspection Evidence</h2>

<table style="border-collapse:separate;border-spacing:6px;">
@foreach(array_chunk($report->images, 3) as $row)
<tr>
    @foreach($row as $image)
    <td style="width:33%;vertical-align:top;">
        <img
            src="{{ is_array($image) ? ($image['url'] ?? '') : $image }}"
            style="
                width:100%;
                height:140px;
                object-fit:cover;
                border-radius:6px;
            "
        >
    </td>
    @endforeach

    @for($i = count($row); $i < 3; $i++)
        <td style="width:33%;"></td>
    @endfor
</tr>
@endforeach
</table>

</div>
@endif

<div class="section">
<h2>Inspector Notes</h2>
<p>{{ $report->inspector_notes ?: 'No additional notes.' }}</p>
</div>

<div class="section">
<strong>Verification Token</strong>
<p>{{ $report->verification_token }}</p>

<p>
This report is valid for the vehicle condition recorded on the inspection date.
The live CA HUBB verification page should be used to verify authenticity.
</p>
</div>

</body>
</html>
