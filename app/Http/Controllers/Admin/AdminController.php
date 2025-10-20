<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Album;
use App\Models\Song;
use App\Models\Journalism;
use App\Models\Attachment;
use App\Models\Guest;

class AdminController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
    }

    public function dashboard()
    {
        // Calculate comprehensive statistics
        $stats = [
            'albums' => Album::count(),
            'songs' => Song::count(),
            'journalism' => Journalism::count(),
            'attachments' => Attachment::count(),
            'guests' => Guest::count(),
            'unread_messages' => Guest::unread()->count(),
            'read_messages' => Guest::read()->count(),
        ];

        // Get recent data for dashboard display
        $recentGuests = Guest::orderBy('id', 'desc')
            ->limit(5)
            ->get();

        $recentAlbums = Album::with('songs') // Eager load songs for count
            ->latest()
            ->limit(5)
            ->get();

        // Add songs count to each album
        $recentAlbums->each(function ($album) {
            $album->songs_count = $album->songs ? $album->songs->count() : 0;
        });

        // Get recent journalism articles
        $recentJournalism = Journalism::latest()
            ->limit(3)
            ->get();

        // Get recent attachments
        $recentAttachments = Attachment::latest()
            ->limit(3)
            ->get();

        return view('admin.dashboard', compact(
            'stats',
            'recentGuests',
            'recentAlbums',
            'recentJournalism',
            'recentAttachments'
        ));
    }

    public function getUnreadMessagesCount()
    {
        return response()->json([
            'count' => Guest::unread()->count()
        ]);
    }

    public function getDashboardStats()
    {
        $stats = [
            'albums' => Album::count(),
            'songs' => Song::count(),
            'journalism' => Journalism::count(),
            'attachments' => Attachment::count(),
            'guests' => Guest::count(),
            'unread_messages' => Guest::unread()->count(),
            'read_messages' => Guest::read()->count(),
        ];

        return response()->json($stats);
    }
}
