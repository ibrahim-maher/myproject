<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Album;
use App\Models\Song;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SongController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
    }

    public function index(Album $album)
    {
        $songs = $album->songs()->orderBy('track_number')->paginate(20);
        return view('admin.songs.index', compact('album', 'songs'));
    }

    public function create(Album $album)
    {
        return view('admin.songs.create', compact('album'));
    }

    public function store(Request $request, Album $album)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'lyrics' => 'nullable|string',
            'audio_file' => 'nullable|file|mimes:mp3,wav,m4a,aac,flac|max:102400', // 100MB max
            'track_number' => 'required|integer|min:1',
            'duration' => 'nullable|integer|min:1',
            'collection_type' => 'required|in:national,emotional,patriotic,heritage,kids'
        ]);

        $data = [
            'album_id' => $album->id,
            'title' => $request->title,
            'lyrics' => $request->lyrics,
            'track_number' => $request->track_number,
            'duration' => $request->duration,
            'collection_type' => $request->collection_type,
        ];

        // Handle single audio file upload
        if ($request->hasFile('audio_file')) {
            $audioFile = $request->file('audio_file');
            $filename = time() . '_' . $album->id . '_' . uniqid() . '.' . $audioFile->getClientOriginalExtension();
            $path = $audioFile->storeAs('songs', $filename, 'public');
            $data['audio_file'] = $path;
        }

        Song::create($data);

        return redirect()->route('admin.albums.songs.index', $album)
            ->with('success', 'تم إضافة الأغنية بنجاح');
    }

    public function edit(Album $album, Song $song)
    {
        return view('admin.songs.edit', compact('album', 'song'));
    }

    public function update(Request $request, Album $album, Song $song)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'lyrics' => 'nullable|string',
            'audio_file' => 'nullable|file|mimes:mp3,wav,m4a,aac,flac|max:102400', // 100MB max
            'track_number' => 'required|integer|min:1',
            'duration' => 'nullable|integer|min:1',
            'collection_type' => 'required|in:national,emotional,patriotic,heritage,kids'
        ]);

        $data = [
            'title' => $request->title,
            'lyrics' => $request->lyrics,
            'track_number' => $request->track_number,
            'duration' => $request->duration,
            'collection_type' => $request->collection_type,
        ];

        // Handle file removal checkbox
        if ($request->has('remove_audio') && $request->remove_audio) {
            if ($song->audio_file && Storage::disk('public')->exists($song->audio_file)) {
                Storage::disk('public')->delete($song->audio_file);
            }
            $data['audio_file'] = null;
        }

        // Handle new audio file upload
        if ($request->hasFile('audio_file')) {
            // Delete old file if exists
            if ($song->audio_file && Storage::disk('public')->exists($song->audio_file)) {
                Storage::disk('public')->delete($song->audio_file);
            }

            $audioFile = $request->file('audio_file');
            $filename = time() . '_' . $album->id . '_' . uniqid() . '.' . $audioFile->getClientOriginalExtension();
            $path = $audioFile->storeAs('songs', $filename, 'public');
            $data['audio_file'] = $path;
        }

        $song->update($data);

        return redirect()->route('admin.albums.show', $album)
            ->with('success', 'تم تحديث الأغنية بنجاح');
    }

    public function destroy(Album $album, Song $song)
    {
        // Delete associated audio file
        if ($song->audio_file && Storage::disk('public')->exists($song->audio_file)) {
            Storage::disk('public')->delete($song->audio_file);
        }

        $song->delete();

        return redirect()->route('admin.albums.songs.index', $album)
            ->with('success', 'تم حذف الأغنية بنجاح');
    }
}
