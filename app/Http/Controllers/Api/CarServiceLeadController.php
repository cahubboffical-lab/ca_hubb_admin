<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\CarServiceLead;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CarServiceLeadController extends Controller
{
    public function opened(Request $request)
    {
        $validated = $request->validate([
            'service_type' => 'required|string|max:100',
            'session_key' => 'nullable|string|max:150',
        ]);

        $user = Auth::user();

        $lead = CarServiceLead::query()
            ->where('user_id', $user?->id)
            ->where('service_type', $validated['service_type'])
            ->where('status', 'opened')
            ->where('created_at', '>=', now()->subMinutes(30))
            ->latest()
            ->first();

        if (!$lead) {
            $lead = CarServiceLead::create([
                'user_id' => $user?->id,
                'service_type' => $validated['service_type'],
                'name' => $user?->name,
                'mobile' => $user?->mobile,
                'email' => $user?->email,
                'status' => 'opened',
                'source' => 'app',
                'session_key' => $validated['session_key'] ?? null,
                'last_opened_at' => now(),
            ]);
        } else {
            $lead->update([
                'last_opened_at' => now(),
            ]);
        }

        return response()->json([
            'error' => false,
            'data' => $lead,
        ]);
    }
}
