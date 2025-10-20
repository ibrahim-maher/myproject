<?php
// File: app/Services/MonitoringService.php

namespace App\Services;

use App\Models\Guest;
use App\Models\Monitor;
use Illuminate\Support\Collection;
use Carbon\Carbon;

class MonitoringService
{
    /**
     * Get dashboard statistics.
     */
    public function getDashboardStats(): array
    {
        return [
            'total_guests' => Guest::count(),
            'published_guests' => Guest::published()->count(),
            'unpublished_guests' => Guest::unpublished()->count(),
            'read_guests' => Guest::read()->count(),
            'unread_guests' => Guest::unread()->count(),
            'today_guests' => Guest::whereDate('datetime', today())->count(),
            'this_week_guests' => Guest::where('datetime', '>=', now()->startOfWeek()->format('Y-m-d H:i:s'))
                ->where('datetime', '<=', now()->endOfWeek()->format('Y-m-d H:i:s'))
                ->count(),
            'this_month_guests' => Guest::whereMonth(Guest::raw('STR_TO_DATE(datetime, "%Y-%m-%d %H:%i:%s")'), now()->month)
                ->whereYear(Guest::raw('STR_TO_DATE(datetime, "%Y-%m-%d %H:%i:%s")'), now()->year)
                ->count(),
            'last_30_days' => Guest::where('datetime', '>=', now()->subDays(30)->format('Y-m-d H:i:s'))->count(),
        ];
    }

    /**
     * Get guests activity timeline.
     */
    public function getActivityTimeline(int $days = 30): Collection
    {
        return Guest::selectRaw('DATE(STR_TO_DATE(datetime, "%Y-%m-%d %H:%i:%s")) as date, COUNT(*) as count')
            ->where('datetime', '>=', now()->subDays($days)->format('Y-m-d H:i:s'))
            ->groupBy('date')
            ->orderBy('date')
            ->get();
    }

    /**
     * Get top countries from guest locations.
     */
    public function getTopCountries(int $limit = 10): Collection
    {
        return Guest::selectRaw('country, COUNT(*) as count')
            ->whereNotNull('country')
            ->where('country', '!=', '')
            ->groupBy('country')
            ->orderByDesc('count')
            ->limit($limit)
            ->get();
    }

    /**
     * Get top domains from guest emails.
     */
    public function getTopEmailDomains(int $limit = 10): Collection
    {
        return Guest::selectRaw('
                SUBSTRING_INDEX(email, "@", -1) as domain, 
                COUNT(*) as count
            ')
            ->whereNotNull('email')
            ->where('email', '!=', '')
            ->groupBy('domain')
            ->orderByDesc('count')
            ->limit($limit)
            ->get();
    }

    /**
     * Get recent activity for monitors.
     */
    public function getRecentActivity(int $limit = 50): Collection
    {
        return Guest::orderBy('id', 'desc')
            ->limit($limit)
            ->get()
            ->map(function ($guest) {
                return [
                    'id' => $guest->id,
                    'type' => 'guest_message',
                    'title' => "New message from {$guest->name}",
                    'description' => $guest->short_message,
                    'timestamp' => $guest->created_at,
                    'status' => $guest->status_text,
                    'color' => $guest->status_badge,
                ];
            });
    }

    /**
     * Export guests data to array format.
     */
    public function exportGuestsData(array $filters = []): Collection
    {
        $query = Guest::query();

        // Apply filters (same as admin)
        if (isset($filters['status'])) {
            switch ($filters['status']) {
                case 'published':
                    $query->published();
                    break;
                case 'unpublished':
                    $query->unpublished();
                    break;
                case 'read':
                    $query->read();
                    break;
                case 'unread':
                    $query->unread();
                    break;
            }
        }

        if (isset($filters['date_from'])) {
            $query->whereDate('datetime', '>=', $filters['date_from']);
        }

        if (isset($filters['date_to'])) {
            $query->whereDate('datetime', '<=', $filters['date_to']);
        }

        if (isset($filters['search'])) {
            $search = $filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('comment', 'like', "%{$search}%")
                    ->orWhere('country', 'like', "%{$search}%");
            });
        }

        return $query->orderBy('id', 'desc')->get();
    }

    /**
     * Log monitor activity.
     */
    public function logActivity(Monitor $monitor, string $action, array $details = []): void
    {
        // Log to Laravel's default log
        \Log::info("Monitor Activity", [
            'monitor_id' => $monitor->id,
            'monitor_email' => $monitor->email,
            'monitor_name' => $monitor->name,
            'action' => $action,
            'details' => $details,
            'timestamp' => now(),
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);
    }

    /**
     * Get guest statistics by country.
     */
    public function getGuestStatsByCountry(): Collection
    {
        return Guest::selectRaw('
                country,
                COUNT(*) as total,
                SUM(CASE WHEN published = 1 THEN 1 ELSE 0 END) as published,
                SUM(CASE WHEN view = 1 THEN 1 ELSE 0 END) as read
            ')
            ->whereNotNull('country')
            ->where('country', '!=', '')
            ->groupBy('country')
            ->orderByDesc('total')
            ->get();
    }

    /**
     * Get message statistics by date range.
     */
    public function getMessageStatsByDateRange(string $startDate, string $endDate): array
    {
        $query = Guest::whereBetween('datetime', [$startDate, $endDate]);

        return [
            'total' => $query->count(),
            'published' => $query->where('published', 1)->count(),
            'unpublished' => $query->where('published', 0)->count(),
            'read' => $query->where('view', 1)->count(),
            'unread' => $query->where('view', 0)->count(),
            'average_per_day' => round($query->count() / max(1, Carbon::parse($startDate)->diffInDays($endDate)), 2),
        ];
    }
}
