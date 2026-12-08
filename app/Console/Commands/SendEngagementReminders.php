<?php

namespace App\Console\Commands;

use App\Models\UserEngagementReminder;
use App\Models\UserFcmToken;
use App\Services\NotificationService;
use Carbon\Carbon;
use Illuminate\Console\Command;

class SendEngagementReminders extends Command
{
    protected $signature = 'engagement:send-reminders';

    protected $description = 'Send the strongest pending engagement reminder for each user';

    public function handle(): int
    {
        /*
         * Do NOT send every pending category.
         *
         * Behaviour:
         * 1. Wait until the user's whole current browsing session has been
         *    inactive long enough for all pending reminders to become due.
         * 2. Pick only the most recently interacted interest.
         * 3. Send ONE notification.
         * 4. Mark the rest of that session as consumed so they cannot arrive
         *    together afterwards.
         */

        $userIds = UserEngagementReminder::query()
            ->whereNull('sent_at')
            ->where('due_at', '<=', now())
            ->select('user_id')
            ->distinct()
            ->limit(100)
            ->pluck('user_id');

        $sent = 0;

        foreach ($userIds as $userId) {
            $pending = UserEngagementReminder::query()
                ->where('user_id', $userId)
                ->whereNull('sent_at')
                ->get();

            if ($pending->isEmpty()) {
                continue;
            }

            /*
             * If the user interacted with another section more recently,
             * that newer reminder is still inside its 3-minute window.
             * Wait instead of sending an older category.
             */
            $hasFutureReminder = $pending->contains(function ($row) {
                return $row->due_at
                    && Carbon::parse($row->due_at)->isFuture();
            });

            if ($hasFutureReminder) {
                continue;
            }

            /*
             * Strongest available signal without spamming:
             * latest actual interaction wins.
             *
             * Re-opening/searching the same interest updates
             * last_opened_at, so that interest naturally becomes strongest.
             */
            $candidate = $pending
                ->sortByDesc(function ($row) {
                    $time = $row->last_opened_at
                        ?? $row->updated_at
                        ?? $row->created_at;

                    return Carbon::parse($time)->timestamp;
                })
                ->first();

            if (! $candidate) {
                continue;
            }

            $tokens = UserFcmToken::query()
                ->where('user_id', $userId)
                ->pluck('fcm_token')
                ->filter()
                ->unique()
                ->values()
                ->all();

            if (empty($tokens)) {
                continue;
            }

            $data = is_array($candidate->data)
                ? $candidate->data
                : (json_decode((string) $candidate->data, true) ?: []);

            $data['type'] = 'engagement-reminder';
            $data['interest_key'] = $candidate->interest_key;

            $result = NotificationService::sendFcmNotification(
                $tokens,
                $candidate->title,
                $candidate->message,
                'engagement-reminder',
                $data
            );

            if (($result['error'] ?? false) === true) {
                continue;
            }

            /*
             * Important:
             * consume ALL reminders from this browsing session.
             * Only the selected candidate was pushed to the user.
             */
            UserEngagementReminder::query()
                ->whereIn('id', $pending->pluck('id'))
                ->update([
                    'sent_at' => now(),
                ]);

            $sent++;
        }

        $this->info("Sent {$sent} engagement reminder(s).");

        return self::SUCCESS;
    }
}
