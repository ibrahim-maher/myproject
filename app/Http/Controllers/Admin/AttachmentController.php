<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attachment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AttachmentController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
    }

    public function index(Request $request)
    {
        $query = Attachment::latest();

        // Filter by type if specified
        if ($request->has('type')) {
            if ($request->type === 'image') {
                $query->where('type', 'image');
            } elseif ($request->type === 'video') {
                $query->where('type', 'video');
            }
        }

        $attachments = $query->paginate(20);
        return view('admin.attachments.index', compact('attachments'));
    }

    public function create()
    {
        return view('admin.attachments.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'type' => 'required|in:image,video',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'upload_method' => 'required_if:type,video|in:file,youtube',
            'file' => 'required_if:upload_method,file|file|max:20480', // 20MB max
            'youtube_url' => 'required_if:upload_method,youtube|url',
        ], [
            'type.required' => 'يجب اختيار نوع المرفق',
            'title.required' => 'العنوان مطلوب',
            'title.max' => 'العنوان يجب ألا يتجاوز 255 حرف',
            'upload_method.required_if' => 'يجب اختيار طريقة الرفع للفيديو',
            'file.required_if' => 'الملف مطلوب عندما تختار رفع ملف',
            'youtube_url.required_if' => 'رابط YouTube مطلوب عندما تختار YouTube',
            'youtube_url.url' => 'رابط YouTube غير صحيح',
        ]);

        $data = $request->only(['type', 'title', 'description']);

        // Initialize file_path to avoid SQL error
        $data['file_path'] = null;
        $data['file_type'] = null;
        $data['file_size'] = 0;

        // Handle video uploads
        if ($request->type === 'video') {
            if ($request->upload_method === 'youtube') {
                // Handle YouTube URL
                $youtubeId = Attachment::extractYoutubeId($request->youtube_url);

                if (!$youtubeId) {
                    return back()->withErrors(['youtube_url' => 'رابط YouTube غير صالح'])->withInput();
                }

                $data['youtube_url'] = $request->youtube_url;
                $data['youtube_id'] = $youtubeId;
                $data['file_type'] = 'youtube';
                $data['file_size'] = 0;
                $data['file_path'] = null; // Explicitly set to null for YouTube
            } else {
                // Handle file upload for video
                if ($request->hasFile('file')) {
                    $request->validate([
                        'file' => 'mimes:mp4,avi,mov,wmv,flv,webm,mkv|max:102400' // 100MB for videos
                    ], [
                        'file.mimes' => 'نوع الملف غير مدعوم. الأنواع المسموحة: MP4, AVI, MOV, WMV, FLV, WEBM, MKV',
                        'file.max' => 'حجم الملف كبير جداً. الحد الأقصى 100MB'
                    ]);

                    $file = $request->file('file');
                    $filename = time() . '_video.' . $file->getClientOriginalExtension();
                    $path = $file->storeAs('attachments/videos', $filename, 'public');

                    $data['file_path'] = $path;
                    $data['file_type'] = $file->getClientOriginalExtension();
                    $data['file_size'] = $file->getSize();
                    // Clear YouTube data for file uploads
                    $data['youtube_url'] = null;
                    $data['youtube_id'] = null;
                }
            }
        } else {
            // Handle image upload
            if ($request->hasFile('file')) {
                $request->validate([
                    'file' => 'mimes:jpeg,png,jpg,gif,webp,svg|max:10240' // 10MB for images
                ], [
                    'file.mimes' => 'نوع الملف غير مدعوم. الأنواع المسموحة: JPEG, PNG, JPG, GIF, WEBP, SVG',
                    'file.max' => 'حجم الملف كبير جداً. الحد الأقصى 10MB'
                ]);

                $file = $request->file('file');
                $filename = time() . '_image.' . $file->getClientOriginalExtension();
                $path = $file->storeAs('attachments/images', $filename, 'public');

                $data['file_path'] = $path;
                $data['file_type'] = $file->getClientOriginalExtension();
                $data['file_size'] = $file->getSize();
                // Clear YouTube data for image uploads
                $data['youtube_url'] = null;
                $data['youtube_id'] = null;
            }
        }

        try {
            Attachment::create($data);

            return redirect()->route('admin.attachments.index')
                ->with('success', 'تم إضافة المرفق بنجاح');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'حدث خطأ أثناء إضافة المرفق: ' . $e->getMessage()])->withInput();
        }
    }

    public function edit(Attachment $attachment)
    {
        return view('admin.attachments.edit', compact('attachment'));
    }

    public function update(Request $request, Attachment $attachment)
    {
        $request->validate([
            'type' => 'required|in:image,video',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'upload_method' => 'nullable|in:file,youtube',
            'file' => 'nullable|file|max:20480',
            'youtube_url' => 'nullable|url',
        ], [
            'type.required' => 'يجب اختيار نوع المرفق',
            'title.required' => 'العنوان مطلوب',
            'title.max' => 'العنوان يجب ألا يتجاوز 255 حرف',
            'youtube_url.url' => 'رابط YouTube غير صحيح',
        ]);

        $data = $request->only(['type', 'title', 'description']);

        // Handle updates
        if ($request->type === 'video' && $request->upload_method === 'youtube' && $request->youtube_url) {
            // Update to YouTube video
            $youtubeId = Attachment::extractYoutubeId($request->youtube_url);

            if (!$youtubeId) {
                return back()->withErrors(['youtube_url' => 'رابط YouTube غير صالح'])->withInput();
            }

            // Delete old file if exists
            if ($attachment->file_path) {
                Storage::disk('public')->delete($attachment->file_path);
            }

            $data['youtube_url'] = $request->youtube_url;
            $data['youtube_id'] = $youtubeId;
            $data['file_path'] = null;
            $data['file_type'] = 'youtube';
            $data['file_size'] = 0;
        } elseif ($request->hasFile('file')) {
            // Update with new file
            if ($data['type'] === 'image') {
                $request->validate([
                    'file' => 'mimes:jpeg,png,jpg,gif,webp,svg|max:10240'
                ], [
                    'file.mimes' => 'نوع الملف غير مدعوم للصور',
                    'file.max' => 'حجم الصورة كبير جداً. الحد الأقصى 10MB'
                ]);
            } else {
                $request->validate([
                    'file' => 'mimes:mp4,avi,mov,wmv,flv,webm,mkv|max:102400'
                ], [
                    'file.mimes' => 'نوع الملف غير مدعوم للفيديو',
                    'file.max' => 'حجم الفيديو كبير جداً. الحد الأقصى 100MB'
                ]);
            }

            // Delete old file if exists
            if ($attachment->file_path) {
                Storage::disk('public')->delete($attachment->file_path);
            }

            $file = $request->file('file');
            $folder = $data['type'] === 'image' ? 'attachments/images' : 'attachments/videos';
            $filename = time() . '_' . $data['type'] . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs($folder, $filename, 'public');

            $data['file_path'] = $path;
            $data['file_type'] = $file->getClientOriginalExtension();
            $data['file_size'] = $file->getSize();

            // Clear YouTube data if switching to file upload
            $data['youtube_url'] = null;
            $data['youtube_id'] = null;
        }

        try {
            $attachment->update($data);

            return redirect()->route('admin.attachments.index')
                ->with('success', 'تم تحديث المرفق بنجاح');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'حدث خطأ أثناء تحديث المرفق: ' . $e->getMessage()])->withInput();
        }
    }

    public function destroy(Attachment $attachment)
    {
        try {
            if ($attachment->file_path) {
                Storage::disk('public')->delete($attachment->file_path);
            }

            $attachment->delete();

            return redirect()->route('admin.attachments.index')
                ->with('success', 'تم حذف المرفق بنجاح');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'حدث خطأ أثناء حذف المرفق: ' . $e->getMessage()]);
        }
    }

    public function show(Attachment $attachment)
    {
        return view('admin.attachments.show', compact('attachment'));
    }
}
