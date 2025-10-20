<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Album;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AlbumController extends Controller
{
    // Type mapping for album types - stored as integers in database
    private $typeMap = [
        1 => 'national',
        2 => 'emotional',
        3 => 'patriotic',
        4 => 'heritage',
        5 => 'kids',
    ];

    public function __construct()
    {
        $this->middleware('auth:admin');
    }

    public function index()
    {
        $albums = Album::with('songs')->latest()->paginate(15);
        $typeMap = $this->typeMap;
        return view('admin.albums.index', compact('albums', 'typeMap'));
    }

    public function create()
    {
        $typeOptions = $this->typeMap;
        return view('admin.albums.create', compact('typeOptions'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'type' => 'required|integer|in:1,2,3,4,5',
            'artist' => 'nullable|string|max:255',
            'release_year' => 'nullable|integer|min:1950|max:' . date('Y'),
        ]);

        // Convert string type to integer if needed (though validation ensures it's already integer)
        $type = is_string($request->type) ? (int)$request->type : $request->type;

        $data = [
            'name' => $request->name,
            'description' => $request->description,
            'type' => $type, // Ensure type is stored as integer
            'artist' => $request->artist ?? 'عبد العزيز ناصر',
            'release_year' => $request->release_year,
            'is_active' => $request->has('is_active') ? 1 : 0,
            'is_featured' => $request->has('is_featured') ? 1 : 0,
        ];

        // Handle image upload only if image column exists in database
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $filename = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
            $path = $image->storeAs('albums', $filename, 'public');

            // Only add image to data if the column exists
            // Check your albums migration to confirm if image column exists
            $data['image'] = $path;
        }

        try {
            Album::create($data);
            return redirect()->route('admin.albums.index')
                ->with('success', 'تم إنشاء الألبوم بنجاح');
        } catch (\Exception $e) {
            // If image column doesn't exist, try without it
            if (str_contains($e->getMessage(), 'image')) {
                unset($data['image']);
                Album::create($data);
                return redirect()->route('admin.albums.index')
                    ->with('success', 'تم إنشاء الألبوم بنجاح (بدون صورة - عمود الصورة غير موجود في قاعدة البيانات)');
            }
            throw $e;
        }
    }

    public function show(Album $album)
    {
        $album->load('songs');
        $typeMap = $this->typeMap;
        return view('admin.albums.show', compact('album', 'typeMap'));
    }

    public function edit(Album $album)
    {
        $typeOptions = $this->typeMap;
        return view('admin.albums.edit', compact('album', 'typeOptions'));
    }

    public function update(Request $request, Album $album)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'type' => 'required|integer|in:1,2,3,4,5',
            'artist' => 'nullable|string|max:255',
            'release_year' => 'nullable|integer|min:1950|max:' . date('Y'),
        ]);

        // Convert string type to integer if needed (though validation ensures it's already integer)
        $type = is_string($request->type) ? (int)$request->type : $request->type;

        $data = [
            'name' => $request->name,
            'description' => $request->description,
            'type' => $type, // Ensure type is stored as integer
            'artist' => $request->artist ?? 'عبد العزيز ناصر',
            'release_year' => $request->release_year,
            'is_active' => $request->has('is_active') ? 1 : 0,
            'is_featured' => $request->has('is_featured') ? 1 : 0,
        ];

        // Handle cover image removal
        if ($request->has('remove_cover') && $request->remove_cover) {
            if ($album->image && Storage::disk('public')->exists($album->image)) {
                Storage::disk('public')->delete($album->image);
            }
            $data['image'] = null;
        }

        // Handle new image upload
        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($album->image && Storage::disk('public')->exists($album->image)) {
                Storage::disk('public')->delete($album->image);
            }

            $image = $request->file('image');
            $filename = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
            $path = $image->storeAs('albums', $filename, 'public');
            $data['image'] = $path;
        }

        try {
            $album->update($data);
            return redirect()->route('admin.albums.show', $album)
                ->with('success', 'تم تحديث الألبوم بنجاح');
        } catch (\Exception $e) {
            // If image column doesn't exist, try without it
            if (str_contains($e->getMessage(), 'image')) {
                unset($data['image']);
                $album->update($data);
                return redirect()->route('admin.albums.show', $album)
                    ->with('success', 'تم تحديث الألبوم بنجاح (بدون صورة - عمود الصورة غير موجود في قاعدة البيانات)');
            }
            throw $e;
        }
    }

    public function destroy(Album $album)
    {
        // Delete associated image file if exists
        if (isset($album->image) && $album->image && Storage::disk('public')->exists($album->image)) {
            Storage::disk('public')->delete($album->image);
        }

        // Delete associated songs and their files
        foreach ($album->songs as $song) {
            // Delete audio files if they exist
            if ($song->audio_file && Storage::disk('public')->exists($song->audio_file)) {
                Storage::disk('public')->delete($song->audio_file);
            }
            if ($song->download_file && Storage::disk('public')->exists($song->download_file)) {
                Storage::disk('public')->delete($song->download_file);
            }
        }

        $album->delete();

        return redirect()->route('admin.albums.index')
            ->with('success', 'تم حذف الألبوم وجميع الأغاني المرتبطة به بنجاح');
    }

    // Additional helper methods
    public function toggleActive(Album $album)
    {
        $album->update(['is_active' => !$album->is_active]);

        $status = $album->is_active ? 'مفعل' : 'معطل';
        return redirect()->back()
            ->with('success', "تم تغيير حالة الألبوم إلى {$status}");
    }

    public function toggleFeatured(Album $album)
    {
        $album->update(['is_featured' => !$album->is_featured]);

        $status = $album->is_featured ? 'مميز' : 'غير مميز';
        return redirect()->back()
            ->with('success', "تم تغيير حالة الألبوم إلى {$status}");
    }

    // Bulk actions
    public function bulkAction(Request $request)
    {
        $request->validate([
            'action' => 'required|in:activate,deactivate,feature,unfeature,delete',
            'album_ids' => 'required|array',
            'album_ids.*' => 'exists:albums,id'
        ]);

        $albums = Album::whereIn('id', $request->album_ids);

        switch ($request->action) {
            case 'activate':
                $albums->update(['is_active' => 1]);
                $message = 'تم تفعيل الألبومات المحددة بنجاح';
                break;
            case 'deactivate':
                $albums->update(['is_active' => 0]);
                $message = 'تم إلغاء تفعيل الألبومات المحددة بنجاح';
                break;
            case 'feature':
                $albums->update(['is_featured' => 1]);
                $message = 'تم تمييز الألبومات المحددة بنجاح';
                break;
            case 'unfeature':
                $albums->update(['is_featured' => 0]);
                $message = 'تم إلغاء تمييز الألبومات المحددة بنجاح';
                break;
            case 'delete':
                foreach ($albums->get() as $album) {
                    // Delete files before deleting the album
                    if ($album->image && Storage::disk('public')->exists($album->image)) {
                        Storage::disk('public')->delete($album->image);
                    }
                    foreach ($album->songs as $song) {
                        if ($song->audio_file && Storage::disk('public')->exists($song->audio_file)) {
                            Storage::disk('public')->delete($song->audio_file);
                        }
                        if ($song->download_file && Storage::disk('public')->exists($song->download_file)) {
                            Storage::disk('public')->delete($song->download_file);
                        }
                    }
                }
                $albums->delete();
                $message = 'تم حذف الألبومات المحددة بنجاح';
                break;
        }

        return redirect()->route('admin.albums.index')
            ->with('success', $message);
    }

    // Helper method to get type name by ID
    public function getTypeName($typeId)
    {
        return $this->typeMap[$typeId] ?? 'غير محدد';
    }

    // Helper method to get all type options for forms
    public function getTypeOptions()
    {
        return $this->typeMap;
    }

    // Method to filter albums by type
    public function filterByType(Request $request, $typeId = null)
    {
        $query = Album::with('songs');

        if ($typeId && in_array($typeId, array_keys($this->typeMap))) {
            $query->where('type', (int)$typeId);
        }

        $albums = $query->latest()->paginate(15);
        $typeMap = $this->typeMap;
        $selectedType = $typeId;

        return view('admin.albums.index', compact('albums', 'typeMap', 'selectedType'));
    }
}
