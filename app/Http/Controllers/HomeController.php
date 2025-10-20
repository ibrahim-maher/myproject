<?php

namespace App\Http\Controllers;

use App\Models\Album;
use App\Models\Journalism;
use App\Models\Attachment;
use App\Models\Song;

use App\Models\Visitor;
use App\Models\Guest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class HomeController extends Controller
{
    /**
     * Display the home page with featured albums
     */
    public function index()
    {
        $featuredAlbums = Album::where('is_active', true)
            ->with('songs')
            ->latest()
            ->take(6)
            ->get();

        return view('frontend.home', compact('featuredAlbums'));
    }

    public function main()
    {
        $featuredAlbums = Album::where('is_active', true)
            ->with('songs')
            ->latest()
            ->take(6)
            ->get();

        return view('frontend.main', compact('featuredAlbums'));
    }

    /**
     * Display all art works (albums) with optional category filtering
     */
    public function artWorks(Request $request)
    {
        $category = $request->get('category');
        $search = $request->get('q');

        $query = Album::where('is_active', true)->with('songs');

        // Apply search filter if provided
        if ($search && strlen($search) >= 2) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'LIKE', "%{$search}%")
                    ->orWhere('description', 'LIKE', "%{$search}%");
            });
        }

        // Filter by category if provided
        if ($category && in_array($category, ['national', 'emotional', 'patriotic', 'heritage', 'kids'])) {
            $categoryMap = [
                'national' => 1,
                'emotional' => 2,
                'patriotic' => 3,
                'heritage' => 4,
                'kids' => 5,
            ];

            $query->where('type', $categoryMap[$category]);
        }

        $albums = $query->latest()->paginate(12)->appends($request->only(['category', 'q']));

        // Get category counts for the view
        $categoryCounts = $this->getCategoryCounts();

        return view('frontend.art-works', compact('albums', 'category', 'categoryCounts', 'search'));
    }

    /**
     * Display national albums
     */
    public function artWorksNational()
    {
        $albums = Album::where('is_active', true)
            ->where('type', 1)
            ->with('songs')
            ->latest()
            ->paginate(12);

        $category = 'national';
        $categoryCounts = $this->getCategoryCounts();

        return view('frontend.art-works', compact('albums', 'category', 'categoryCounts'));
    }

    /**
     * Display emotional albums
     */
    public function artWorksEmotional()
    {
        $albums = Album::where('is_active', true)
            ->where('type', 2)
            ->with('songs')
            ->latest()
            ->paginate(12);

        $category = 'emotional';
        $categoryCounts = $this->getCategoryCounts();

        return view('frontend.art-works', compact('albums', 'category', 'categoryCounts'));
    }

    /**
     * Display patriotic albums
     */
    public function artWorksPatriotic()
    {
        $albums = Album::where('is_active', true)
            ->where('type', 3)
            ->with('songs')
            ->latest()
            ->paginate(12);

        $category = 'patriotic';
        $categoryCounts = $this->getCategoryCounts();

        return view('frontend.art-works', compact('albums', 'category', 'categoryCounts'));
    }

    /**
     * Display heritage albums
     */
    public function artWorksHeritage()
    {
        $albums = Album::where('is_active', true)
            ->where('type', 4)
            ->with('songs')
            ->latest()
            ->paginate(12);

        $category = 'heritage';
        $categoryCounts = $this->getCategoryCounts();

        return view('frontend.art-works', compact('albums', 'category', 'categoryCounts'));
    }

    /**
     * Display kids albums
     */
    public function artWorksKids()
    {
        $albums = Album::where('is_active', true)
            ->where('type', 5)
            ->with('songs')
            ->latest()
            ->paginate(12);

        $category = 'kids';
        $categoryCounts = $this->getCategoryCounts();

        return view('frontend.art-works', compact('albums', 'category', 'categoryCounts'));
    }

    /**
     * Display art works by category (generic method)
     */
    public function artWorksByCategory($category)
    {
        // Validate category
        $validCategories = ['national', 'emotional', 'patriotic', 'heritage', 'kids'];

        if (!in_array($category, $validCategories)) {
            abort(404);
        }

        // Map category names to IDs
        $categoryMap = [
            'national' => 1,
            'emotional' => 2,
            'patriotic' => 3,
            'heritage' => 4,
            'kids' => 5,
        ];

        $albums = Album::where('is_active', true)
            ->where('type', $categoryMap[$category])
            ->with('songs')
            ->latest()
            ->paginate(12);

        $categoryCounts = $this->getCategoryCounts();

        return view('frontend.art-works', compact('albums', 'category', 'categoryCounts'));
    }

    /**
     * Search art works with category filtering
     */
    public function searchArtWorks(Request $request)
    {
        $query = $request->get('q');
        $category = $request->get('category');

        if (empty($query) || strlen($query) < 2) {
            return redirect()->route('art-works')->with('error', 'يرجى إدخال كلمة بحث تحتوي على حرفين على الأقل');
        }

        $albumQuery = Album::where('is_active', true)
            ->where(function ($q) use ($query) {
                $q->where('title', 'LIKE', "%{$query}%")
                    ->orWhere('description', 'LIKE', "%{$query}%");
            })
            ->with('songs');

        // Apply category filter if provided
        if ($category && $category !== 'all') {
            $categoryMap = [
                'national' => 1,
                'emotional' => 2,
                'patriotic' => 3,
                'heritage' => 4,
                'kids' => 5,
            ];

            if (isset($categoryMap[$category])) {
                $albumQuery->where('category_id', $categoryMap[$category]);
            }
        }

        $albums = $albumQuery->latest()->paginate(12)->appends($request->only(['q', 'category']));
        $categoryCounts = $this->getCategoryCounts();

        return view('frontend.art-works', compact('albums', 'category', 'categoryCounts', 'query'));
    }

    /**
     * Display journalism articles (Arabic or Local)
     */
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

    public function biographical()
    {
        // You can add any biographical data here if needed from database
        // For now, we'll just return the view with static content

        return view('frontend.biographical');
    }

    /**
     * Display attachments (images or videos) with YouTube support
     */
    public function attachments($type = 'images')
    {
        // Validate the type parameter
        if (!in_array($type, ['images', 'videos'])) {
            abort(404);
        }

        if ($type === 'videos') {
            $attachments = Attachment::where('type', 'video')
                ->latest()
                ->paginate(12);
            $title = 'مقاطع الفيديو';
        } else {
            $attachments = Attachment::where('type', 'image')
                ->latest()
                ->paginate(12);
            $title = 'الصور';
        }

        return view('frontend.attachments', compact('attachments', 'title', 'type'));
    }

    /**
     * Display images specifically
     */
    public function images()
    {
        return $this->attachments('images');
    }

    /**
     * Display videos specifically (includes YouTube and uploaded videos)
     */
    public function videos()
    {
        return $this->attachments('videos');
    }

    /**
     * Display the guest book form and published messages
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

        // Countries list (Arabic and international)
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
        $stats = $this->getGuestStatsForPublic();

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
     * Store a new guest message with enhanced validation and spam protection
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
            Log::error('Error creating guest message: ' . $e->getMessage());

            return back()
                ->withErrors(['error' => 'حدث خطأ أثناء إرسال الرسالة. حاول مرة أخرى'])
                ->withInput();
        }
    }

    /**
     * Show individual guest message (only published)
     */
    public function showGuest($id)
    {
        $guest = Guest::where('published', 1)->findOrFail($id);

        // Get related messages from same country (limit 5, published only)
        $relatedMessages = Guest::where('published', 1)
            ->where('country', $guest->country)
            ->where('id', '!=', $guest->id)
            ->orderBy('id', 'desc')
            ->limit(5)
            ->get();

        // Get navigation (previous/next published guests)
        $previousGuest = Guest::where('published', 1)
            ->where('id', '<', $guest->id)
            ->orderBy('id', 'desc')
            ->first();

        $nextGuest = Guest::where('published', 1)
            ->where('id', '>', $guest->id)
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
     * AJAX search for published guests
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

        $guests = Guest::where('published', 1)
            ->where(function ($q) use ($query) {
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
     * Show specific attachment details
     */
    public function showAttachment(Attachment $attachment)
    {
        return view('frontend.attachment-detail', compact('attachment'));
    }

    /**
     * Search attachments
     */
    public function searchAttachments(Request $request)
    {
        $query = $request->get('q');
        $type = $request->get('type', 'images');

        if (!in_array($type, ['images', 'videos'])) {
            $type = 'images';
        }

        $attachmentType = $type === 'videos' ? 'video' : 'image';

        $attachments = Attachment::where('type', $attachmentType)
            ->when($query, function ($queryBuilder) use ($query) {
                $queryBuilder->where(function ($q) use ($query) {
                    $q->where('title', 'like', "%{$query}%")
                        ->orWhere('description', 'like', "%{$query}%");
                });
            })
            ->latest()
            ->paginate(12)
            ->appends($request->only(['q', 'type']));

        $title = $type === 'videos' ? 'نتائج البحث - مقاطع الفيديو' : 'نتائج البحث - الصور';

        return view('frontend.attachments', compact('attachments', 'title', 'type', 'query'));
    }



    /**
     * Get count of albums for each category
     */
    private function getCategoryCounts()
    {
        return [
            'all' => Album::where('is_active', true)->count(),
            'national' => Album::where('is_active', true)->where('type', 1)->count(),
            'emotional' => Album::where('is_active', true)->where('type', 2)->count(),
            'patriotic' => Album::where('is_active', true)->where('type', 3)->count(),
            'heritage' => Album::where('is_active', true)->where('type', 4)->count(),
            'kids' => Album::where('is_active', true)->where('type', 5)->count(),
        ];
    }

    /**
     * Get category name in Arabic for display
     */
    private function getCategoryName($category)
    {
        $categoryNames = [
            'all' => 'جميع الأعمال',
            'national' => 'الأعمال الوطنية',
            'emotional' => 'الأعمال العاطفية',
            'patriotic' => 'الأعمال الحماسية',
            'heritage' => 'التراث',
            'kids' => 'أعمال الأطفال',
        ];

        return $categoryNames[$category] ?? 'جميع الأعمال';
    }

    /**
     * Get guest statistics for public display (only published messages)
     */
    private function getGuestStatsForPublic()
    {
        try {
            $totalPublishedGuests = Guest::where('published', 1)->count();
            $countriesCount = Guest::where('published', 1)
                ->distinct('country')
                ->whereNotNull('country')
                ->count();

            // Recent messages (last 7 days, published only)
            $recentCount = Guest::where('published', 1)
                ->where('datetime', '>=', Carbon::now()->subDays(7)->format('Y-m-d H:i:s'))
                ->count();

            // Top countries (published messages only)
            $topCountries = Guest::selectRaw('country, COUNT(*) as count')
                ->where('published', 1)
                ->whereNotNull('country')
                ->groupBy('country')
                ->orderBy('count', 'desc')
                ->limit(5)
                ->pluck('count', 'country')
                ->toArray();

            return [
                'total_messages' => $totalPublishedGuests,
                'total_countries' => $countriesCount,
                'recent_count' => $recentCount,
                'top_countries' => $topCountries
            ];
        } catch (\Exception $e) {
            Log::error('Error getting guest stats for public: ' . $e->getMessage());

            return [
                'total_messages' => 0,
                'total_countries' => 0,
                'recent_count' => 0,
                'top_countries' => []
            ];
        }
    }

    /**
     * Get guest statistics (legacy method for backward compatibility)
     */
    private function getGuestStats()
    {
        return $this->getGuestStatsForPublic();
    }

    /**
     * Get guest statistics for admin dashboard (all messages)
     */
    public function getGuestStatsForAdmin()
    {
        try {
            return [
                'total' => Guest::count(),
                'published' => Guest::where('published', 1)->count(),
                'unpublished' => Guest::where('published', 0)->count(),
                'unread' => Guest::where('view', 0)->count(),
                'read' => Guest::where('view', 1)->count(),
                'pending_approval' => Guest::where('view', 0)->where('published', 0)->count(),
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
                'recent_messages' => Guest::orderBy('id', 'desc')->limit(5)->get(),
                'recent_published' => Guest::where('published', 1)->orderBy('id', 'desc')->limit(5)->get(),
                'recent_unpublished' => Guest::where('published', 0)->orderBy('id', 'desc')->limit(5)->get()
            ];
        } catch (\Exception $e) {
            Log::error('Error getting guest stats for admin: ' . $e->getMessage());

            return [
                'total' => 0,
                'published' => 0,
                'unpublished' => 0,
                'unread' => 0,
                'read' => 0,
                'pending_approval' => 0,
                'today' => 0,
                'this_week' => 0,
                'this_month' => 0,
                'countries_count' => 0,
                'top_countries' => collect(),
                'recent_messages' => collect(),
                'recent_published' => collect(),
                'recent_unpublished' => collect()
            ];
        }
    }

    /**
     * Get dashboard statistics (for main admin dashboard)
     */
    public function getDashboardStats()
    {
        $guestStats = $this->getGuestStatsForAdmin();

        return [
            'guests' => $guestStats,
            'albums' => [
                'total' => Album::count(),
                'active' => Album::where('is_active', true)->count(),
                'inactive' => Album::where('is_active', false)->count(),
                'national' => Album::where('is_active', true)->where('type', 1)->count(),
                'emotional' => Album::where('is_active', true)->where('type', 2)->count(),
                'patriotic' => Album::where('is_active', true)->where('type', 3)->count(),
                'heritage' => Album::where('is_active', true)->where('type', 4)->count(),
                'kids' => Album::where('is_active', true)->where('type', 5)->count(),
            ],
            'journalism' => [
                'total' => Journalism::count(),
                'arabic' => Journalism::arabic()->count(),
                'local' => Journalism::local()->count(),
            ],
            'attachments' => [
                'total' => Attachment::count(),
                'images' => Attachment::where('type', 'image')->count(),
                'videos' => Attachment::where('type', 'video')->count(),
            ]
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
            'call now',
            'earn money online',
            'get rich quick',
            'guaranteed income',
            'miracle cure',
            'weight loss',
            'enlargement',
            'credit repair',
            'debt consolidation'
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

        // Check for suspicious email patterns
        if (preg_match('/[0-9]{5,}@/', $data['email'])) {
            return true;
        }

        // Check for excessive numbers in name
        if (preg_match_all('/[0-9]/', $data['name']) > 3) {
            return true;
        }

        return false;
    }

    /**
     * Enhanced search functionality for all content types including categories
     */
    public function search(Request $request)
    {
        $query = $request->get('q');
        $type = $request->get('type', 'all'); // all, guests, albums, journalism, attachments
        $category = $request->get('category'); // for album filtering

        if (empty($query) || strlen($query) < 2) {
            return redirect()->back()->with('error', 'يرجى إدخال كلمة بحث تحتوي على حرفين على الأقل');
        }

        $results = [];

        // Search in published guest messages
        if ($type === 'all' || $type === 'guests') {
            $results['guests'] = Guest::where('published', 1)
                ->where(function ($q) use ($query) {
                    $q->where('name', 'LIKE', "%{$query}%")
                        ->orWhere('comment', 'LIKE', "%{$query}%")
                        ->orWhere('country', 'LIKE', "%{$query}%");
                })
                ->limit(10)
                ->get();
        }

        // Search in albums with category filtering
        if ($type === 'all' || $type === 'albums') {
            $albumQuery = Album::where('is_active', true)
                ->where(function ($q) use ($query) {
                    $q->where('title', 'LIKE', "%{$query}%")
                        ->orWhere('description', 'LIKE', "%{$query}%");
                });

            // Apply category filter if provided
            if ($category && $category !== 'all') {
                $categoryMap = [
                    'national' => 1,
                    'emotional' => 2,
                    'patriotic' => 3,
                    'heritage' => 4,
                    'kids' => 5,
                ];

                if (isset($categoryMap[$category])) {
                    $albumQuery->where('type', $categoryMap[$category]);
                }
            }

            $results['albums'] = $albumQuery->limit(10)->get();
        }

        // Search in journalism
        if ($type === 'all' || $type === 'journalism') {
            $results['journalism'] = Journalism::where(function ($q) use ($query) {
                $q->where('title', 'LIKE', "%{$query}%")
                    ->orWhere('content', 'LIKE', "%{$query}%");
            })
                ->limit(10)
                ->get();
        }

        // Search in attachments
        if ($type === 'all' || $type === 'attachments') {
            $results['attachments'] = Attachment::where(function ($q) use ($query) {
                $q->where('title', 'LIKE', "%{$query}%")
                    ->orWhere('description', 'LIKE', "%{$query}%");
            })
                ->limit(10)
                ->get();
        }

        return view('frontend.search-results', compact('results', 'query', 'type', 'category'));
    }




    /**
     * Get song details
     */
    public function getSong(Song $song)
    {
        if (!$song->audio_file || !$song->album->is_active) {
            return response()->json(['error' => 'Song not available'], 404);
        }

        return response()->json([
            'id' => $song->id,
            'title' => $song->title,
            'album' => $song->album->name,
            'album_id' => $song->album->id,
            'artist' => $song->album->artist,
            'track_number' => $song->track_number,
            'duration' => $song->formatted_duration,
            'audio_url' => $song->audio_file_url,
            'download_url' => $song->download_file_url,
            'has_lyrics' => !empty($song->lyrics),
            'lyrics' => $song->lyrics,
            'collection_type' => $song->album->collection_type_arabic,
        ]);
    }







    /**
     * Get random songs for shuffle play
     */
    public function getRandomSongs(Request $request)
    {
        $limit = min($request->get('limit', 20), 100); // Max 100 songs
        $category = $request->get('category');

        $songsQuery = Song::whereNotNull('audio_file')
            ->whereHas('album', function ($q) {
                $q->where('is_active', true);
            })
            ->with(['album' => function ($q) {
                $q->select('id', 'name', 'artist', 'type');
            }]);

        // Filter by category if provided
        if ($category && $category !== 'all') {
            $categoryMap = [
                'national' => 1,
                'emotional' => 2,
                'patriotic' => 3,
                'heritage' => 4,
                'kids' => 5,
            ];

            if (isset($categoryMap[$category])) {
                $songsQuery->whereHas('album', function ($q) use ($categoryMap, $category) {
                    $q->where('type', $categoryMap[$category]);
                });
            }
        }

        $songs = $songsQuery->inRandomOrder()
            ->limit($limit)
            ->get()
            ->map(function ($song) {
                return [
                    'id' => $song->id,
                    'title' => $song->title,
                    'album' => $song->album->name,
                    'album_id' => $song->album->id,
                    'track_number' => $song->track_number,
                    'duration' => $song->formatted_duration,
                    'audio_url' => $song->audio_file_url,
                    'download_url' => $song->download_file_url,
                    'has_lyrics' => !empty($song->lyrics),
                    'lyrics' => $song->lyrics,
                ];
            });

        return response()->json([
            'songs' => $songs,
            'total_songs' => $songs->count(),
            'category' => $category ? $this->getCategoryNameArabic($category) : 'جميع الأغاني',
        ]);
    }




    /**
     * Search songs across all albums
     */
    public function searchSongs(Request $request)
    {
        $query = $request->get('q');
        $category = $request->get('category');
        $albumId = $request->get('album');

        if (empty($query) || strlen($query) < 2) {
            return response()->json(['error' => 'Query too short'], 400);
        }

        $songsQuery = Song::whereNotNull('audio_file')
            ->where(function ($q) use ($query) {
                $q->where('title', 'LIKE', "%{$query}%")
                    ->orWhere('lyrics', 'LIKE', "%{$query}%");
            })
            ->whereHas('album', function ($q) {
                $q->where('is_active', true);
            })
            ->with(['album' => function ($q) {
                $q->select('id', 'name', 'artist', 'type');
            }]);

        // Filter by category if provided
        if ($category && $category !== 'all') {
            $categoryMap = [
                'national' => 1,
                'emotional' => 2,
                'patriotic' => 3,
                'heritage' => 4,
                'kids' => 5,
            ];

            if (isset($categoryMap[$category])) {
                $songsQuery->whereHas('album', function ($q) use ($categoryMap, $category) {
                    $q->where('type', $categoryMap[$category]);
                });
            }
        }

        // Filter by album if provided
        if ($albumId) {
            $songsQuery->where('album_id', $albumId);
        }

        $songs = $songsQuery->orderBy('title')
            ->limit(50)
            ->get()
            ->map(function ($song) {
                return [
                    'id' => $song->id,
                    'title' => $song->title,
                    'album' => $song->album->name,
                    'album_id' => $song->album->id,
                    'track_number' => $song->track_number,
                    'duration' => $song->formatted_duration,
                    'audio_url' => $song->audio_file_url,
                    'download_url' => $song->download_file_url,
                    'has_lyrics' => !empty($song->lyrics),
                    'lyrics' => $song->lyrics,
                ];
            });

        return response()->json([
            'query' => $query,
            'songs' => $songs,
            'total_found' => $songs->count(),
        ]);
    }



    /**
     * Get all songs from a specific category
     */
    public function getCategorySongs($category)
    {
        $validCategories = ['national', 'emotional', 'patriotic', 'heritage', 'kids'];

        if (!in_array($category, $validCategories)) {
            return response()->json(['error' => 'Invalid category'], 400);
        }

        $categoryMap = [
            'national' => 1,
            'emotional' => 2,
            'patriotic' => 3,
            'heritage' => 4,
            'kids' => 5,
        ];

        $albums = Album::where('is_active', true)
            ->where('type', $categoryMap[$category])
            ->with(['songs' => function ($query) {
                $query->whereNotNull('audio_file')->orderBy('track_number');
            }])
            ->get();

        $allSongs = collect();

        foreach ($albums as $album) {
            foreach ($album->songs as $song) {
                $allSongs->push([
                    'id' => $song->id,
                    'title' => $song->title,
                    'album' => $album->name,
                    'album_id' => $album->id,
                    'track_number' => $song->track_number,
                    'duration' => $song->formatted_duration,
                    'audio_url' => $song->audio_file_url,
                    'download_url' => $song->download_file_url,
                    'has_lyrics' => !empty($song->lyrics),
                    'lyrics' => $song->lyrics,
                ]);
            }
        }

        return response()->json([
            'category' => $this->getCategoryNameArabic($category),
            'songs' => $allSongs,
            'total_songs' => $allSongs->count(),
            'total_albums' => $albums->count(),
        ]);
    }


    /**
     * Display album details with songs - Enhanced for better song handling
     */
    public function album(Album $album)
    {
        // Check if album is active
        if (!$album->is_active) {
            abort(404);
        }

        // Load songs with proper ordering and only those with audio files
        $album->load(['songs' => function ($query) {
            $query->whereNotNull('audio_file')->orderBy('track_number');
        }]);

        // Calculate total duration if available
        $totalDuration = $album->songs->sum('duration');
        $formattedTotalDuration = $totalDuration ? $this->formatDuration($totalDuration) : null;

        // Get album statistics
        $albumStats = [
            'total_songs' => $album->songs->count(),
            'playable_songs' => $album->songs->whereNotNull('audio_file')->count(),
            'downloadable_songs' => $album->songs->whereNotNull('download_file')->count(),
            'total_duration' => $formattedTotalDuration,
        ];

        // Get related albums (same category, excluding current)
        $relatedAlbums = Album::where('is_active', true)
            ->where('type', $album->type)
            ->where('id', '!=', $album->id)
            ->with(['songs' => function ($query) {
                $query->whereNotNull('audio_file')->orderBy('track_number');
            }])
            ->limit(4)
            ->get();

        return view('frontend.album-details', compact('album', 'albumStats', 'relatedAlbums'));
    }



    public function getAlbumSongs(Album $album)
    {
        if (!$album->is_active) {
            return response()->json(['error' => 'Album not found'], 404);
        }

        $songs = $album->songs()
            ->whereNotNull('audio_file')
            ->orderBy('track_number')
            ->get()
            ->map(function ($song) {
                return [
                    'id' => $song->id,
                    'title' => $song->title,
                    'track_number' => $song->track_number,
                    'duration' => $song->formatted_duration,
                    'audio_url' => $song->audio_file_url,
                    'download_url' => $song->download_file_url,
                    'has_lyrics' => !empty($song->lyrics),
                    'lyrics' => $song->lyrics,
                ];
            });

        return response()->json([
            'album' => [
                'id' => $album->id,
                'name' => $album->name,
                'artist' => $album->artist,
                'type' => $album->collection_type_arabic,
                'release_year' => $album->release_year,
            ],
            'songs' => $songs,
            'total_songs' => $songs->count(),
        ]);
    }
}
