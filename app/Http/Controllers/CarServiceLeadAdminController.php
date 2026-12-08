<?php

namespace App\Http\Controllers;

use App\Models\CarServiceLead;
use App\Services\ResponseService;
use Illuminate\Http\Request;

class CarServiceLeadAdminController extends Controller
{
    public function index(Request $request)
    {
        ResponseService::noPermissionThenSendJson('car-inspection-lead-list');

        $query = CarServiceLead::query()->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = trim((string) $request->search);

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('mobile', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('service_type', 'like', "%{$search}%");
            });
        }

        $leads = $query->paginate(30)->withQueryString();

        return view('car_service_leads.index', compact('leads'));
    }

    public function update(Request $request, CarServiceLead $lead)
    {
        ResponseService::noPermissionThenSendJson('car-inspection-lead-update');

        $validated = $request->validate([
            'status' => 'required|in:opened,details_started,booked,contacted,inspection_scheduled,inspected,report_ready,cancelled',
        ]);

        $lead->update($validated);

        return back()->with('success', __('Lead updated successfully.'));
    }
}
