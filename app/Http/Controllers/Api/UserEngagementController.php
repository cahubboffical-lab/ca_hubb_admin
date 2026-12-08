<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\UserEngagementReminder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class UserEngagementController extends Controller
{
    private const CONFIG = [
        'car_inspection' => [
            'title' => 'Car inspection complete karni baqi hai 🔍',
            'message' => 'Sirf kuch steps aur — inspection request complete karein aur trusted vehicle report hasil karein.',
            'route' => 'car_inspection',
        ],

        'car_finance' => [
            'title' => 'Car finance options dekh rahe thay? 🚗',
            'message' => 'Top banks, finance rates aur monthly estimate ready hain. Details dobara check karein.',
            'route' => 'car_finance',
        ],

        'property' => [
            'title' => 'Property search continue karein 🏠',
            'message' => 'Jo properties aap dekh rahe thay un jaisi aur listings CA HUBB par check karein.',
            'route' => 'property',
        ],

        'motors' => [
            'title' => 'Car search continue karein 🚘',
            'message' => 'Latest Motors listings aur available vehicles dobara check karein.',
            'route' => 'motors',
        ],

        'electronics' => [
            'title' => 'Latest listings miss na karein 📱',
            'message' => 'Electronics aur related marketplace listings dobara check karein.',
            'route' => 'electronics',
        ],
    ];

    public function opened(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'interest_key' => ['required', 'string', 'max:80'],
        ]);

        $key = $validated['interest_key'];

        if (! isset(self::CONFIG[$key])) {
            return response()->json([
                'error' => true,
                'message' => 'Unsupported engagement key.',
            ], 422);
        }

        $user = $request->user();

        if (! $user) {
            return response()->json([
                'error' => false,
                'message' => 'Guest engagement ignored.',
            ]);
        }

        $config = self::CONFIG[$key];

        /*
         * Anti-spam:
         * If this reminder was already sent during the last 24 hours,
         * don't create another one.
         */
        $recentlySent = UserEngagementReminder::query()
            ->where('user_id', $user->id)
            ->where('interest_key', $key)
            ->whereNotNull('sent_at')
            ->where('sent_at', '>=', now()->subHours(24))
            ->exists();

        if ($recentlySent) {
            return response()->json([
                'error' => false,
                'message' => 'Reminder already sent recently.',
            ]);
        }

        /*
         * Repeated clicks before notification:
         * keep ONE pending reminder and move it to 3 min after latest view.
         */
        $reminder = UserEngagementReminder::query()
            ->where('user_id', $user->id)
            ->where('interest_key', $key)
            ->whereNull('sent_at')
            ->latest('id')
            ->first();

        if (! $reminder) {
            $reminder = new UserEngagementReminder();
            $reminder->user_id = $user->id;
            $reminder->interest_key = $key;
        }

        $reminder->title = $config['title'];
        $reminder->message = $config['message'];
        $reminder->data = [
            'type' => 'engagement-reminder',
            'interest_key' => $key,
            'route' => $config['route'],
        ];
        $reminder->last_opened_at = now();
        $reminder->due_at = now()->addMinutes(3);
        $reminder->save();

        return response()->json([
            'error' => false,
            'message' => 'Engagement reminder scheduled.',
            'data' => [
                'id' => $reminder->id,
                'due_at' => $reminder->due_at,
            ],
        ]);
    }
}
