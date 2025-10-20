<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Guest;
use Illuminate\Http\Request;

class GuestController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
    }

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

        $guests = $query->paginate(20);

        // Get statistics
        $stats = [
            'total' => Guest::count(),
            'unread' => Guest::where('view', 0)->count(),
            'read' => Guest::where('view', 1)->count(),
            'published' => Guest::where('published', 1)->count(),
            'unpublished' => Guest::where('published', 0)->count(),
        ];

        return view('admin.guests.index', compact('guests', 'stats'));
    }

    public function show(Guest $guest)
    {
        // Mark as read when viewing
        if (!$guest->is_read) {
            $guest->markAsRead();
        }

        return view('admin.guests.show', compact('guest'));
    }

    public function destroy(Guest $guest)
    {
        $guest->delete();

        return redirect()->route('admin.guests.index')
            ->with('success', 'تم حذف الرسالة بنجاح');
    }

    public function markAsRead(Guest $guest)
    {
        $guest->markAsRead();

        return redirect()->back()->with('success', 'تم وضع علامة مقروء على الرسالة');
    }

    public function markAsUnread(Guest $guest)
    {
        $guest->update(['view' => 0]);

        return redirect()->back()->with('success', 'تم وضع علامة غير مقروء على الرسالة');
    }

    /**
     * Publish a guest message
     */
    public function publish(Guest $guest)
    {
        $guest->publish();

        return redirect()->back()->with('success', 'تم نشر الرسالة بنجاح');
    }

    /**
     * Unpublish a guest message
     */
    public function unpublish(Guest $guest)
    {
        $guest->unpublish();

        return redirect()->back()->with('success', 'تم إلغاء نشر الرسالة');
    }

    public function bulkDelete(Request $request)
    {
        $request->validate([
            'guest_ids' => 'required|array',
            'guest_ids.*' => 'exists:guest,id'
        ]);

        Guest::whereIn('id', $request->guest_ids)->delete();

        return redirect()->route('admin.guests.index')
            ->with('success', 'تم حذف الرسائل المحددة بنجاح');
    }

    public function bulkMarkAsRead(Request $request)
    {
        $request->validate([
            'guest_ids' => 'required|array',
            'guest_ids.*' => 'exists:guest,id'
        ]);

        Guest::whereIn('id', $request->guest_ids)->update(['view' => 1]);

        return redirect()->route('admin.guests.index')
            ->with('success', 'تم وضع علامة مقروء على الرسائل المحددة');
    }

    /**
     * Bulk publish guest messages
     */
    public function bulkPublish(Request $request)
    {
        $request->validate([
            'guest_ids' => 'required|array',
            'guest_ids.*' => 'exists:guest,id'
        ]);

        $count = Guest::whereIn('id', $request->guest_ids)->update(['published' => 1]);

        return redirect()->route('admin.guests.index')
            ->with('success', "تم نشر {$count} رسالة بنجاح");
    }

    /**
     * Bulk unpublish guest messages
     */
    public function bulkUnpublish(Request $request)
    {
        $request->validate([
            'guest_ids' => 'required|array',
            'guest_ids.*' => 'exists:guest,id'
        ]);

        $count = Guest::whereIn('id', $request->guest_ids)->update(['published' => 0]);

        return redirect()->route('admin.guests.index')
            ->with('success', "تم إلغاء نشر {$count} رسالة");
    }

    /**
     * Get guest statistics for dashboard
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
     * Show moderation dashboard
     */
    public function moderationDashboard()
    {
        $pendingMessages = Guest::where('published', 0)
            ->orderBy('id', 'desc')
            ->paginate(10);

        $stats = $this->getGuestStats();

        return view('admin.guests.moderation', compact('pendingMessages', 'stats'));
    }
}
