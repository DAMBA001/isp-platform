<?php

namespace App\Services;

use App\Models\Account;
use App\Models\Event;
use Illuminate\Support\Collection;

class AlertService
{
    public function createAlert(
        int $accountId,
        int $siteId,
        string $eventType,
        string $severity,
        string $title,
        string $message,
        ?int $mikrotikDeviceId = null,
        ?string $relatedType = null,
        ?int $relatedId = null
    ): Event {
        return Event::create([
            'account_id' => $accountId,
            'site_id' => $siteId,
            'mikrotik_device_id' => $mikrotikDeviceId,
            'event_type' => $eventType,
            'severity' => $severity,
            'is_alert' => true,
            'read_at' => null,
            'title' => $title,
            'message' => $message,
            'related_type' => $relatedType,
            'related_id' => $relatedId,
        ]);
    }

    public function createFromEvent(Event $event): Event
    {
        if ($event->is_alert) {
            return $event;
        }

        $event->update([
            'is_alert' => true,
            'read_at' => null,
        ]);

        return $event->fresh(['site', 'mikrotikDevice']);
    }

    public function unreadCount(Account $account): int
    {
        return Event::forAccount($account->id)
            ->alerts()
            ->unread()
            ->count();
    }

    public function recentAlerts(Account $account, int $limit = 20): Collection
    {
        return Event::forAccount($account->id)
            ->alerts()
            ->with(['site', 'mikrotikDevice'])
            ->latest()
            ->limit($limit)
            ->get();
    }

    public function recentHighAlerts(Account $account, int $limit = 5): Collection
    {
        return Event::forAccount($account->id)
            ->alerts()
            ->whereIn('severity', ['warning', 'critical'])
            ->with(['site', 'mikrotikDevice'])
            ->latest()
            ->limit($limit)
            ->get();
    }

    public function markRead(Event $alert): Event
    {
        if (! $alert->read_at) {
            $alert->update(['read_at' => now()]);
        }

        return $alert->fresh();
    }

    public function markAllRead(Account $account): int
    {
        return Event::forAccount($account->id)
            ->alerts()
            ->unread()
            ->update(['read_at' => now()]);
    }
}
