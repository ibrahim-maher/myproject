<?php

namespace App\Http\Controllers;

use App\Models\Album;
use App\Models\Journalism;
use App\Models\Attachment;
use App\Models\Visitor;
use App\Models\Guest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\RateLimiter;
use Carbon\Carbon;

class HomeController extends Controller
{
    public function index()
    {
        $featuredAlbums = Album::where('is_active', true)
            ->with('songs')
            ->latest()
            ->take(6)
            ->get();

        return view('frontend.home', compact('featuredAlbums'));
    }

    public function artWorks()
    {
        $albums = Album::where('is_active', true)
            ->with('songs')
            ->paginate(12);

        return view('frontend.art-works', compact('albums'));
    }

    public function journalism($type = 'arabic')
    {
        if ($type === 'local') {
            $journalism = Journalism::local()->latest()->paginate(10);
            $title = 'الصحافة المحلية';
        } else {
            $journalism = Journalism::arabic()->latest()->paginate(10);
            $title = 'الصحافة العربية';
        }

        return view('frontend.journalism', compact('journalism', 'title', 'type'));
    }

    public function attachments($type = 'images')
    {
        if ($type === 'videos') {
            $attachments = Attachment::videos()->latest()->paginate(12);
            $title = 'مقاطع الفيديو';
        } else {
            $attachments = Attachment::images()->latest()->paginate(12);
            $title = 'الصور';
        }

        return view('frontend.attachments', compact('attachments', 'title', 'type'));
    }

    /**
     * Display the guest book form and messages
     */
    public function visitorsForm(Request $request)
    {
        // Get only published guests for display, ordered by most recent
        $query = Guest::where('published', 1)->orderBy('id', 'desc');

        // Optional filtering by country
        if ($request->filled('country')) {
            $query->where('country', $request->country);
        }

        // Optional search functionality
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                    ->orWhere('comment', 'LIKE', "%{$search}%")
                    ->orWhere('country', 'LIKE', "%{$search}%");
            });
        }

        $guests = $query->paginate(10);

        // Countries list
        $countries = [
            'مصر',
            'السعودية',
            'الإمارات العربية المتحدة',
            'الكويت',
            'قطر',
            'البحرين',
            'عمان',
            'الأردن',
            'فلسطين',
            'لبنان',
            'سوريا',
            'العراق',
            'اليمن',
            'ليبيا',
            'تونس',
            'الجزائر',
            'المغرب',
            'موريتانيا',
            'السودان',
            'جيبوتي',
            'الصومال',
            'جزر القمر',
            'الولايات المتحدة',
            'كندا',
            'المملكة المتحدة',
            'فرنسا',
            'ألمانيا',
            'إيطاليا',
            'إسبانيا',
            'هولندا',
            'بلجيكا',
            'السويد',
            'النرويج',
            'الدنمارك',
            'فنلندا',
            'أستراليا',
            'نيوزيلندا',
            'اليابان',
            'الصين',
            'الهند',
            'باكستان',
            'بنغلاديش',
            'إندونيسيا',
            'ماليزيا',
            'تايلاند',
            'سنغافورة',
            'الفلبين',
            'تركيا',
            'إيران'
        ];

        // Get statistics for display (only published messages)
        $stats = $this->getGuestStats();

        // Get unique countries from existing published messages
        $messageCountries = Guest::where('published', 1)
            ->distinct('country')
            ->whereNotNull('country')
            ->pluck('country')
            ->filter()
            ->sort()
            ->values();

        return view('frontend.visitors-form', compact(
            'guests',
            'countries',
            'stats',
            'messageCountries'
        ));
    }

    /**
     * Store a new guest message (enhanced version)
     */
    public function storeVisitor(Request $request)
    {
        // Rate limiting - 3 messages per hour per IP
        $key = 'visitor_submission:' . $request->ip();

        if (RateLimiter::tooManyAttempts($key, 3)) {
            $seconds = RateLimiter::availableIn($key);
            return back()->withErrors([
                'rate_limit' => "لقد تجاوزت الحد المسموح. حاول مرة أخرى بعد " . ceil($seconds / 60) . " دقيقة."
            ])->withInput();
        }

        // Enhanced validation with Arabic messages
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|min:2|max:100',
            'email' => 'required|email|max:255',
            'country' => 'required|string|max:100',
            'message' => 'required|string|min:10|max:1000',
        ], [
            'name.required' => 'الاسم مطلوب',
            'name.min' => 'الاسم يجب أن يكون حرفين على الأقل',
            'name.max' => 'الاسم لا يجب أن يزيد عن 100 حرف',
            'email.required' => 'البريد الإلكتروني مطلوب',
            'email.email' => 'البريد الإلكتروني غير صحيح',
            'email.max' => 'البريد الإلكتروني طويل جداً',
            'country.required' => 'الدولة مطلوبة',
            'country.max' => 'اسم الدولة طويل جداً',
            'message.required' => 'الرسالة مطلوبة',
            'message.min' => 'الرسالة يجب أن تكون 10 أحرف على الأقل',
            'message.max' => 'الرسالة لا يجب أن تزيد عن 1000 حرف',
        ]);

        if ($validator->fails()) {
            return back()
                ->withErrors($validator)
                ->withInput()
                ->with('form_error', 'يرجى تصحيح الأخطاء أدناه');
        }

        // Additional spam protection
        if ($this->isSpam($request->all())) {
            return back()
                ->withErrors(['spam' => 'تم رفض الرسالة لأسباب أمنية'])
                ->withInput();
        }

        try {
            // Create the guest message using Guest model
            $guest = Guest::create([
                'name' => $this->cleanName($request->name),
                'email' => strtolower(trim($request->email)),
                'country' => $request->country,
                'comment' => $this->cleanMessage($request->message),
                'datetime' => now()->format('Y-m-d H:i:s'),
                'view' => 0, // Unread by default
                'published' => 0, // Unpublished by default, requires admin approval
            ]);

            // Record the rate limit attempt
            RateLimiter::hit($key, 3600); // 1 hour

            return redirect()
                ->route('visitors.form')
                ->with('success', 'شكراً لك! تم استلام رسالتك وهي الآن قيد المراجعة من قبل الإدارة')
                ->with('guest_id', $guest->id);
        } catch (\Exception $e) {
            \Log::error('Error creating guest message: ' . $e->getMessage());

            return back()
                ->withErrors(['error' => 'حدث خطأ أثناء إرسال الرسالة. حاول مرة أخرى'])
                ->withInput();
        }
    }

    /**
     * Show individual guest message
     */
    public function showGuest($id)
    {
        $guest = Guest::findOrFail($id);

        // Get related messages from same country (limit 5)
        $relatedMessages = Guest::where('country', $guest->country)
            ->where('id', '!=', $guest->id)
            ->orderBy('id', 'desc')
            ->limit(5)
            ->get();

        // Get navigation (previous/next guests)
        $previousGuest = Guest::where('id', '<', $guest->id)
            ->orderBy('id', 'desc')
            ->first();

        $nextGuest = Guest::where('id', '>', $guest->id)
            ->orderBy('id', 'asc')
            ->first();

        return view('frontend.guest-show', compact(
            'guest',
            'relatedMessages',
            'previousGuest',
            'nextGuest'
        ));
    }

    /**
     * AJAX search for guests
     */
    public function searchGuests(Request $request)
    {
        if (!$request->ajax()) {
            abort(404);
        }

        $query = $request->get('q', '');

        if (strlen($query) < 2) {
            return response()->json(['guests' => []]);
        }

        $guests = Guest::where(function ($q) use ($query) {
            $q->where('name', 'LIKE', "%{$query}%")
                ->orWhere('comment', 'LIKE', "%{$query}%")
                ->orWhere('country', 'LIKE', "%{$query}%");
        })
            ->orderBy('id', 'desc')
            ->limit(10)
            ->get()
            ->map(function ($guest) {
                return [
                    'id' => $guest->id,
                    'name' => $guest->name,
                    'country' => $guest->country,
                    'message' => substr($guest->comment, 0, 100) . (strlen($guest->comment) > 100 ? '...' : ''),
                    'date' => $guest->datetime ? Carbon::parse($guest->datetime)->diffForHumans() : 'غير محدد',
                    'url' => route('guests.show', $guest->id)
                ];
            });

        return response()->json(['guests' => $guests]);
    }

    /**
     * Get guest statistics
     */
    private function getGuestStats()
    {
        $totalGuests = Guest::count();
        $unreadGuests = Guest::where('view', 0)->count();
        $readGuests = Guest::where('view', 1)->count();
        $countriesCount = Guest::distinct('country')->whereNotNull('country')->count();

        // Recent messages (last 7 days)
        $recentCount = Guest::where('datetime', '>=', Carbon::now()->subDays(7)->format('Y-m-d H:i:s'))
            ->count();

        // Top countries
        $topCountries = Guest::selectRaw('country, COUNT(*) as count')
            ->whereNotNull('country')
            ->groupBy('country')
            ->orderBy('count', 'desc')
            ->limit(5)
            ->pluck('count', 'country')
            ->toArray();

        return [
            'total_messages' => $totalGuests,
            'unread_messages' => $unreadGuests,
            'read_messages' => $readGuests,
            'total_countries' => $countriesCount,
            'recent_count' => $recentCount,
            'top_countries' => $topCountries
        ];
    }

    /**
     * Clean and sanitize name input
     */
    private function cleanName($name)
    {
        return trim(preg_replace('/\s+/', ' ', strip_tags($name)));
    }

    /**
     * Clean and sanitize message input
     */
    private function cleanMessage($message)
    {
        // Remove HTML tags and clean up
        $cleaned = strip_tags(trim($message));

        // Remove excessive whitespace
        $cleaned = preg_replace('/\s+/', ' ', $cleaned);

        // Remove potential harmful patterns (URLs)
        $cleaned = preg_replace('/https?:\/\/[^\s]+/i', '[رابط محذوف]', $cleaned);

        return $cleaned;
    }

    /**
     * Basic spam detection
     */
    private function isSpam($data)
    {
        // Common spam words (you can expand this list)
        $spamWords = [
            'viagra',
            'casino',
            'lottery',
            'winner',
            'congratulations',
            'click here',
            'make money',
            'work from home',
            'free money',
            'buy now',
            'limited time',
            'act now',
            'call now'
        ];

        $text = strtolower($data['name'] . ' ' . $data['message']);

        // Check for spam words
        foreach ($spamWords as $word) {
            if (strpos($text, $word) !== false) {
                return true;
            }
        }

        // Check for excessive links
        if (substr_count($data['message'], 'http') > 2) {
            return true;
        }

        // Check for repeated characters (more than 10 in a row)
        if (preg_match('/(.)\1{10,}/', $data['message'])) {
            return true;
        }

        // Check for excessive capitalization
        $uppercaseCount = preg_match_all('/[A-Z]/', $data['message']);
        $totalLetters = preg_match_all('/[A-Za-z]/', $data['message']);
        if ($totalLetters > 0 && ($uppercaseCount / $totalLetters) > 0.5) {
            return true;
        }

        return false;
    }

    /**
     * Get guest statistics for admin dashboard
     */
    public function getGuestStatsForAdmin()
    {
        return [
            'total' => Guest::count(),
            'unread' => Guest::where('view', 0)->count(),
            'read' => Guest::where('view', 1)->count(),
            'today' => Guest::whereDate('datetime', today())->count(),
            'this_week' => Guest::where('datetime', '>=', Carbon::now()->startOfWeek()->format('Y-m-d H:i:s'))
                ->where('datetime', '<=', Carbon::now()->endOfWeek()->format('Y-m-d H:i:s'))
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

    public function album(Album $album)
    {
        $album->load('songs');
        return view('frontend.album-details', compact('album'));
    }
}
