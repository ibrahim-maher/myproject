<?php

namespace App\Http\Controllers\Monitor;

use App\Http\Controllers\Controller;
use App\Models\Guest;
use App\Services\MonitoringService;
use App\Http\Requests\ExportGuestsRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MonitorGuestController extends Controller
{
    protected $monitoringService;

    public function __construct(MonitoringService $monitoringService)
    {
        $this->middleware(['auth:monitor', 'monitor.auth']);
        $this->monitoringService = $monitoringService;
    }

    /**
     * Display a listing of guests with advanced filtering (same as admin).
     */
    public function index(Request $request)
    {
        $query = Guest::orderBy('id', 'desc');

        // Filter by read status
        if ($request->has('status')) {
            if ($request->status === 'unread') {
                $query->where('view', 0);
            } elseif ($request->status === 'read') {
                $query->where('view', 1);
            }
        }

        // Filter by published status
        if ($request->has('published')) {
            if ($request->published === 'published') {
                $query->where('published', 1);
            } elseif ($request->published === 'unpublished') {
                $query->where('published', 0);
            }
        }

        // Search functionality
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('comment', 'like', "%{$search}%")
                    ->orWhere('country', 'like', "%{$search}%");
            });
        }

        // Date range filter
        if ($request->has('date_from') && $request->date_from) {
            $query->whereDate('datetime', '>=', $request->date_from);
        }

        if ($request->has('date_to') && $request->date_to) {
            $query->whereDate('datetime', '<=', $request->date_to);
        }

        // Country filter
        if ($request->has('country') && $request->country) {
            $query->where('country', $request->country);
        }

        $guests = $query->paginate(20)->appends($request->query());

        // Get statistics (same as admin)
        $stats = $this->getGuestStats();

        // Log activity
        $this->monitoringService->logActivity(
            Auth::guard('monitor')->user(),
            'viewed_guest_list',
            ['filters' => $request->only(['status', 'published', 'search', 'date_from', 'date_to', 'country'])]
        );

        return view('monitor.guests.index', compact('guests', 'stats'));
    }

    /**
     * Display the specified guest (same as admin).
     */
    public function show(Guest $guest)
    {
        // Log activity
        $this->monitoringService->logActivity(
            Auth::guard('monitor')->user(),
            'viewed_guest',
            ['guest_id' => $guest->id, 'guest_name' => $guest->name]
        );

        return view('monitor.guests.show', compact('guest'));
    }

    /**
     * Mark a guest message as read (Monitor can do this).
     */
    public function markAsRead(Guest $guest)
    {
        $guest->markAsRead();

        $this->monitoringService->logActivity(
            Auth::guard('monitor')->user(),
            'marked_guest_as_read',
            ['guest_id' => $guest->id]
        );

        return redirect()->back()->with('success', 'Message marked as read successfully');
    }

    /**
     * Mark a guest message as unread (Monitor can do this).
     */
    public function markAsUnread(Guest $guest)
    {
        $guest->markAsUnread();

        $this->monitoringService->logActivity(
            Auth::guard('monitor')->user(),
            'marked_guest_as_unread',
            ['guest_id' => $guest->id]
        );

        return redirect()->back()->with('success', 'Message marked as unread successfully');
    }

    /**
     * Publish a guest message (Monitor can do this).
     */
    public function publish(Guest $guest)
    {
        $guest->publish();

        $this->monitoringService->logActivity(
            Auth::guard('monitor')->user(),
            'published_guest',
            ['guest_id' => $guest->id]
        );

        return redirect()->back()->with('success', 'Message published successfully');
    }

    /**
     * Unpublish a guest message (Monitor can do this).
     */
    public function unpublish(Guest $guest)
    {
        $guest->unpublish();

        $this->monitoringService->logActivity(
            Auth::guard('monitor')->user(),
            'unpublished_guest',
            ['guest_id' => $guest->id]
        );

        return redirect()->back()->with('success', 'Message unpublished successfully');
    }

    /**
     * Delete a guest message (Monitor can do this).
     */
    public function destroy(Guest $guest)
    {
        $guestInfo = [
            'id' => $guest->id,
            'name' => $guest->name,
            'email' => $guest->email
        ];

        $guest->delete();

        $this->monitoringService->logActivity(
            Auth::guard('monitor')->user(),
            'deleted_guest',
            $guestInfo
        );

        return redirect()->route('monitor.guests.index')
            ->with('success', 'Message deleted successfully');
    }

    /**
     * Bulk delete guest messages.
     */
    public function bulkDelete(Request $request)
    {
        $request->validate([
            'guest_ids' => 'required|array',
            'guest_ids.*' => 'exists:guest,id'
        ]);

        $count = Guest::whereIn('id', $request->guest_ids)->count();
        Guest::whereIn('id', $request->guest_ids)->delete();

        $this->monitoringService->logActivity(
            Auth::guard('monitor')->user(),
            'bulk_deleted_guests',
            ['count' => $count, 'guest_ids' => $request->guest_ids]
        );

        return redirect()->route('monitor.guests.index')
            ->with('success', "Successfully deleted {$count} messages");
    }

    /**
     * Bulk mark as read.
     */
    public function bulkMarkAsRead(Request $request)
    {
        $request->validate([
            'guest_ids' => 'required|array',
            'guest_ids.*' => 'exists:guest,id'
        ]);

        $count = Guest::whereIn('id', $request->guest_ids)->update(['view' => 1]);

        $this->monitoringService->logActivity(
            Auth::guard('monitor')->user(),
            'bulk_marked_as_read',
            ['count' => $count, 'guest_ids' => $request->guest_ids]
        );

        return redirect()->route('monitor.guests.index')
            ->with('success', "Successfully marked {$count} messages as read");
    }

    /**
     * Bulk publish guest messages.
     */
    public function bulkPublish(Request $request)
    {
        $request->validate([
            'guest_ids' => 'required|array',
            'guest_ids.*' => 'exists:guest,id'
        ]);

        $count = Guest::whereIn('id', $request->guest_ids)->update(['published' => 1]);

        $this->monitoringService->logActivity(
            Auth::guard('monitor')->user(),
            'bulk_published_guests',
            ['count' => $count, 'guest_ids' => $request->guest_ids]
        );

        return redirect()->route('monitor.guests.index')
            ->with('success', "Successfully published {$count} messages");
    }

    /**
     * Bulk unpublish guest messages.
     */
    public function bulkUnpublish(Request $request)
    {
        $request->validate([
            'guest_ids' => 'required|array',
            'guest_ids.*' => 'exists:guest,id'
        ]);

        $count = Guest::whereIn('id', $request->guest_ids)->update(['published' => 0]);

        $this->monitoringService->logActivity(
            Auth::guard('monitor')->user(),
            'bulk_unpublished_guests',
            ['count' => $count, 'guest_ids' => $request->guest_ids]
        );

        return redirect()->route('monitor.guests.index')
            ->with('success', "Successfully unpublished {$count} messages");
    }

    /**
     * Export guests data with filters.
     */
    public function export(ExportGuestsRequest $request)
    {
        $filters = $request->validated();
        $guests = $this->monitoringService->exportGuestsData($filters);

        $filename = 'guests_export_' . now()->format('Y-m-d_H-i-s') . '.' . $filters['format'];

        $this->monitoringService->logActivity(
            Auth::guard('monitor')->user(),
            'exported_guests',
            [
                'format' => $filters['format'],
                'record_count' => $guests->count(),
                'filters' => $filters
            ]
        );

        if ($filters['format'] === 'csv') {
            return $this->exportToCsv($guests, $filename);
        } elseif ($filters['format'] === 'json') {
            return $this->exportToJson($guests, $filename);
        }

        return $this->exportToExcel($guests, $filename);
    }

    /**
     * Get dashboard statistics (same as admin).
     */
    public function statistics()
    {
        $stats = $this->getGuestStats();
        $activityTimeline = $this->monitoringService->getActivityTimeline();
        $topCountries = $this->monitoringService->getTopEmailDomains();
        $recentActivity = $this->monitoringService->getRecentActivity();

        return view('monitor.dashboard', compact('stats', 'activityTimeline', 'topCountries', 'recentActivity'));
    }

    /**
     * Show moderation dashboard (same as admin).
     */
    public function moderationDashboard()
    {
        $pendingMessages = Guest::where('published', 0)
            ->orderBy('id', 'desc')
            ->paginate(10);

        $stats = $this->getGuestStats();

        return view('monitor.guests.moderation', compact('pendingMessages', 'stats'));
    }

    /**
     * Get guest statistics for dashboard (same as admin).
     */
    public function getGuestStats()
    {
        return [
            'total' => Guest::count(),
            'unread' => Guest::where('view', 0)->count(),
            'read' => Guest::where('view', 1)->count(),
            'published' => Guest::where('published', 1)->count(),
            'unpublished' => Guest::where('published', 0)->count(),
            'pending_approval' => Guest::where('view', 0)->where('published', 0)->count(),
            'today' => Guest::whereDate('datetime', today())->count(),
            'this_week' => Guest::where('datetime', '>=', now()->startOfWeek()->format('Y-m-d H:i:s'))
                ->where('datetime', '<=', now()->endOfWeek()->format('Y-m-d H:i:s'))
                ->count(),
            'this_month' => Guest::whereMonth(Guest::raw('STR_TO_DATE(datetime, "%Y-%m-%d %H:%i:%s")'), now()->month)
                ->whereYear(Guest::raw('STR_TO_DATE(datetime, "%Y-%m-%d %H:%i:%s")'), now()->year)
                ->count(),
            'countries_count' => Guest::distinct('country')->whereNotNull('country')->count(),
            'top_countries' => Guest::selectRaw('country, COUNT(*) as count')
                ->whereNotNull('country')
                ->groupBy('country')
                ->orderBy('count', 'desc')
                ->limit(5)
                ->get(),
            'recent_messages' => Guest::orderBy('id', 'desc')->limit(5)->get()
        ];
    }

    /**
     * Export to CSV format.
     */
    private function exportToCsv($guests, $filename)
    {
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function () use ($guests) {
            $file = fopen('php://output', 'w');

            // CSV headers
            fputcsv($file, [
                'ID',
                'Name',
                'Email',
                'Message',
                'Country',
                'Is Published',
                'Is Read',
                'Date',
                'Character Count'
            ]);

            foreach ($guests as $guest) {
                fputcsv($file, [
                    $guest->id,
                    $guest->name,
                    $guest->email,
                    $guest->comment,
                    $guest->country,
                    $guest->is_published ? 'Yes' : 'No',
                    $guest->is_read ? 'Yes' : 'No',
                    $guest->datetime,
                    $guest->character_count,
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Export to JSON format.
     */
    private function exportToJson($guests, $filename)
    {
        $data = $guests->map(function ($guest) {
            return [
                'id' => $guest->id,
                'name' => $guest->name,
                'email' => $guest->email,
                'message' => $guest->comment,
                'country' => $guest->country,
                'is_published' => $guest->is_published,
                'is_read' => $guest->is_read,
                'date' => $guest->datetime,
                'character_count' => $guest->character_count,
                'word_count' => $guest->word_count,
            ];
        });

        $headers = [
            'Content-Type' => 'application/json',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        return response()->json([
            'exported_at' => now()->toISOString(),
            'total_records' => $data->count(),
            'data' => $data
        ], 200, $headers);
    }

    /**
     * Export to Excel format (simplified).
     */
    private function exportToExcel($guests, $filename)
    {
        // For now, return CSV with .xlsx extension
        // You should implement proper Excel export using Laravel Excel package
        return $this->exportToCsv($guests, str_replace('.xlsx', '.csv', $filename));
    }
}
