@extends('layouts.main')

@section('title')
{{ $report->exists ? __('Edit Inspection Report') : __('Create Inspection Report') }}


<div
    id="inspection-camera-modal"
    style="
        display:none;
        position:fixed;
        inset:0;
        z-index:99999;
        background:rgba(0,0,0,.78);
        align-items:center;
        justify-content:center;
        padding:18px;
    "
>
    <div
        style="
            width:min(680px,100%);
            background:#fff;
            border-radius:18px;
            padding:18px;
        "
    >
        <div class="d-flex justify-content-between align-items-center mb-3">
            <strong>{{ __('Take Inspection Photo') }}</strong>

            <button
                type="button"
                id="close-inspection-camera"
                class="btn btn-sm btn-outline-secondary"
            >
                ×
            </button>
        </div>

        <video
            id="inspection-camera-video"
            autoplay
            playsinline
            muted
            style="
                width:100%;
                max-height:60vh;
                object-fit:cover;
                background:#111;
                border-radius:12px;
            "
        ></video>

        <canvas
            id="inspection-camera-canvas"
            style="display:none"
        ></canvas>

        <div class="d-flex gap-2 mt-3">
            <button
                type="button"
                id="capture-inspection-photo"
                class="btn btn-primary flex-grow-1"
            >
                <i class="fas fa-camera me-1"></i>
                {{ __('Capture Photo') }}
            </button>

            <button
                type="button"
                id="switch-inspection-camera"
                class="btn btn-outline-dark"
            >
                <i class="fas fa-sync-alt"></i>
            </button>
        </div>

        <div
            id="camera-error-message"
            class="text-danger small mt-2"
        ></div>
    </div>
</div>



<script>
document.addEventListener('DOMContentLoaded', function () {

    const cameraModal =
        document.getElementById('inspection-camera-modal');

    const cameraVideo =
        document.getElementById('inspection-camera-video');

    const cameraCanvas =
        document.getElementById('inspection-camera-canvas');

    const cameraError =
        document.getElementById('camera-error-message');

    let cameraStream = null;
    let activeCameraInput = null;
    let facingMode = 'environment';

    function findCameraTarget(button) {
        const kind = button.dataset.cameraKind;

        if (kind === 'body') {
            const box =
                button.closest('.body-evidence-box');

            return box?.querySelector(
                '.body-evidence-input'
            ) || null;
        }

        const box =
            button.closest('.item-evidence-box');

        return box?.querySelector(
            '.item-evidence-input'
        ) || null;
    }

    async function stopCamera() {
        if (cameraStream) {
            cameraStream.getTracks().forEach(
                track => track.stop()
            );
        }

        cameraStream = null;

        if (cameraVideo) {
            cameraVideo.srcObject = null;
        }
    }

    async function startCamera() {
        cameraError.textContent = '';

        await stopCamera();

        try {
            cameraStream =
                await navigator.mediaDevices.getUserMedia({
                    video: {
                        facingMode: {
                            ideal: facingMode
                        }
                    },
                    audio: false
                });

            cameraVideo.srcObject = cameraStream;

            await cameraVideo.play();

        } catch (error) {
            cameraError.textContent =
                'Camera access unavailable. Allow camera permission in the browser, or use Upload Images.';
        }
    }

    document.querySelectorAll(
        '.open-camera'
    ).forEach(button => {

        button.addEventListener('click', async function () {

            activeCameraInput =
                findCameraTarget(button);

            if (!activeCameraInput) {
                alert('Evidence upload field not found.');
                return;
            }

            cameraModal.style.display = 'flex';

            await startCamera();
        });
    });

    document.getElementById(
        'close-inspection-camera'
    )?.addEventListener('click', async function () {

        await stopCamera();

        cameraModal.style.display = 'none';
        activeCameraInput = null;
    });

    document.getElementById(
        'switch-inspection-camera'
    )?.addEventListener('click', async function () {

        facingMode =
            facingMode === 'environment'
                ? 'user'
                : 'environment';

        await startCamera();
    });

    document.getElementById(
        'capture-inspection-photo'
    )?.addEventListener('click', function () {

        if (
            !activeCameraInput ||
            !cameraVideo.videoWidth ||
            !cameraVideo.videoHeight
        ) {
            return;
        }

        cameraCanvas.width =
            cameraVideo.videoWidth;

        cameraCanvas.height =
            cameraVideo.videoHeight;

        const ctx =
            cameraCanvas.getContext('2d');

        ctx.drawImage(
            cameraVideo,
            0,
            0,
            cameraCanvas.width,
            cameraCanvas.height
        );

        cameraCanvas.toBlob(async function (blob) {

            if (!blob) return;

            const file = new File(
                [blob],
                'inspection-' +
                    Date.now() +
                    '.jpg',
                {
                    type: 'image/jpeg'
                }
            );

            const transfer =
                new DataTransfer();

            Array.from(
                activeCameraInput.files || []
            ).forEach(existing => {
                transfer.items.add(existing);
            });

            transfer.items.add(file);

            activeCameraInput.files =
                transfer.files;

            activeCameraInput.dispatchEvent(
                new Event(
                    'change',
                    { bubbles: true }
                )
            );

            await stopCamera();

            cameraModal.style.display = 'none';
            activeCameraInput = null;

        }, 'image/jpeg', 0.88);
    });
});
</script>


<script>
document.addEventListener('DOMContentLoaded', function () {

    const uploadUrl =
        document.getElementById(
            'instant-evidence-upload-url'
        )?.value;

    const csrf =
        document.querySelector(
            'meta[name="csrf-token"]'
        )?.getAttribute('content');

    const existingItemInput =
        document.getElementById(
            'existing-item-evidence-json'
        );

    const existingBodyInput =
        document.getElementById(
            'existing-body-evidence-json'
        );

    function parseJsonInput(input, fallback = {}) {
        if (!input) return fallback;

        try {
            return JSON.parse(
                input.value || JSON.stringify(fallback)
            );
        } catch (_) {
            return fallback;
        }
    }

    async function uploadEvidenceImmediately(
        file,
        kind
    ) {
        const formData = new FormData();

        formData.append('image', file);
        formData.append('kind', kind);

        const response = await fetch(
            uploadUrl,
            {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrf,
                    'Accept': 'application/json'
                },
                body: formData
            }
        );

        const json = await response.json();

        if (
            !response.ok ||
            !json.success ||
            !json.url
        ) {
            throw new Error(
                json.message ||
                'Evidence upload failed'
            );
        }

        return json.url;
    }

    function makeSavedPreview(
        url,
        removeCallback
    ) {
        const wrapper =
            document.createElement('div');

        wrapper.className =
            'position-relative';

        wrapper.style.width = '88px';

        const img =
            document.createElement('img');

        img.src = url;
        img.style.width = '88px';
        img.style.height = '68px';
        img.style.objectFit = 'cover';
        img.style.borderRadius = '8px';
        img.style.border =
            '1px solid #ddd';

        const button =
            document.createElement('button');

        button.type = 'button';
        button.textContent = '×';

        button.className =
            'btn btn-danger btn-sm';

        button.style.position =
            'absolute';

        button.style.top = '-7px';
        button.style.right = '-7px';
        button.style.width = '22px';
        button.style.height = '22px';
        button.style.padding = '0';
        button.style.borderRadius = '50%';
        button.style.lineHeight = '17px';

        button.addEventListener(
            'click',
            function () {
                removeCallback();
                wrapper.remove();
            }
        );

        wrapper.appendChild(img);
        wrapper.appendChild(button);

        return wrapper;
    }

    /*
    |--------------------------------------------------------------------------
    | ITEM EVIDENCE
    |--------------------------------------------------------------------------
    */
    document.querySelectorAll(
        '.item-evidence-input'
    ).forEach(input => {

        input.addEventListener(
            'change',
            async function () {

                const files =
                    Array.from(input.files || []);

                if (!files.length) return;

                const box =
                    input.closest(
                        '.item-evidence-box'
                    );

                if (!box) return;

                const key =
                    box.dataset.evidenceKey;

                const preview =
                    box.querySelector(
                        '.item-evidence-preview'
                    );

                const originalText =
                    input.closest('label')
                        ?.textContent;

                input.disabled = true;

                try {

                    for (const file of files) {

                        const url =
                            await uploadEvidenceImmediately(
                                file,
                                'item'
                            );

                        const data =
                            parseJsonInput(
                                existingItemInput,
                                {}
                            );

                        if (
                            !Array.isArray(data[key])
                        ) {
                            data[key] = [];
                        }

                        if (
                            !data[key].includes(url)
                        ) {
                            data[key].push(url);
                        }

                        existingItemInput.value =
                            JSON.stringify(data);

                        const node =
                            makeSavedPreview(
                                url,
                                () => {
                                    const latest =
                                        parseJsonInput(
                                            existingItemInput,
                                            {}
                                        );

                                    latest[key] =
                                        (
                                            latest[key] || []
                                        ).filter(
                                            item =>
                                                item !== url
                                        );

                                    if (
                                        !latest[key].length
                                    ) {
                                        delete latest[key];
                                    }

                                    existingItemInput.value =
                                        JSON.stringify(
                                            latest
                                        );
                                }
                            );

                        preview?.appendChild(node);
                    }

                    /*
                     * Clear native file input.
                     * File is already safely uploaded.
                     */
                    input.value = '';

                } catch (error) {

                    console.error(error);

                    alert(
                        'Evidence image upload failed: ' +
                        error.message
                    );

                } finally {

                    input.disabled = false;
                }
            }
        );
    });

    /*
    |--------------------------------------------------------------------------
    | BODY PANEL EVIDENCE
    |--------------------------------------------------------------------------
    */
    document.querySelectorAll(
        '.body-evidence-input'
    ).forEach(input => {

        input.addEventListener(
            'change',
            async function () {

                const files =
                    Array.from(input.files || []);

                if (!files.length) return;

                const box =
                    input.closest(
                        '.body-evidence-box'
                    );

                if (!box) return;

                const panel =
                    box.dataset.panel;

                const preview =
                    box.querySelector(
                        '.body-evidence-preview'
                    );

                input.disabled = true;

                try {

                    for (const file of files) {

                        const url =
                            await uploadEvidenceImmediately(
                                file,
                                'body'
                            );

                        const data =
                            parseJsonInput(
                                existingBodyInput,
                                {}
                            );

                        if (
                            !Array.isArray(
                                data[panel]
                            )
                        ) {
                            data[panel] = [];
                        }

                        if (
                            !data[panel].includes(url)
                        ) {
                            data[panel].push(url);
                        }

                        existingBodyInput.value =
                            JSON.stringify(data);

                        const node =
                            makeSavedPreview(
                                url,
                                () => {
                                    const latest =
                                        parseJsonInput(
                                            existingBodyInput,
                                            {}
                                        );

                                    latest[panel] =
                                        (
                                            latest[panel] || []
                                        ).filter(
                                            item =>
                                                item !== url
                                        );

                                    if (
                                        !latest[panel].length
                                    ) {
                                        delete latest[panel];
                                    }

                                    existingBodyInput.value =
                                        JSON.stringify(
                                            latest
                                        );
                                }
                            );

                        preview?.appendChild(node);
                    }

                    input.value = '';

                } catch (error) {

                    console.error(error);

                    alert(
                        'Body evidence upload failed: ' +
                        error.message
                    );

                } finally {

                    input.disabled = false;
                }
            }
        );
    });

});
</script>


<script>
document.addEventListener('change', async function (event) {

    const input = event.target;

    if (
        !input ||
        !input.classList ||
        !input.classList.contains('body-evidence-input')
    ) {
        return;
    }

    /* BODY-EVIDENCE-FINAL-DELEGATED */

    const files = Array.from(input.files || []);

    if (!files.length) return;

    const box =
        input.closest('.body-evidence-box');

    if (!box) {
        alert('Body evidence panel not found.');
        return;
    }

    const panel =
        box.dataset.panel;

    const preview =
        box.querySelector('.body-evidence-preview');

    const hidden =
        document.getElementById(
            'existing-body-evidence-json'
        );

    const uploadUrl =
        document.getElementById(
            'instant-evidence-upload-url'
        )?.value;

    const csrf =
        document.querySelector(
            'meta[name="csrf-token"]'
        )?.getAttribute('content');

    if (!uploadUrl || !hidden) {
        alert('Body evidence uploader configuration missing.');
        return;
    }

    input.disabled = true;

    try {

        for (const file of files) {

            const fd = new FormData();

            fd.append('image', file);
            fd.append('kind', 'body');

            const response = await fetch(
                uploadUrl,
                {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrf,
                        'Accept': 'application/json'
                    },
                    body: fd
                }
            );

            const json = await response.json();

            if (
                !response.ok ||
                !json.success ||
                !json.url
            ) {
                throw new Error(
                    json.message ||
                    'Body photo upload failed'
                );
            }

            let data = {};

            try {
                data = JSON.parse(
                    hidden.value || '{}'
                );
            } catch (_) {
                data = {};
            }

            if (!Array.isArray(data[panel])) {
                data[panel] = [];
            }

            if (!data[panel].includes(json.url)) {
                data[panel].push(json.url);
            }

            hidden.value =
                JSON.stringify(data);

            if (preview) {

                const wrapper =
                    document.createElement('div');

                wrapper.className =
                    'position-relative';

                wrapper.style.width = '82px';

                const img =
                    document.createElement('img');

                img.src = json.url;
                img.style.width = '82px';
                img.style.height = '64px';
                img.style.objectFit = 'cover';
                img.style.borderRadius = '8px';

                wrapper.appendChild(img);
                preview.appendChild(wrapper);
            }
        }

        input.value = '';

    } catch (error) {

        console.error(error);

        alert(
            'Body evidence upload failed: ' +
            error.message
        );

    } finally {

        input.disabled = false;
    }

}, true);
</script>


<script>
document.addEventListener('change', function (event) {

    const input = event.target;

    if (
        !input ||
        !input.classList ||
        !input.classList.contains('body-evidence-native')
    ) {
        return;
    }

    /* BODY-NATIVE-PREVIEW */

    const box =
        input.closest('.body-evidence-box');

    const preview =
        box?.querySelector('.body-evidence-preview');

    if (!preview) return;

    Array.from(input.files || []).forEach(file => {

        const wrapper =
            document.createElement('div');

        wrapper.style.width = '82px';

        const img =
            document.createElement('img');

        img.src = URL.createObjectURL(file);
        img.style.width = '82px';
        img.style.height = '64px';
        img.style.objectFit = 'cover';
        img.style.borderRadius = '8px';

        wrapper.appendChild(img);
        preview.appendChild(wrapper);
    });

}, true);
</script>


<style id="ca-report-link-info-css">
.ca-report-link-info{
    display:grid;
    grid-template-columns:repeat(4,minmax(0,1fr));
    gap:10px;
    margin:0 0 18px;
    padding:12px;
    border:1px solid #e5e9ef;
    border-radius:12px;
    background:#f8fafc;
}

.ca-link-item{
    padding:10px 12px;
    background:#fff;
    border-radius:9px;
    border-left:3px solid #d8aa34;
}

.ca-link-item span{
    display:block;
    font-size:11px;
    color:#8792a2;
    margin-bottom:2px;
}

.ca-link-item strong{
    display:block;
    color:#243247;
    font-size:13px;
    overflow-wrap:anywhere;
}

.ca-link-item small{
    display:block;
    margin-top:2px;
    font-size:10px;
    color:#6f7b8d;
}

@media(max-width:900px){
    .ca-report-link-info{
        grid-template-columns:1fr 1fr;
    }
}
</style>

@endsection

@section('content')
<div class="content-wrapper">

<section class="content-header">
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h1>
                {{ $report->exists ? __('Edit Inspection Report') : __('Create Inspection Report') }}
            </h1>
            <p class="text-muted mb-0">
                {{ __('Complete inspection checklist, scores and inspector notes.') }}
            </p>
        </div>

        <a
            href="{{ route('car-inspection-reports.index') }}"
            class="btn btn-outline-secondary"
        >
            {{ __('Back') }}
        </a>
    </div>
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

@if($errors->any())
<div class="alert alert-danger">
    <ul class="mb-0">
        @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

@php
$defaultSections = [
    [
        'section' => 'Engine & Transmission',
        'key' => 'engine_transmission_clutch',
        'items' => [
            'Engine oil leakage',
            'Engine oil condition',
            'Engine noise',
            'Engine mounts',
            'Coolant leakage',
            'Radiator condition',
            'Transmission shifting',
            'Clutch condition',
            'Exhaust smoke',
        ],
    ],
    [
        'section' => 'Brakes',
        'key' => 'brakes',
        'items' => [
            'Brake pedal',
            'Front brakes',
            'Rear brakes',
            'Hand brake',
            'Brake oil leakage',
            'ABS warning light',
        ],
    ],
    [
        'section' => 'Suspension & Steering',
        'key' => 'suspension_steering',
        'items' => [
            'Front suspension',
            'Rear suspension',
            'Steering play',
            'Power steering',
            'Wheel bearings',
            'Shock absorbers',
        ],
    ],
    [
        'section' => 'Exterior & Body',
        'key' => 'exterior_body',
        'items' => [
            'Front bumper',
            'Rear bumper',
            'Bonnet',
            'Roof',
            'Front left fender',
            'Front right fender',
            'Rear left quarter panel',
            'Rear right quarter panel',
            'Left doors',
            'Right doors',
            'Boot / trunk',
            'Windshield',
            'Body alignment',
            'Major accident signs',
        ],
    ],
    [
        'section' => 'Interior',
        'key' => 'interior',
        'items' => [
            'Dashboard condition',
            'Seats condition',
            'Seat belts',
            'Interior lights',
            'Power windows',
            'Central locking',
            'Horn',
            'Wipers',
        ],
    ],
    [
        'section' => 'AC & Heater',
        'key' => 'ac_heater',
        'items' => [
            'AC cooling',
            'Heater',
            'Blower fan',
            'AC controls',
        ],
    ],
    [
        'section' => 'Electrical & Electronics',
        'key' => 'electrical_electronics',
        'items' => [
            'Battery condition',
            'Alternator',
            'Headlights',
            'Tail lights',
            'Indicators',
            'Instrument cluster',
            'Infotainment system',
            'Reverse camera / sensors',
        ],
    ],
    [
        'section' => 'Tyres & Wheels',
        'key' => 'tyres',
        'items' => [
            'Front left tyre',
            'Front right tyre',
            'Rear left tyre',
            'Rear right tyre',
            'Spare tyre',
            'Wheel rims',
            'Wheel alignment signs',
        ],
    ],

    [
        'section' => 'Road Test',
        'key' => 'road_test',
        'items' => [
            'Straight line tracking',
            'Steering response',
            'Acceleration response',
            'Transmission operation',
            'Braking behaviour',
            'Suspension noise',
            'Wheel bearing noise',
            'Abnormal vibration',
        ],
    ],
    [
        'section' => 'Engine Compartment',
        'key' => 'engine_compartment',
        'items' => [
            'Engine blow manual check',
            'Engine oil level',
            'Coolant level',
            'Radiator condition',
            'Battery condition',
            'Battery terminals',
            'Belts condition',
            'Hoses condition',
            'Visible oil leakage',
            'Visible coolant leakage',
        ],
    ],
    
        [
            'key' => 'body_frame_accident',
            'section' => 'Body Frame Accident Checklist',
            'items' => [
                'Radiator Core Support',
                'Right Strut Tower Apron',
                'Left Strut Tower Apron',
                'Right Front Rail',
                'Left Front Rail',
                'Cowl Panel / Firewall',
                'Right A Pillar',
                'Left A Pillar',
                'Right B Pillar',
                'Left B Pillar',
                'Right C Pillar',
                'Left C Pillar',
                'Right Floor / Side Member',
                'Left Floor / Side Member',
                'Rear Right Chassis Rail',
                'Rear Left Chassis Rail',
                'Rear Panel',
                'Boot Floor'
            ],
        ],
[
        'section' => 'Underbody & Chassis',
        'key' => 'underbody_chassis',
        'items' => [
            'Front chassis rails',
            'Rear chassis',
            'Cross member',
            'Floor condition',
            'Underbody rust',
            'Engine oil leakage underneath',
            'Transmission leakage underneath',
            'Exhaust system',
        ],
    ],
    [
        'section' => 'OBD & Warning Lights',
        'key' => 'obd_warning_lights',
        'items' => [
            'Check engine warning',
            'ABS warning',
            'Airbag warning',
            'Battery warning',
            'Temperature warning',
            'OBD diagnostic codes',
        ],
    ],
];

$savedChecklist = $report->checklist ?? [];
$savedScores = $report->category_scores ?? [];
@endphp


            ?: ($inspectionRequest->id ?? '')
>

>


>

>





@if($report->exists)

<form
    id="inspection-report-form"
    method="POST"
    action="{{ $report->exists
        ? route('car-inspection-reports.update', $report)
        : route('car-inspection-reports.store') }}"
    enctype="multipart/form-data"
>
@csrf

<input
    type="hidden"
    name="car_inspection_request_id"
    value="{{ request('request_id')
        ?: ($report->car_inspection_request_id ?? '')
        ?: ($inspectionRequest->id ?? '') }}"
>

<input
    type="hidden"
    name="user_id"
    value="{{ request('user_id')
        ?: ($report->user_id ?? '')
        ?: ($inspectionRequest->user_id ?? '') }}"
>

@method('PUT')
@endif

<input type="hidden" name="checklist" id="checklist-json">
<input type="hidden" name="category_scores" id="category-scores-json">
<input type="hidden" name="issues_summary" id="issues-summary-json">
<input type="hidden" name="body_map" id="body-map-json">
<input
    type="hidden"
    name="existing_item_evidence"
    id="existing-item-evidence-json"
    value='@json($report->item_evidence ?? [])'
>

<input
    type="hidden"
    name="existing_body_evidence"
    id="existing-body-evidence-json"
    value='@json($report->body_evidence ?? [])'
>



<div class="row g-3">

<div class="col-md-4">
<label class="form-label">{{ __('Make') }}</label>
<input name="vehicle_make" class="form-control"
       value="{{ old('vehicle_make',$report->vehicle_make) }}">
</div>

<div class="col-md-4">
<label class="form-label">{{ __('Model') }}</label>
<input name="vehicle_model" class="form-control"
       value="{{ old('vehicle_model',$report->vehicle_model) }}">
</div>

<div class="col-md-4">
<label class="form-label">{{ __('Variant') }}</label>
<input name="vehicle_variant" class="form-control"
       value="{{ old('vehicle_variant',$report->vehicle_variant) }}">
</div>

<div class="col-md-3">
<label class="form-label">{{ __('Model Year') }}</label>
<input type="number" name="model_year" class="form-control"
       value="{{ old('model_year',$report->model_year) }}">
</div>

<div class="col-md-3">
<label class="form-label">{{ __('Mileage') }}</label>
<input type="number" name="mileage" class="form-control"
       value="{{ old('mileage',$report->mileage) }}">
</div>

<div class="col-md-3">
<label class="form-label">{{ __('Fuel Type') }}</label>
<input name="fuel_type" class="form-control"
       value="{{ old('fuel_type',$report->fuel_type) }}">
</div>

<div class="col-md-3">
<label class="form-label">{{ __('Transmission') }}</label>
<input name="transmission" class="form-control"
       value="{{ old('transmission',$report->transmission) }}">
</div>

<div class="col-md-4">
<label class="form-label">{{ __('Registration No.') }}</label>
<input name="registration_number" class="form-control"
       value="{{ old('registration_number',$report->registration_number) }}">
</div>

<div class="col-md-4">
<label class="form-label">{{ __('Chassis No.') }}</label>
<input name="chassis_number" class="form-control"
       value="{{ old('chassis_number',$report->chassis_number) }}">
</div>

<div class="col-md-4">
<label class="form-label">{{ __('Engine No.') }}</label>
<input name="engine_number" class="form-control"
       value="{{ old('engine_number',$report->engine_number) }}">
</div>

<div class="col-md-4">
<label class="form-label">{{ __('Color') }}</label>
<input name="color" class="form-control"
       value="{{ old('color',$report->color) }}">
</div>

<div class="col-md-4">
<label class="form-label">{{ __('Registered City') }}</label>
<input name="registered_city" class="form-control"
       value="{{ old('registered_city',$report->registered_city) }}">
</div>

<div class="col-md-4">
<label class="form-label">{{ __('Inspection City') }}</label>
<input name="inspection_city" class="form-control"
       value="{{ old('inspection_city',$report->inspection_city) }}">
</div>

<div class="col-md-4">
<label class="form-label">{{ __('Inspector') }}</label>
<input name="inspector_name" class="form-control"
       value="{{ old('inspector_name',$report->inspector_name) }}">
</div>

<div class="col-md-4">
<label class="form-label">{{ __('Inspection Date') }}</label>
<input
    type="datetime-local"
    name="inspected_at"
    class="form-control"
    value="{{ old(
        'inspected_at',
        $report->inspected_at
            ? $report->inspected_at->format('Y-m-d\\TH:i')
            : ''
    ) }}"
>inspected_at)->format('Y-m-d\TH:i')
>
</div>

<div class="col-md-4">
<label class="form-label">{{ __('Overall Score') }}</label>

<div class="input-group">
    <input
        id="overall-score"
        type="number"
        name="overall_score"
        min="0"
        max="10"
        step="0.1"
        readonly
        class="form-control fw-bold"
        value="{{ old('overall_score',$report->overall_score) }}"
    >
    <span class="input-group-text">/10</span>
</div>
</div>

</div>

<hr class="my-4">

<div class="d-flex align-items-center justify-content-between mb-3">
    <div>
        <h4 class="mb-1">{{ __('Inspection Checklist') }}</h4>
        <p class="text-muted mb-0">
            {{ __('Choose Pass, Warning or Fail for every inspected item.') }}
        </p>
    </div>

    <div class="text-end">
        <small class="text-muted">{{ __('Overall') }}</small>
        <div
            id="overall-score-badge"
            class="badge bg-dark fs-6 px-3 py-2"
        >
            0.0 / 10
        </div>
    </div>
</div>

<div id="inspection-sections">

@foreach($defaultSections as $sectionIndex => $section)

@php
$savedSection = collect($savedChecklist)
    ->firstWhere('section', $section['section']);

$savedItems = collect($savedSection['items'] ?? []);
@endphp

<div
    class="inspection-section card mb-3"
    data-section="{{ $section['section'] }}"
    data-key="{{ $section['key'] }}"
>

<div class="card-header d-flex justify-content-between align-items-center">
    <strong>{{ $section['section'] }}</strong>

    <span
        class="badge bg-secondary category-score"
        data-score-key="{{ $section['key'] }}"
    >
        {{ isset($savedScores[$section['key']])
            ? number_format((float)$savedScores[$section['key']],0).'%' 
            : '0%' }}
    </span>
</div>

<div class="card-body p-0">

@foreach($section['items'] as $itemIndex => $itemName)

@php
$savedItem = $savedItems->firstWhere('name', $itemName);
$savedStatus = $savedItem['status'] ?? 'pass';
$savedNote = $savedItem['note'] ?? '';
@endphp

<div
    class="inspection-item p-3 border-bottom"
    data-name="{{ $itemName }}"
>

<div class="row g-3 align-items-center">

<div class="col-lg-4">
<strong>{{ $itemName }}</strong>
</div>

<div class="col-lg-4">

<div class="btn-group w-100 inspection-status-group" role="group">

<input
    type="radio"
    class="btn-check inspection-status"
    name="status_{{ $sectionIndex }}_{{ $itemIndex }}"
    id="pass_{{ $sectionIndex }}_{{ $itemIndex }}"
    value="pass"
    @checked($savedStatus === 'pass')
>

<label
    class="btn btn-outline-success"
    for="pass_{{ $sectionIndex }}_{{ $itemIndex }}"
>
    Pass
</label>

<input
    type="radio"
    class="btn-check inspection-status"
    name="status_{{ $sectionIndex }}_{{ $itemIndex }}"
    id="warning_{{ $sectionIndex }}_{{ $itemIndex }}"
    value="warning"
    @checked($savedStatus === 'warning')
>

<label
    class="btn btn-outline-warning"
    for="warning_{{ $sectionIndex }}_{{ $itemIndex }}"
>
    Warning
</label>

<input
    type="radio"
    class="btn-check inspection-status"
    name="status_{{ $sectionIndex }}_{{ $itemIndex }}"
    id="fail_{{ $sectionIndex }}_{{ $itemIndex }}"
    value="fail"
    @checked($savedStatus === 'fail')
>

<label
    class="btn btn-outline-danger"
    for="fail_{{ $sectionIndex }}_{{ $itemIndex }}"
>
    Fail
</label>

</div>
</div>

<div class="col-lg-4">

<input
    type="text"
    class="form-control inspection-note"
    placeholder="{{ __('Inspector note') }}"
    value="{{ $savedNote }}"
>

@php
$evidenceKey = $section['key'] . ':' . $itemIndex;
$itemEvidence = ($report->item_evidence ?? [])[$evidenceKey] ?? [];
@endphp

<div
    class="item-evidence-box mt-2"
    data-evidence-key="{{ $evidenceKey }}"
>

<div class="d-flex flex-wrap gap-2 mb-2">

<label
    class="btn btn-sm btn-outline-primary mb-0"
    style="cursor:pointer"
>
    <i class="fas fa-images me-1"></i>
    {{ __('Upload Images') }}

    <input
        type="file"
        name="item_evidence_files[{{ $section['key'] }}:{{ $itemIndex }}][]"
        class="d-none item-evidence-input"
        accept="image/jpeg,image/png"
        multiple
    >
</label>

<button
    type="button"
    class="btn btn-sm btn-outline-dark mb-0 open-camera"
    data-camera-kind="item"
>
    <i class="fas fa-camera me-1"></i>
    {{ __('Take Photo') }}
</button>

</div>

<div
    class="item-evidence-preview d-flex flex-wrap gap-2"
>

@foreach($itemEvidence as $image)

<div
    class="item-evidence-existing position-relative"
    data-url="{{ $image }}"
    style="width:88px"
>

<img
    src="{{ $image }}"
    alt="Evidence"
    style="
        width:88px;
        height:68px;
        object-fit:cover;
        border-radius:8px;
        border:1px solid #ddd;
    "
>

<button
    type="button"
    class="btn btn-danger btn-sm remove-item-evidence"
    style="
        position:absolute;
        top:-7px;
        right:-7px;
        width:22px;
        height:22px;
        padding:0;
        border-radius:50%;
        line-height:18px;
    "
>
    ×
</button>

</div>

@endforeach

</div>

</div>

</div>

</div>
</div>

@endforeach

</div>
</div>

@endforeach

</div>


<div class="card mt-4">
<div class="card-header">
    <strong>{{ __('Body & Paint Condition Map') }}</strong>
</div>

<div class="card-body">
<p class="text-muted">
    {{ __('Select condition for each body panel. This will appear visually in the customer report.') }}
</p>

<div class="row g-3" id="body-map-editor">

@foreach([
    'front_bumper' => 'Front Bumper',
    'bonnet' => 'Bonnet',
    'roof' => 'Roof',
    'boot' => 'Boot / Trunk',
    'rear_bumper' => 'Rear Bumper',
    'front_left_fender' => 'Front Left Fender',
    'front_right_fender' => 'Front Right Fender',
    'left_front_door' => 'Left Front Door',
    'right_front_door' => 'Right Front Door',
    'left_rear_door' => 'Left Rear Door',
    'right_rear_door' => 'Right Rear Door',
    'rear_left_quarter' => 'Rear Left Quarter',
    'rear_right_quarter' => 'Rear Right Quarter',
] as $panelKey => $panelLabel)

@php
$savedBody = $report->body_map ?? [];
$savedPanel = $savedBody[$panelKey] ?? [];
$savedPanelStatus = $savedPanel['status'] ?? 'original';
$savedPanelNote = $savedPanel['note'] ?? '';
@endphp

<div class="col-md-6 col-xl-4 body-panel" data-key="{{ $panelKey }}">
<div class="border rounded p-3 h-100">

<strong>{{ $panelLabel }}</strong>

<select class="form-control mt-2 body-panel-status">
    @foreach([
        'original' => 'Original',
        'painted' => 'Painted',
        'scratch' => 'Scratch',
        'dent' => 'Dent',
        'repaired' => 'Repaired',
        'replaced' => 'Replaced',
        'major_damage' => 'Major Damage'
    ] as $value => $label)
        <option value="{{ $value }}"
            @selected($savedPanelStatus === $value)>
            {{ $label }}
        </option>
    @endforeach
</select>

@php
$savedPanelCode = $savedPanel['code'] ?? match($savedPanelStatus) {
    'painted' => 'P',
    'scratch' => 'A2',
    'dent' => 'U2',
    'repaired' => 'B2',
    'replaced' => 'XX',
    'major_damage' => 'B3',
    default => '',
};
@endphp

<select class="form-control mt-2 body-panel-code">
    <option value="" @selected($savedPanelCode === '')>
        No defect code
    </option>
    <option value="P" @selected($savedPanelCode === 'P')>
        P - Paint Marked
    </option>
    <option value="A1" @selected($savedPanelCode === 'A1')>
        A1 - Small Scratch
    </option>
    <option value="A2" @selected($savedPanelCode === 'A2')>
        A2 - Scratch
    </option>
    <option value="A3" @selected($savedPanelCode === 'A3')>
        A3 - Big Scratch
    </option>
    <option value="U1" @selected($savedPanelCode === 'U1')>
        U1 - Small Dent
    </option>
    <option value="U2" @selected($savedPanelCode === 'U2')>
        U2 - Dent
    </option>
    <option value="U3" @selected($savedPanelCode === 'U3')>
        U3 - Big Dent
    </option>
    <option value="B1" @selected($savedPanelCode === 'B1')>
        B1 - Small Dent + Scratch
    </option>
    <option value="B2" @selected($savedPanelCode === 'B2')>
        B2 - Dent + Scratch
    </option>
    <option value="B3" @selected($savedPanelCode === 'B3')>
        B3 - Big Dent + Scratch
    </option>
    <option value="H" @selected($savedPanelCode === 'H')>
        H - Paint Faded
    </option>
    <option value="C1" @selected($savedPanelCode === 'C1')>
        C1 - Corrosion
    </option>
    <option value="XX" @selected($savedPanelCode === 'XX')>
        XX - Replaced Panel
    </option>
</select>


<input
    type="text"
    class="form-control mt-2 body-panel-note"
    placeholder="{{ __('Panel note') }}"
    value="{{ $savedPanelNote }}"
>

@php
$bodyEvidence =
    ($report->body_evidence ?? [])[$panelKey] ?? [];
@endphp

<div
    class="body-evidence-box mt-2"
    data-panel="{{ $panelKey }}"
>

<div class="d-flex flex-wrap gap-2">

<label class="btn btn-sm btn-outline-primary mb-0" style="cursor:pointer">
    <i class="fas fa-images me-1"></i>
    {{ __('Upload Images') }}

    <input
        type="file"
        name="body_evidence_files[{{ $panelKey }}][]"
        class="d-none body-evidence-native"
        accept="image/jpeg,image/png"
        multiple
    >
</label>

<label class="btn btn-sm btn-outline-dark mb-0" style="cursor:pointer">
    <i class="fas fa-camera me-1"></i>
    {{ __('Take Photo') }}

    <input
        type="file"
        name="body_evidence_files[{{ $panelKey }}][]"
        class="d-none body-evidence-native"
        accept="image/jpeg,image/png"
        capture="environment"
    >
</label>

</div>

<div class="d-flex flex-wrap gap-2 mt-2 body-evidence-preview">

@foreach($bodyEvidence as $bodyImage)

<div
    class="body-existing-image position-relative"
    data-url="{{ $bodyImage }}"
    style="width:82px"
>
<img
    src="{{ $bodyImage }}"
    style="
        width:82px;
        height:64px;
        object-fit:cover;
        border-radius:8px;
    "
>

<button
    type="button"
    class="btn btn-danger btn-sm remove-body-evidence"
    style="
        position:absolute;
        top:-6px;
        right:-6px;
        width:21px;
        height:21px;
        line-height:16px;
        padding:0;
        border-radius:50%;
    "
>×</button>

</div>

@endforeach

</div>

</div>

</div>
</div>

@endforeach

</div>
</div>
</div>


<div class="card mt-4">
<div class="card-header d-flex justify-content-between align-items-center">
    <strong>{{ __('Inspection Evidence Images') }}</strong>

    <span class="badge bg-secondary">
        {{ __('Up to 20 images') }}
    </span>
</div>

<div class="card-body">

<input
    type="hidden"
    name="existing_images"
    id="existing-images-json"
    value='@json($report->images ?? [])'
>

<label class="form-label">
    {{ __('Upload Evidence') }}
</label>

<input
    type="file"
    name="evidence_images[]"
    id="evidence-images-input"
    class="form-control"
    accept="image/jpeg,image/png"
    multiple
>

<div class="form-text">
    {{ __('JPG, PNG or WebP. Maximum 8 MB per image.') }}
</div>

@if(!empty($report->images))
<div class="mt-4">
    <strong>{{ __('Saved Evidence') }}</strong>

    <div
        id="existing-evidence-grid"
        class="row g-3 mt-1"
    >
        @foreach($report->images as $index => $image)
        <div
            class="col-6 col-md-4 col-xl-3 existing-evidence-item"
            data-url="{{ $image }}"
        >
            <div class="border rounded p-2 position-relative h-100">

                <img
                    src="{{ $image }}"
                    alt="Inspection evidence"
                    style="
                        width:100%;
                        height:150px;
                        object-fit:cover;
                        border-radius:8px;
                    "
                >

                <button
                    type="button"
                    class="btn btn-danger btn-sm w-100 mt-2 remove-existing-image"
                >
                    {{ __('Remove') }}
                </button>

            </div>
        </div>
        @endforeach
    </div>
</div>
@endif

<div class="mt-4" id="new-evidence-wrapper" style="display:none;">
    <strong>{{ __('New Images') }}</strong>

    <div
        id="new-evidence-grid"
        class="row g-3 mt-1"
    ></div>
</div>

</div>
</div>

<div class="card mt-3">
<div class="card-header">
    <strong>{{ __('Inspector Notes') }}</strong>
</div>

<div class="card-body">
<textarea
    name="inspector_notes"
    rows="5"
    class="form-control"
    placeholder="{{ __('Overall findings, recommendations and important remarks') }}"
>{{ old('inspector_notes',$report->inspector_notes) }}</textarea>
</div>
</div>

<div class="d-flex flex-wrap gap-2 mt-4">

<button
    type="submit"
    id="inspection-report-save-btn"
    class="btn btn-primary px-4"
>
    {{ __('Save Report') }}
</button>

@if($report->exists && $report->status !== 'published')
@can('car-inspection-report-publish')
<button
    type="button"
    id="save-and-publish"
    class="btn btn-success px-4"
>
    {{ __('Save & Publish') }}
</button>
@endcan
@endif

</div>

</form>

@if($report->exists && $report->status !== 'published')
@can('car-inspection-report-publish')
<form
    id="publish-form"
    method="POST"
    action="{{ route('car-inspection-reports.publish',$report) }}"
    class="d-none">
@csrf

@php
    $caLinkedRequestId =
        request('request_id')
        ?: ($report->car_inspection_request_id ?? null)
        ?: ($inspectionRequest->id ?? null);

    $caLinkedUserId =
        request('user_id')
        ?: ($report->user_id ?? null)
        ?: ($inspectionRequest->user_id ?? null);

    $caLinkedCustomerName =
        ($report->user->name ?? null)
        ?: ($inspectionRequest->user->name ?? null)
        ?: null;

    $caLinkedCustomerMobile =
        ($report->user->mobile ?? null)
        ?: ($inspectionRequest->user->mobile ?? null)
        ?: null;
@endphp





<div class="ca-report-link-info">
    <div class="ca-link-item">
        <span>Report</span>
        <strong>
            {{ !empty($report->id) ? '#'.$report->id : 'New Report' }}
        </strong>
    </div>

    <div class="ca-link-item">
        <span>Request ID</span>
        <strong>
            {{ $caLinkedRequestId ?: '—' }}
        </strong>
    </div>

    <div class="ca-link-item">
        <span>User ID</span>
        <strong>
            {{ $caLinkedUserId ?: '—' }}
        </strong>
    </div>

    <div class="ca-link-item">
        <span>Customer</span>
        <strong>
            {{ $caLinkedCustomerName ?: '—' }}
        </strong>

        @if($caLinkedCustomerMobile)
            <small>
                {{ $caLinkedCustomerMobile }}
            </small>
        @endif
    </div>
</div>


<button
    type="submit"
    id="inspection-report-save-btn"
    class="btn btn-primary"
>
    Save Report
</button>
</form>
@endcan
@endif

</div>
</div>
</section>
</div>

<style>
.inspection-section {
    border-radius: 14px;
    overflow: hidden;
}

.inspection-section .card-header {
    background: #f8f9fa;
}

.inspection-item:last-child {
    border-bottom: 0 !important;
}

.inspection-status-group .btn {
    font-size: 13px;
    font-weight: 600;
}

@media(max-width: 991px) {
    .inspection-item .row > div {
        margin-bottom: 4px;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const form = document.getElementById('inspection-report-form');

    const existingItemEvidenceInput =
        document.getElementById('existing-item-evidence-json');

    const existingBodyEvidenceInput =
        document.getElementById('existing-body-evidence-json');

    function readBodyEvidence() {
        try {
            return JSON.parse(
                existingBodyEvidenceInput?.value || '{}'
            );
        } catch (_) {
            return {};
        }
    }

    function writeBodyEvidence(data) {
        if (existingBodyEvidenceInput) {
            existingBodyEvidenceInput.value =
                JSON.stringify(data);
        }
    }

    document.querySelectorAll(
        '.remove-body-evidence'
    ).forEach(button => {
        button.addEventListener('click', function () {
            const wrapper =
                button.closest('.body-existing-image');

            const box =
                button.closest('.body-evidence-box');

            if (!wrapper || !box) return;

            const panel = box.dataset.panel;
            const url = wrapper.dataset.url;
            const data = readBodyEvidence();

            if (Array.isArray(data[panel])) {
                data[panel] =
                    data[panel].filter(
                        image => image !== url
                    );

                if (!data[panel].length) {
                    delete data[panel];
                }
            }

            writeBodyEvidence(data);
            wrapper.remove();
        });
    });

    document.querySelectorAll(
        '.body-evidence-input'
    ).forEach(input => {
        input.addEventListener('change', function () {
            const box =
                input.closest('.body-evidence-box');

            const preview =
                box?.querySelector(
                    '.body-evidence-preview'
                );

            if (!preview) return;

            Array.from(input.files).forEach(file => {
                const wrapper =
                    document.createElement('div');

                wrapper.style.width = '82px';

                const img =
                    document.createElement('img');

                img.src =
                    URL.createObjectURL(file);

                img.style.width = '82px';
                img.style.height = '64px';
                img.style.objectFit = 'cover';
                img.style.borderRadius = '8px';

                wrapper.appendChild(img);
                preview.appendChild(wrapper);
            });
        });
    });


    function readExistingItemEvidence() {
        try {
            return JSON.parse(
                existingItemEvidenceInput?.value || '{}'
            );
        } catch (_) {
            return {};
        }
    }

    function writeExistingItemEvidence(data) {
        if (existingItemEvidenceInput) {
            existingItemEvidenceInput.value =
                JSON.stringify(data);
        }
    }

    document.querySelectorAll(
        '.remove-item-evidence'
    ).forEach(button => {

        button.addEventListener('click', function () {

            const item =
                button.closest('.item-evidence-existing');

            const box =
                button.closest('.item-evidence-box');

            if (!item || !box) return;

            const evidenceKey = box.dataset.evidenceKey;
            const imageUrl = item.dataset.url;

            const data = readExistingItemEvidence();

            if (Array.isArray(data[evidenceKey])) {
                data[evidenceKey] =
                    data[evidenceKey].filter(
                        url => url !== imageUrl
                    );

                if (!data[evidenceKey].length) {
                    delete data[evidenceKey];
                }
            }

            writeExistingItemEvidence(data);
            item.remove();
        });
    });

    document.querySelectorAll(
        '.item-evidence-input'
    ).forEach(input => {

        input.addEventListener('change', function () {

            const box =
                input.closest('.item-evidence-box');

            const preview =
                box?.querySelector('.item-evidence-preview');

            if (!preview) return;

            Array.from(input.files).slice(0, 6).forEach(file => {

                const wrapper =
                    document.createElement('div');

                wrapper.style.width = '88px';

                const img =
                    document.createElement('img');

                img.src = URL.createObjectURL(file);

                img.style.width = '88px';
                img.style.height = '68px';
                img.style.objectFit = 'cover';
                img.style.borderRadius = '8px';
                img.style.border = '1px solid #ddd';

                wrapper.appendChild(img);
                preview.appendChild(wrapper);
            });
        });
    });


    const evidenceInput =
        document.getElementById('evidence-images-input');

    const newEvidenceGrid =
        document.getElementById('new-evidence-grid');

    const newEvidenceWrapper =
        document.getElementById('new-evidence-wrapper');

    const existingImagesInput =
        document.getElementById('existing-images-json');

    let selectedEvidenceFiles = [];

    function syncEvidenceFiles() {
        if (!evidenceInput) return;

        const transfer = new DataTransfer();

        selectedEvidenceFiles.forEach(file => {
            transfer.items.add(file);
        });

        evidenceInput.files = transfer.files;
    }

    function renderNewEvidence() {
        if (!newEvidenceGrid || !newEvidenceWrapper) return;

        newEvidenceGrid.innerHTML = '';

        newEvidenceWrapper.style.display =
            selectedEvidenceFiles.length ? '' : 'none';

        selectedEvidenceFiles.forEach((file, index) => {

            const col = document.createElement('div');
            col.className = 'col-6 col-md-4 col-xl-3';

            const box = document.createElement('div');
            box.className =
                'border rounded p-2 position-relative h-100';

            const img = document.createElement('img');

            img.src = URL.createObjectURL(file);
            img.style.width = '100%';
            img.style.height = '150px';
            img.style.objectFit = 'cover';
            img.style.borderRadius = '8px';

            const button = document.createElement('button');

            button.type = 'button';
            button.className =
                'btn btn-danger btn-sm w-100 mt-2';

            button.textContent = 'Remove';

            button.addEventListener('click', function () {
                selectedEvidenceFiles.splice(index, 1);

                syncEvidenceFiles();
                renderNewEvidence();
            });

            box.appendChild(img);
            box.appendChild(button);
            col.appendChild(box);

            newEvidenceGrid.appendChild(col);
        });
    }

    if (evidenceInput) {
        evidenceInput.addEventListener('change', function () {

            const incoming = Array.from(evidenceInput.files);

            selectedEvidenceFiles = [
                ...selectedEvidenceFiles,
                ...incoming
            ].slice(0, 20);

            syncEvidenceFiles();
            renderNewEvidence();
        });
    }

    document.querySelectorAll(
        '.remove-existing-image'
    ).forEach(button => {

        button.addEventListener('click', function () {

            const item =
                button.closest('.existing-evidence-item');

            if (!item) return;

            const removedUrl = item.dataset.url;

            let existing = [];

            try {
                existing = JSON.parse(
                    existingImagesInput.value || '[]'
                );
            } catch (_) {}

            existing = existing.filter(
                url => url !== removedUrl
            );

            existingImagesInput.value =
                JSON.stringify(existing);

            item.remove();
        });
    });
    const overallInput = document.getElementById('overall-score');
    const overallBadge = document.getElementById('overall-score-badge');

    function statusScore(status) {
        if (status === 'pass') return 100;
        if (status === 'warning') return 60;
        if (status === 'fail') return 20;
        return 0;
    }

    function collectInspection() {

        const checklist = [];
        const categoryScores = {};
        const issues = [];

        document.querySelectorAll('.inspection-section').forEach(section => {

            const sectionName = section.dataset.section;
            const sectionKey = section.dataset.key;

            const items = [];
            let total = 0;
            let count = 0;

            section.querySelectorAll('.inspection-item').forEach(item => {

                const name = item.dataset.name;

                const selected = item.querySelector(
                    '.inspection-status:checked'
                );

                const status = selected
                    ? selected.value
                    : 'pass';

                const note = item.querySelector(
                    '.inspection-note'
                ).value.trim();

                items.push({
                    name: name,
                    status: status,
                    note: note
                });

                total += statusScore(status);
                count++;

                if (status === 'warning' || status === 'fail') {
                    issues.push({
                        title: name,
                        status: status,
                        note: note,
                        section: sectionName
                    });
                }
            });

            const score = count > 0
                ? Math.round(total / count)
                : 0;

            categoryScores[sectionKey] = score;

            checklist.push({
                section: sectionName,
                items: items
            });

            const badge = section.querySelector('.category-score');

            if (badge) {
                badge.textContent = score + '%';

                badge.classList.remove(
                    'bg-success',
                    'bg-warning',
                    'bg-danger',
                    'bg-secondary'
                );

                if (score >= 80) {
                    badge.classList.add('bg-success');
                } else if (score >= 60) {
                    badge.classList.add('bg-warning');
                } else {
                    badge.classList.add('bg-danger');
                }
            }
        });

        const scoreValues = Object.values(categoryScores);

        const overallPercent = scoreValues.length
            ? scoreValues.reduce((a,b) => a + b, 0) / scoreValues.length
            : 0;

        const overallTen = (overallPercent / 10).toFixed(1);

        overallInput.value = overallTen;
        overallBadge.textContent = overallTen + ' / 10';

        document.getElementById('checklist-json').value =
            JSON.stringify(checklist);

        document.getElementById('category-scores-json').value =
            JSON.stringify(categoryScores);

        document.getElementById('issues-summary-json').value =
            JSON.stringify(issues);

        const bodyMap = {};

        document.querySelectorAll('.body-panel').forEach(panel => {
            const key = panel.dataset.key;
            const status = panel.querySelector(
                '.body-panel-status'
            ).value;

            const note = panel.querySelector(
                '.body-panel-note'
            ).value.trim();

            const code = panel.querySelector(
                '.body-panel-code'
            )?.value || '';

            bodyMap[key] = {
                status: status,
                code: code,
                note: note
            };
        });

        document.getElementById('body-map-json').value =
            JSON.stringify(bodyMap);

        return {
            checklist,
            categoryScores,
            issues,
            bodyMap,
            overallTen
        };
    }

    document.querySelectorAll(
        '.inspection-status, .inspection-note, .body-panel-status, .body-panel-code, .body-panel-note'
    ).forEach(el => {
        el.addEventListener('change', collectInspection);
        el.addEventListener('input', collectInspection);
    });

    if (form) {
    form.addEventListener('submit', function () {
        collectInspection();
    });
    }

    collectInspection();

    const saveAndPublish = document.getElementById('save-and-publish');

    if (saveAndPublish) {
        saveAndPublish.addEventListener('click', async function () {

            collectInspection();

            const formData = new FormData(form);

            try {
                const response = await fetch(form.action, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN':
                            document.querySelector('meta[name="csrf-token"]')
                                ?.getAttribute('content') || ''
                    },
                    body: formData
                });

                if (!response.ok) {
                    form.submit();
                    return;
                }

                document.getElementById('publish-form').submit();

            } catch (e) {
                form.submit();
            }
        });
    }
});
</script>

@endsection