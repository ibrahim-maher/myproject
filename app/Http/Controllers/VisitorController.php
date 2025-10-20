<?php

namespace App\Http\Controllers;

use App\Models\Visitor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\RateLimiter;

class VisitorController extends Controller
{
    /**
     * Display the visitor guestbook with messages and form
     */
    public function index(Request $request)
    {
        // Get approved/public messages for display
        $query = Visitor::where('is_approved', true)
            ->orderBy('created_at', 'desc');

        // Optional filtering
        if ($request->filled('country')) {
            $query->where('country', $request->country);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                    ->orWhere('message', 'LIKE', "%{$search}%");
            });
        }

        $visitors = $query->paginate(12);

        // Get countries for filter dropdown
        $countries = $this->getCountriesList();

        // Get statistics for display
        $stats = $this->getPublicStats();

        // Get unique countries from existing messages
        $messageCountries = Visitor::where('is_approved', true)
            ->distinct()
            ->pluck('country')
            ->filter()
            ->sort()
            ->values();

        return view('frontend.visitors.index', compact(
            'visitors',
            'countries',
            'stats',
            'messageCountries'
        ));
    }

    /**
     * Store a new visitor message
     */
    public function store(Request $request)
    {
        // Rate limiting - 3 messages per hour per IP
        $key = 'visitor_submission:' . $request->ip();

        if (RateLimiter::tooManyAttempts($key, 3)) {
            $seconds = RateLimiter::availableIn($key);
            return back()->withErrors([
                'rate_limit' => "لقد تجاوزت الحد المسموح. حاول مرة أخرى بعد " . ceil($seconds / 60) . " دقيقة."
            ])->withInput();
        }

        // Validate the request
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|min:2|max:100|regex:/^[\p{Arabic}\p{L}\s\-\.]+$/u',
            'email' => 'required|email|max:255',
            'country' => 'required|string|max:100',
            'message' => 'required|string|min:10|max:1000',
        ], [
            'name.required' => 'الاسم مطلوب',
            'name.min' => 'الاسم يجب أن يكون حرفين على الأقل',
            'name.max' => 'الاسم لا يجب أن يزيد عن 100 حرف',
            'name.regex' => 'الاسم يجب أن يحتوي على حروف فقط',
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
            // Create the visitor message
            $visitor = Visitor::create([
                'name' => $this->cleanName($request->name),
                'email' => strtolower(trim($request->email)),
                'country' => $request->country,
                'message' => $this->cleanMessage($request->message),
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'is_read' => false,
                'is_approved' => $this->shouldAutoApprove($request), // Auto-approve or require moderation
            ]);

            // Record the rate limit attempt
            RateLimiter::hit($key, 3600); // 1 hour

            // Send notification to admin if configured
            // event(new NewVisitorMessage($visitor));

            $message = $visitor->is_approved
                ? 'شكراً لك! تم إرسال رسالتك بنجاح وستظهر في السجل قريباً'
                : 'شكراً لك! تم استلام رسالتك وهي قيد المراجعة';

            return redirect()
                ->route('visitors.index')
                ->with('success', $message)
                ->with('visitor_id', $visitor->id);
        } catch (\Exception $e) {
            return back()
                ->withErrors(['error' => 'حدث خطأ أثناء إرسال الرسالة. حاول مرة أخرى'])
                ->withInput();
        }
    }

    /**
     * Show a specific visitor message (public view)
     */
    public function show($id)
    {
        $visitor = Visitor::where('id', $id)
            ->where('is_approved', true)
            ->firstOrFail();

        // Get related messages from same country
        $relatedMessages = Visitor::where('is_approved', true)
            ->where('country', $visitor->country)
            ->where('id', '!=', $visitor->id)
            ->latest()
            ->limit(5)
            ->get();

        return view('frontend.visitors.show', compact('visitor', 'relatedMessages'));
    }

    /**
     * Get list of countries
     */
    private function getCountriesList()
    {
        return [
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
    }

    /**
     * Get public statistics
     */
    private function getPublicStats()
    {
        return [
            'total_messages' => Visitor::where('is_approved', true)->count(),
            'total_countries' => Visitor::where('is_approved', true)->distinct('country')->count(),
            'recent_count' => Visitor::where('is_approved', true)
                ->where('created_at', '>=', now()->subDays(7))
                ->count(),
            'top_countries' => Visitor::where('is_approved', true)
                ->selectRaw('country, COUNT(*) as count')
                ->groupBy('country')
                ->orderBy('count', 'desc')
                ->limit(5)
                ->pluck('count', 'country')
                ->toArray()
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

        // Remove potential harmful patterns
        $cleaned = preg_replace('/https?:\/\/[^\s]+/i', '[رابط محذوف]', $cleaned);

        return $cleaned;
    }

    /**
     * Basic spam detection
     */
    private function isSpam($data)
    {
        $spamWords = [
            'viagra',
            'casino',
            'lottery',
            'winner',
            'congratulations',
            'click here',
            'make money',
            'work from home',
            'free money'
        ];

        $text = strtolower($data['name'] . ' ' . $data['message']);

        foreach ($spamWords as $word) {
            if (strpos($text, $word) !== false) {
                return true;
            }
        }

        // Check for excessive links
        if (substr_count($data['message'], 'http') > 2) {
            return true;
        }

        // Check for repeated characters
        if (preg_match('/(.)\1{10,}/', $data['message'])) {
            return true;
        }

        return false;
    }

    /**
     * Determine if message should be auto-approved
     */
    private function shouldAutoApprove($request)
    {
        // Auto-approve if:
        // - Message length is reasonable
        // - No suspicious patterns
        // - User hasn't been flagged before

        if (strlen($request->message) < 20 || strlen($request->message) > 800) {
            return false;
        }

        // Check if this email has had messages approved before
        $previousApproved = Visitor::where('email', $request->email)
            ->where('is_approved', true)
            ->exists();

        return $previousApproved;
    }

    /**
     * Search messages (AJAX endpoint)
     */
    public function search(Request $request)
    {
        if (!$request->ajax()) {
            abort(404);
        }

        $query = $request->get('q', '');

        if (strlen($query) < 2) {
            return response()->json(['messages' => []]);
        }

        $messages = Visitor::where('is_approved', true)
            ->where(function ($q) use ($query) {
                $q->where('name', 'LIKE', "%{$query}%")
                    ->orWhere('message', 'LIKE', "%{$query}%");
            })
            ->latest()
            ->limit(10)
            ->get()
            ->map(function ($visitor) {
                return [
                    'id' => $visitor->id,
                    'name' => $visitor->name,
                    'country' => $visitor->country,
                    'message' => Str::limit($visitor->message, 100),
                    'date' => $visitor->created_at->diffForHumans(),
                    'url' => route('visitors.show', $visitor->id)
                ];
            });

        return response()->json(['messages' => $messages]);
    }
}
