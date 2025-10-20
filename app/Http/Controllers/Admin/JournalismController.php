<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Journalism;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class JournalismController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
    }

    public function index(Request $request)
    {
        $query = Journalism::latest();

        // Filter by type if specified
        if ($request->has('type')) {
            if ($request->type === 'local') {
                $query->where('is_local', true);
            } elseif ($request->type === 'arabic') {
                $query->where('is_local', false);
            }
        }

        $journalism = $query->paginate(15);
        return view('admin.journalism.index', compact('journalism'));
    }

    public function create()
    {
        return view('admin.journalism.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'newspaper' => 'required|string|max:255',
            'description' => 'required|string',
            'file' => 'required|file|mimes:jpeg,png,jpg,gif,pdf|max:5120',
            'published_at' => 'nullable|date',
            'is_local' => 'required|boolean'
        ]);

        $data = $request->only(['newspaper', 'description', 'published_at']);

        // Handle boolean field properly for select dropdown
        $data['is_local'] = $request->input('is_local') == '1' ? true : false;

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $filename = time() . '_journalism.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('journalism', $filename, 'public');
            $data['file_path'] = $path;
            $data['file_type'] = $file->getClientOriginalExtension();
        }

        Journalism::create($data);

        return redirect()->route('admin.journalism.index')
            ->with('success', 'تم إضافة المقال الصحفي بنجاح');
    }

    public function edit(Journalism $journalism)
    {
        return view('admin.journalism.edit', compact('journalism'));
    }

    public function update(Request $request, Journalism $journalism)
    {
        $request->validate([
            'newspaper' => 'required|string|max:255',
            'description' => 'required|string',
            'file' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:5120',
            'published_at' => 'nullable|date',
            'is_local' => 'required|boolean'
        ]);

        $data = $request->only(['newspaper', 'description', 'published_at']);

        // Handle boolean field properly for select dropdown
        $data['is_local'] = $request->input('is_local') == '1' ? true : false;

        if ($request->hasFile('file')) {
            // Delete old file if exists
            if ($journalism->file_path) {
                Storage::disk('public')->delete($journalism->file_path);
            }

            $file = $request->file('file');
            $filename = time() . '_journalism.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('journalism', $filename, 'public');
            $data['file_path'] = $path;
            $data['file_type'] = $file->getClientOriginalExtension();
        }

        $journalism->update($data);

        return redirect()->route('admin.journalism.index')
            ->with('success', 'تم تحديث المقال الصحفي بنجاح');
    }

    public function destroy(Journalism $journalism)
    {
        if ($journalism->file_path) {
            Storage::disk('public')->delete($journalism->file_path);
        }

        $journalism->delete();

        return redirect()->route('admin.journalism.index')
            ->with('success', 'تم حذف المقال الصحفي بنجاح');
    }
}
