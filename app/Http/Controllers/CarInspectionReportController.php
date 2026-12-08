<?php

namespace App\Http\Controllers;

use App\Models\CarInspectionReport;
use App\Services\ResponseService;
use App\Services\FileService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CarInspectionReportController extends Controller
{
    public function index()
    {
        ResponseService::noPermissionThenSendJson(
            'car-inspection-report-list'
        );

        $reports = CarInspectionReport::query()
            ->latest()
            ->paginate(30);

        return view(
            'car_inspection_reports.index',
            compact('reports')
        );
    }

    public function create(Request $request) {

        /* CA_INSPECTION_REQUEST_START_FLOW */
        $inspectionRequest = null;

        if ($request->filled('request_id')) {

            $inspectionRequest =
                \App\Models\CarInspectionRequest::findOrFail(
                    (int) $request->input('request_id')
                );

            /*
             * Do not reopen completed/canceled requests.
             */
            if (
                ! in_array(
                    $inspectionRequest->status,
                    [
                        \App\Models\ServiceRequest::STATUS_COMPLETED,
                        \App\Models\ServiceRequest::STATUS_CANCELED,
                    ],
                    true
                )
            ) {
                $inspectionRequest->update([
                    'status' =>
                        \App\Models\ServiceRequest::STATUS_IN_PROGRESS,
                ]);
            }

            /*
             * Continue existing draft report instead of creating duplicates.
             */
            $existingReport =
                \App\Models\CarInspectionReport::query()
                    ->where(
                        'car_inspection_request_id',
                        $inspectionRequest->id
                    )
                    ->where('status', '!=', 'published')
                    ->latest()
                    ->first();

            if ($existingReport) {
                return redirect()->route(
                    'car-inspection-reports.edit',
                    $existingReport
                );
            }
        }


        ResponseService::noPermissionThenSendJson(
            'car-inspection-report-create'
        );

        return view('car_inspection_reports.form', [
            'report' => new CarInspectionReport(),
        ]);
    }

    public function store(Request $request)
    {
        ResponseService::noPermissionThenSendJson(
            'car-inspection-report-create'
        );

        $data = $this->validatedData($request);

        $data['category_scores'] =
            $this->decodeJson($request->category_scores);

        $data['checklist'] =
            $this->decodeJson($request->checklist);

        $data['item_evidence'] =
            $this->buildItemEvidence($request);

        $data['issues_summary'] =
            $this->decodeJson($request->issues_summary);

        $data['body_map'] =
            $this->decodeJson($request->body_map);

        $data['body_evidence'] =
            $this->buildBodyEvidence($request);

        $data['checklist'] =
            $this->embedItemEvidence(
                $data['checklist'] ?? [],
                $data['item_evidence'] ?? []
            );

        $data['issues_summary'] =
            $this->embedIssueEvidence(
                $data['issues_summary'] ?? [],
                $data['checklist'] ?? []
            );

        $data['images'] =
            $this->buildEvidenceImages($request);


        $data['car_inspection_request_id'] =
            $request->filled('car_inspection_request_id')
                ? (int) $request->input('car_inspection_request_id')
                : null;

        $data['user_id'] =
            $request->filled('user_id')
                ? (int) $request->input('user_id')
                : null;

        /*
         * If request ID is supplied but User ID is blank,
         * automatically resolve the customer from inspection request.
         */
        if (
            $data['car_inspection_request_id'] &&
            ! $data['user_id']
        ) {
            $inspectionRequest =
                \App\Models\CarInspectionRequest::find(
                    $data['car_inspection_request_id']
                );

            if ($inspectionRequest) {
                $data['user_id'] =
                    $inspectionRequest->user_id ?? null;
            }
        }

        CarInspectionReport::create($data);

        return redirect()
            ->route('car-inspection-reports.index')
            ->with('success', 'Inspection report created.');
    }

    public function edit(CarInspectionReport $report)
    {
        ResponseService::noPermissionThenSendJson(
            'car-inspection-report-update'
        );

        return view(
            'car_inspection_reports.form',
            compact('report')
        );
    }

    public function update(
        Request $request,
        CarInspectionReport $report
    ) {

        ResponseService::noPermissionThenSendJson(
            'car-inspection-report-update'
        );

        $data = $this->validatedData($request);

        $data['category_scores'] =
            $this->decodeJson($request->category_scores);

        $data['checklist'] =
            $this->decodeJson($request->checklist);

        $data['item_evidence'] =
            $this->buildItemEvidence(
                $request,
                $report->item_evidence ?? []
            );

        $data['issues_summary'] =
            $this->decodeJson($request->issues_summary);

        $data['body_map'] =
            $this->decodeJson($request->body_map);

        $data['body_evidence'] =
            $this->buildBodyEvidence(
                $request,
                $report->body_evidence ?? []
            );

        $data['checklist'] =
            $this->embedItemEvidence(
                $data['checklist'] ?? [],
                $data['item_evidence'] ?? []
            );

        $data['issues_summary'] =
            $this->embedIssueEvidence(
                $data['issues_summary'] ?? [],
                $data['checklist'] ?? []
            );

        $data['images'] =
            $this->buildEvidenceImages(
                $request,
                $report->images ?? []
            );


        $data['car_inspection_request_id'] =
            $request->filled('car_inspection_request_id')
                ? (int) $request->input('car_inspection_request_id')
                : null;

        $data['user_id'] =
            $request->filled('user_id')
                ? (int) $request->input('user_id')
                : null;

        /*
         * If request ID is supplied but User ID is blank,
         * automatically resolve the customer from inspection request.
         */
        if (
            $data['car_inspection_request_id'] &&
            ! $data['user_id']
        ) {
            $inspectionRequest =
                \App\Models\CarInspectionRequest::find(
                    $data['car_inspection_request_id']
                );

            if ($inspectionRequest) {
                $data['user_id'] =
                    $inspectionRequest->user_id ?? null;
            }
        }

        $report->update($data);

        return back()->with(
            'success',
            'Inspection report updated.'
        );
    }


    public function uploadEvidence(Request $request)
    {
        ResponseService::noPermissionThenSendJson(
            'car-inspection-report-create'
        );

        $validated = $request->validate([
            'image' =>
                'required|image|mimes:jpg,jpeg,png,webp|max:8192',

            'kind' =>
                'required|in:item,body,general',
        ]);

        $folder = match($validated['kind']) {
            'body' =>
                'car-inspection-reports/body',

            'item' =>
                'car-inspection-reports/items',

            default =>
                'car-inspection-reports/evidence',
        };

        $path =
            FileService::compressAndUploadInspectionWatermark(
                $request->file('image'),
                $folder
            );

        return response()->json([
            'success' => true,
            'path' => $path,
            'url' => url(Storage::url($path)),
        ]);
    }

    public function publish(CarInspectionReport $report)
    {
        ResponseService::noPermissionThenSendJson(
            'car-inspection-report-publish'
        );

        $report->update([
            'status' => 'published',
            'published_at' => now(),
        ]);

        /* CA_INSPECTION_REQUEST_COMPLETE_FLOW */
        if ($report->car_inspection_request_id) {

            $inspectionRequest =
                \App\Models\CarInspectionRequest::find(
                    $report->car_inspection_request_id
                );

            if ($inspectionRequest) {
                $inspectionRequest->update([
                    'status' =>
                        \App\Models\ServiceRequest::STATUS_COMPLETED,
                ]);
            }
        }



        return back()->with(
            'success',
            'Inspection report published.'
        );
    }

    public function publicReport(Request $request, string $token) {
        $report = CarInspectionReport::query()
            ->where('verification_token', $token)
            ->where('status', 'published')
            ->firstOrFail();

                $report = $this->normalizeReportImageUrls(
            $report,
            $request
        );

return view(
            'car_inspection_reports.public',
            compact('report')
        );
    }

    public function downloadPdf(Request $request, string $token) {
        $report = CarInspectionReport::query()
            ->where('verification_token', $token)
            ->where('status', 'published')
            ->firstOrFail();

                $report = $this->normalizeReportImageUrls(
            $report,
            $request
        );

return view(
            'car_inspection_reports.public',
            [
                'report' => $report,
                'pdfMode' => true,
            ]
        );
    }

    public function apiReport(Request $request, int $requestId)
    {
        $report = CarInspectionReport::query()
            ->where('car_inspection_request_id', $requestId)
            ->where('user_id', $request->user()->id)
            ->where('status', 'published')
            ->latest()
            ->first();

        if (! $report) {
            return response()->json([
                'error' => false,
                'data' => null,
                'message' => 'Inspection report is not ready yet.',
            ]);
        }

        return response()->json([
            'error' => false,
            'data' => [
                'id' => $report->id,
                'request_id' => $report->car_inspection_request_id,
                'overall_score' => $report->overall_score,
                'vehicle_make' => $report->vehicle_make,
                'vehicle_model' => $report->vehicle_model,
                'vehicle_variant' => $report->vehicle_variant,
                'model_year' => $report->model_year,
                'registration_number' => $report->registration_number,
                'inspected_at' => optional($report->inspected_at)->toIso8601String(),

                'report_url' => route(
                    'car-inspection-reports.public',
                    $report->verification_token
                ),

                'pdf_url' => route(
                    'car-inspection-reports.pdf',
                    $report->verification_token
                ),

                'verification_token' => $report->verification_token,
            ],
        ]);
    }

    private function validatedData(Request $request): array
    {
        return $request->validate([
            'car_inspection_request_id' => 'nullable|integer',
            'user_id' => 'nullable|integer',

            'status' => 'nullable|in:draft,published',

            'vehicle_make' => 'nullable|string|max:100',
            'vehicle_model' => 'nullable|string|max:100',
            'vehicle_variant' => 'nullable|string|max:100',

            'registration_number' => 'nullable|string|max:100',
            'chassis_number' => 'nullable|string|max:100',
            'engine_number' => 'nullable|string|max:100',

            'model_year' => 'nullable|integer|min:1950|max:2100',
            'mileage' => 'nullable|integer|min:0',

            'fuel_type' => 'nullable|string|max:50',
            'transmission' => 'nullable|string|max:50',
            'color' => 'nullable|string|max:50',

            'registered_city' => 'nullable|string|max:100',
            'inspection_city' => 'nullable|string|max:100',

            'overall_score' => 'nullable|numeric|min:0|max:10',

            'inspector_notes' => 'nullable|string',
            'inspector_name' => 'nullable|string|max:150',

            'inspected_at' => 'nullable|date',
        ]);
    }




    private function sectionEvidenceKey(string $name): string
    {
        return match ($name) {
            'Engine & Transmission' =>
                'engine_transmission_clutch',

            'Brakes' =>
                'brakes',

            'Suspension & Steering' =>
                'suspension_steering',

            'Exterior & Body' =>
                'exterior_body',

            'Interior' =>
                'interior',

            'AC & Heater' =>
                'ac_heater',

            'Electrical & Electronics' =>
                'electrical_electronics',

            'Tyres & Wheels' =>
                'tyres',

            'Road Test' =>
                'road_test',

            'Engine Compartment' =>
                'engine_compartment',

            'Underbody & Chassis' =>
                'underbody_chassis',

            'OBD & Warning Lights' =>
                'obd_warning_lights',

            default => strtolower(
                preg_replace(
                    '/[^a-zA-Z0-9]+/',
                    '_',
                    trim($name)
                )
            ),
        };
    }

    private function embedItemEvidence(
        array $checklist,
        array $evidence
    ): array {
        foreach ($checklist as $sectionIndex => $section) {
            $sectionKey = $this->sectionEvidenceKey(
                (string) ($section['section'] ?? '')
            );

            foreach (($section['items'] ?? []) as $itemIndex => $item) {
                $key = $sectionKey . ':' . $itemIndex;

                $checklist[$sectionIndex]['items'][$itemIndex]['images'] =
                    array_values(
                        $evidence[$key] ??
                        ($item['images'] ?? [])
                    );
            }
        }

        return $checklist;
    }

    private function embedIssueEvidence(
        array $issues,
        array $checklist
    ): array {
        foreach ($issues as $issueIndex => $issue) {
            $title = (string) (
                $issue['title'] ??
                $issue['name'] ??
                ''
            );

            $sectionName = (string) (
                $issue['section'] ?? ''
            );

            foreach ($checklist as $section) {
                if (
                    $sectionName !== '' &&
                    ($section['section'] ?? '') !== $sectionName
                ) {
                    continue;
                }

                foreach (($section['items'] ?? []) as $item) {
                    if (($item['name'] ?? '') !== $title) {
                        continue;
                    }

                    $issues[$issueIndex]['images'] =
                        $item['images'] ?? [];

                    break 2;
                }
            }
        }

        return $issues;
    }

    private function buildBodyEvidence(
        Request $request,
        array $current = []
    ): array {
        $existing = $this->decodeJson(
            $request->input('existing_body_evidence')
        );

        $result = is_array($existing)
            ? $existing
            : $current;

        $uploaded =
            $request->file('body_evidence_files', []);

        if (! is_array($uploaded)) {
            return $result;
        }

        foreach ($uploaded as $panel => $files) {

            if (! is_array($files)) {
                $files = [$files];
            }

            if (! isset($result[$panel])) {
                $result[$panel] = [];
            }

            foreach ($files as $file) {

                if (
                    ! $file ||
                    ! method_exists($file, 'isValid') ||
                    ! $file->isValid()
                ) {
                    continue;
                }

                $extension = strtolower(
                    $file->getClientOriginalExtension()
                );

                /*
                 * WebP is intentionally skipped here because the existing
                 * watermark service only guarantees watermark processing
                 * for JPEG/PNG.
                 */
                if (! in_array(
                    $extension,
                    ['jpg', 'jpeg', 'png'],
                    true
                )) {
                    continue;
                }

                $path =
                    FileService::compressAndUploadInspectionWatermark(
                        $file,
                        'car-inspection-reports/body'
                    );

                $result[$panel][] =
                    url(Storage::url($path));
            }

            $result[$panel] =
                array_values(
                    array_unique(
                        array_filter($result[$panel])
                    )
                );

            if (empty($result[$panel])) {
                unset($result[$panel]);
            }
        }

        return $result;
    }

    private function buildItemEvidence(
        Request $request,
        array $current = []
    ): array {
        $existing = $this->decodeJson(
            $request->input('existing_item_evidence')
        );

        $result = is_array($existing)
            ? $existing
            : $current;

        $uploaded =
            $request->file('item_evidence_files', []);

        if (! is_array($uploaded)) {
            return $result;
        }

        foreach ($uploaded as $key => $files) {

            if (! is_array($files)) {
                $files = [$files];
            }

            if (! isset($result[$key])) {
                $result[$key] = [];
            }

            foreach ($files as $file) {

                if (
                    ! $file ||
                    ! method_exists($file, 'isValid') ||
                    ! $file->isValid()
                ) {
                    continue;
                }

                $extension = strtolower(
                    $file->getClientOriginalExtension()
                );

                if (! in_array(
                    $extension,
                    ['jpg', 'jpeg', 'png'],
                    true
                )) {
                    continue;
                }

                $path =
                    FileService::compressAndUploadInspectionWatermark(
                        $file,
                        'car-inspection-reports/items'
                    );

                $result[$key][] =
                    url(Storage::url($path));
            }

            $result[$key] =
                array_values(
                    array_unique(
                        array_filter($result[$key])
                    )
                );

            if (empty($result[$key])) {
                unset($result[$key]);
            }
        }

        return $result;
    }

    private function buildEvidenceImages(
        Request $request,
        array $current = []
    ): array {
        $request->validate([
            'evidence_images' => 'nullable|array|max:20',
            'evidence_images.*' =>
                'image|mimes:jpg,jpeg,png,webp|max:8192',
            'existing_images' => 'nullable|string',
        ]);

        $existing = $this->decodeJson(
            $request->input('existing_images')
        );

        $images = is_array($existing)
            ? $existing
            : $current;

        if ($request->hasFile('evidence_images')) {
            foreach ($request->file('evidence_images') as $file) {
                if (! $file || ! $file->isValid()) {
                    continue;
                }

                $path = FileService::compressAndUploadInspectionWatermark(
                    $file,
                    'car-inspection-reports'
                );

                $images[] = url(Storage::url($path));
            }
        }

        return array_values(
            array_unique(
                array_filter($images)
            )
        );
    }

    private function decodeJson(?string $value): ?array
    {
        if (!$value) {
            return null;
        }

        return json_decode($value, true);
    }


    private function normalizeReportImageUrls(
        CarInspectionReport $report,
        Request $request
    ): CarInspectionReport {
        $baseUrl = $request->getSchemeAndHttpHost();

        $normalize = function ($value) use (&$normalize, $baseUrl) {

            if (is_array($value)) {
                return array_map(
                    fn ($item) => $normalize($item),
                    $value
                );
            }

            if (! is_string($value)) {
                return $value;
            }

            /*
             * Replace local development host saved in DB
             * with the host currently opening the report.
             *
             * Mac browser:
             *   http://127.0.0.1:8000
             *
             * Android emulator:
             *   http://10.0.2.2:8000
             */
            $value = preg_replace(
                '#https?://(?:127\.0\.0\.1|localhost|10\.0\.2\.2):8000#',
                $baseUrl,
                $value
            );

            return $value;
        };

        foreach ([
            'images',
            'item_evidence',
            'body_evidence',
            'checklist',
            'issues_summary',
            'body_map',
        ] as $field) {

            $report->setAttribute(
                $field,
                $normalize(
                    $report->getAttribute($field) ?? []
                )
            );
        }

        return $report;
    }


}
