<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Journalism;
use Illuminate\Http\Request;

class JournalismController extends Controller
{
    /**
     * Display journalism articles based on type
     */
    public function index($type = 'arabic')
    {
        // Validate type parameter
        if (!in_array($type, ['arabic', 'local'])) {
            abort(404);
        }

        $query = Journalism::where('published_at', '<=', now())
            ->latest('published_at');

        // Filter by type
        if ($type === 'local') {
            $query->where('is_local', true);
            $title = 'local Test';
        } else {
            $query->where('is_local', false);
            $title = 'global Tets';
        }

        $journalism = $query->paginate(10);

        return view('frontend.journalism', compact('journalism', 'type', 'title'));
    }

    /**
     * Show a specific journalism article
     */
    public function show(Journalism $journalism)
    {
        // Check if article is published
        if ($journalism->published_at && $journalism->published_at > now()) {
            abort(404);
        }

        return view('frontend.journalism-detail', compact('journalism'));
    }

    /**
     * Display all journalism articles (both types)
     */
    public function all()
    {
        $journalism = Journalism::where('published_at', '<=', now())
            ->latest('published_at')
            ->paginate(15);

        $title = 'جميع المقالات الصحفية';
        $type = 'all';

        return view('frontend.journalism', compact('journalism', 'type', 'title'));
    }

    /**
     * Search journalism articles
     */
    public function search(Request $request)
    {
        $request->validate([
            'q' => 'required|string|min:2|max:100'
        ]);

        $searchTerm = $request->input('q');

        $journalism = Journalism::where('published_at', '<=', now())
            ->where(function ($query) use ($searchTerm) {
                $query->where('newspaper', 'like', '%' . $searchTerm . '%')
                    ->orWhere('description', 'like', '%' . $searchTerm . '%');
            })
            ->latest('published_at')
            ->paginate(10);

        $title = 'نتائج البحث: ' . $searchTerm;
        $type = 'search';

        return view('frontend.journalism', compact('journalism', 'type', 'title', 'searchTerm'));
    }

    /**
     * Get journalism articles by year
     */
    public function byYear($year)
    {
        // Validate year
        if (!is_numeric($year) || $year < 1900 || $year > date('Y')) {
            abort(404);
        }

        $journalism = Journalism::whereYear('published_at', $year)
            ->where('published_at', '<=', now())
            ->latest('published_at')
            ->paginate(15);

        $title = 'مقالات عام ' . $year;
        $type = 'year';

        return view('frontend.journalism', compact('journalism', 'type', 'title', 'year'));
    }

    /**
     * Download journalism file
     */
    public function download(Journalism $journalism)
    {
        // Check if article is published
        if ($journalism->published_at && $journalism->published_at > now()) {
            abort(404);
        }

        // Check if file exists
        if (!$journalism->file_path || !file_exists(storage_path('app/public/' . $journalism->file_path))) {
            abort(404);
        }

        $filePath = storage_path('app/public/' . $journalism->file_path);
        $fileName = $journalism->newspaper . '.' . $journalism->file_type;

        return response()->download($filePath, $fileName);
    }
}
