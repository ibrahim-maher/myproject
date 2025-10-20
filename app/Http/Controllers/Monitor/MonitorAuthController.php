<?php

namespace App\Http\Controllers\Monitor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use App\Models\Guest;

class MonitorAuthController extends Controller
{
    /**
     * Show the monitor login form.
     */
    public function showLoginForm()
    {
        return view('monitor.auth.login');
    }

    /**
     * Handle monitor login.
     */
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $credentials = $request->only('email', 'password');

        if (Auth::guard('monitor')->attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            // Update last login timestamp
            Auth::guard('monitor')->user()->updateLastLogin();

            return redirect()->intended(route('monitor.guests.index'));
        }

        throw ValidationException::withMessages([
            'email' => __('auth.failed'),
        ]);
    }

    /**
     * Handle monitor logout.
     */
    public function logout(Request $request)
    {
        Auth::guard('monitor')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('monitor.login');
    }
}

class MonitorGuestController extends Controller
{
    /**
     * Display a listing of guests (monitor view - read-only).
     */
    public function index(Request $request)
    {
        $query = Guest::query();

        // Search functionality
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('message', 'like', "%{$search}%");
            });
        }

        // Status filter
        if ($request->has('status')) {
            switch ($request->status) {
                case 'published':
                    $query->where('is_published', true);
                    break;
                case 'unpublished':
                    $query->where('is_published', false);
                    break;
                case 'read':
                    $query->where('is_read', true);
                    break;
                case 'unread':
                    $query->where('is_read', false);
                    break;
            }
        }

        // Date range filter
        if ($request->has('date_from') && $request->date_from) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->has('date_to') && $request->date_to) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $guests = $query->orderBy('created_at', 'desc')
            ->paginate(20)
            ->appends($request->query());

        return view('monitor.guests.index', compact('guests'));
    }

    /**
     * Display the specified guest (monitor view - read-only).
     */
    public function show(Guest $guest)
    {
        return view('monitor.guests.show', compact('guest'));
    }

    /**
     * Export guests data (CSV/Excel).
     */
    public function export(Request $request)
    {
        $request->validate([
            'format' => 'required|in:csv,xlsx',
            'status' => 'nullable|in:published,unpublished,read,unread',
            'date_from' => 'nullable|date',
            'date_to' => 'nullable|date|after_or_equal:date_from',
        ]);

        $query = Guest::query();

        // Apply filters
        if ($request->status) {
            switch ($request->status) {
                case 'published':
                    $query->where('is_published', true);
                    break;
                case 'unpublished':
                    $query->where('is_published', false);
                    break;
                case 'read':
                    $query->where('is_read', true);
                    break;
                case 'unread':
                    $query->where('is_read', false);
                    break;
            }
        }

        if ($request->date_from) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->date_to) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $guests = $query->orderBy('created_at', 'desc')->get();

        // Generate filename
        $filename = 'guests_export_' . now()->format('Y-m-d_H-i-s') . '.' . $request->format;

        if ($request->format === 'csv') {
            return $this->exportToCsv($guests, $filename);
        }

        return $this->exportToExcel($guests, $filename);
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
                'Is Published',
                'Is Read',
                'Created At',
                'Updated At'
            ]);

            foreach ($guests as $guest) {
                fputcsv($file, [
                    $guest->id,
                    $guest->name,
                    $guest->email,
                    $guest->message,
                    $guest->is_published ? 'Yes' : 'No',
                    $guest->is_read ? 'Yes' : 'No',
                    $guest->created_at->format('Y-m-d H:i:s'),
                    $guest->updated_at->format('Y-m-d H:i:s'),
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Export to Excel format (simplified - you might want to use Laravel Excel package).
     */
    private function exportToExcel($guests, $filename)
    {
        // For now, return CSV with .xlsx extension
        // You should implement proper Excel export using Laravel Excel package
        return $this->exportToCsv($guests, str_replace('.xlsx', '.csv', $filename));
    }

    /**
     * Get dashboard statistics.
     */
    public function statistics()
    {
        $stats = [
            'total_guests' => Guest::count(),
            'published_guests' => Guest::where('is_published', true)->count(),
            'unpublished_guests' => Guest::where('is_published', false)->count(),
            'read_guests' => Guest::where('is_read', true)->count(),
            'unread_guests' => Guest::where('is_read', false)->count(),
            'today_guests' => Guest::whereDate('created_at', today())->count(),
            'this_week_guests' => Guest::whereBetween('created_at', [
                now()->startOfWeek(),
                now()->endOfWeek()
            ])->count(),
            'this_month_guests' => Guest::whereMonth('created_at', now()->month)->count(),
        ];

        return view('monitor.dashboard', compact('stats'));
    }
}
