<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class GalleryController extends Controller
{
    /**
     * Display gallery management page with photos and videos.
     */
    public function index(Request $request)
    {
        $activeTab = $request->query('tab', session('active_tab', 'photos'));

        $photos = Gallery::where('type', 'photo')
            ->latest()
            ->paginate(10, ['*'], 'photos_page')
            ->appends(['tab' => 'photos']);

        $videos = Gallery::where('type', 'video')
            ->latest()
            ->paginate(10, ['*'], 'videos_page')
            ->appends(['tab' => 'videos']);

        return view('admin.gallery.index', compact('photos', 'videos', 'activeTab'));
    }

    /**
     * Store a newly created gallery item (photo or video).
     */
    public function store(Request $request)
    {
        $type = $request->input('type', 'photo');

        if ($type === 'photo') {
            $validated = $request->validate([
                'type'    => 'required|in:photo,video',
                'content' => 'required|string|max:100',
                'file'    => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:10240',
            ], [
                'content.required' => 'Photo content is required.',
                'content.max'      => 'Content cannot exceed 100 characters.',
                'file.required'    => 'Please select an image file to upload.',
                'file.image'       => 'The file must be a valid image.',
                'file.mimes'       => 'Allowed image formats: jpeg, png, jpg, gif, webp.',
                'file.max'         => 'Image size must not exceed 10MB.',
            ]);

            $file = $request->file('file');
            $uploadDir = public_path('uploads/gallery/photos');

            if (!File::exists($uploadDir)) {
                File::makeDirectory($uploadDir, 0755, true, true);
            }

            $ext = strtolower($file->extension() ?: 'jpg');
            $filename = 'photo_' . time() . '_' . uniqid() . '.' . $ext;
            $file->move($uploadDir, $filename);

            Gallery::create([
                'type'      => 'photo',
                'content'   => trim($validated['content']),
                'file_path' => 'uploads/gallery/photos/' . $filename,
            ]);

            return redirect()->route('admin.gallery.index', ['tab' => 'photos'])
                ->with('success', 'Photo uploaded successfully!')
                ->with('active_tab', 'photos');

        } else {
            $validated = $request->validate([
                'type'    => 'required|in:photo,video',
                'content' => 'required|string|max:100',
                'file'    => 'required|file|mimes:mp4,mov,ogg,qt,webm,avi,mkv|max:51200',
            ], [
                'content.required' => 'Video content is required.',
                'content.max'      => 'Content cannot exceed 100 characters.',
                'file.required'    => 'Please select a video file to upload.',
                'file.file'        => 'The uploaded item must be a file.',
                'file.mimes'       => 'Allowed video formats: mp4, mov, ogg, qt, webm, avi, mkv.',
                'file.max'         => 'Video size must not exceed 50MB.',
            ]);

            $file = $request->file('file');
            $uploadDir = public_path('uploads/gallery/videos');

            if (!File::exists($uploadDir)) {
                File::makeDirectory($uploadDir, 0755, true, true);
            }

            $ext = strtolower($file->extension() ?: 'mp4');
            $filename = 'video_' . time() . '_' . uniqid() . '.' . $ext;
            $file->move($uploadDir, $filename);

            Gallery::create([
                'type'      => 'video',
                'content'   => trim($validated['content']),
                'file_path' => 'uploads/gallery/videos/' . $filename,
            ]);

            return redirect()->route('admin.gallery.index', ['tab' => 'videos'])
                ->with('success', 'Video uploaded successfully!')
                ->with('active_tab', 'videos');
        }
    }

    /**
     * Update specified gallery item in storage.
     */
    public function update(Request $request, $id)
    {
        $gallery = Gallery::findOrFail($id);

        if ($gallery->type === 'photo') {
            $validated = $request->validate([
                'content' => 'required|string|max:100',
                'file'    => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:10240',
            ], [
                'content.required' => 'Content is required.',
                'content.max'      => 'Content cannot exceed 100 characters.',
                'file.image'       => 'The file must be a valid image.',
                'file.mimes'       => 'Allowed image formats: jpeg, png, jpg, gif, webp.',
                'file.max'         => 'Image size must not exceed 10MB.',
            ]);

            $filePath = $gallery->file_path;

            if ($request->hasFile('file')) {
                // Delete old file
                if (File::exists(public_path($gallery->file_path))) {
                    File::delete(public_path($gallery->file_path));
                }

                $file = $request->file('file');
                $uploadDir = public_path('uploads/gallery/photos');
                if (!File::exists($uploadDir)) {
                    File::makeDirectory($uploadDir, 0755, true, true);
                }
                $ext = strtolower($file->extension() ?: 'jpg');
                $filename = 'photo_' . time() . '_' . uniqid() . '.' . $ext;
                $file->move($uploadDir, $filename);
                $filePath = 'uploads/gallery/photos/' . $filename;
            }

            $gallery->update([
                'content'   => trim($validated['content']),
                'file_path' => $filePath,
            ]);

            return redirect()->route('admin.gallery.index', ['tab' => 'photos'])
                ->with('success', 'Photo gallery item updated successfully!')
                ->with('active_tab', 'photos');

        } else {
            $validated = $request->validate([
                'content' => 'required|string|max:100',
                'file'    => 'nullable|file|mimes:mp4,mov,ogg,qt,webm,avi,mkv|max:51200',
            ], [
                'content.required' => 'Content is required.',
                'content.max'      => 'Content cannot exceed 100 characters.',
                'file.file'        => 'The uploaded item must be a file.',
                'file.mimes'       => 'Allowed video formats: mp4, mov, ogg, qt, webm, avi, mkv.',
                'file.max'         => 'Video size must not exceed 50MB.',
            ]);

            $filePath = $gallery->file_path;

            if ($request->hasFile('file')) {
                // Delete old file
                if (File::exists(public_path($gallery->file_path))) {
                    File::delete(public_path($gallery->file_path));
                }

                $file = $request->file('file');
                $uploadDir = public_path('uploads/gallery/videos');
                if (!File::exists($uploadDir)) {
                    File::makeDirectory($uploadDir, 0755, true, true);
                }
                $ext = strtolower($file->extension() ?: 'mp4');
                $filename = 'video_' . time() . '_' . uniqid() . '.' . $ext;
                $file->move($uploadDir, $filename);
                $filePath = 'uploads/gallery/videos/' . $filename;
            }

            $gallery->update([
                'content'   => trim($validated['content']),
                'file_path' => $filePath,
            ]);

            return redirect()->route('admin.gallery.index', ['tab' => 'videos'])
                ->with('success', 'Video gallery item updated successfully!')
                ->with('active_tab', 'videos');
        }
    }

    /**
     * Remove specified gallery item from storage and database.
     */
    public function destroy($id)
    {
        $gallery = Gallery::findOrFail($id);
        $type = $gallery->type;

        if (File::exists(public_path($gallery->file_path))) {
            File::delete(public_path($gallery->file_path));
        }

        $gallery->delete();

        $activeTab = ($type === 'video') ? 'videos' : 'photos';

        return redirect()->route('admin.gallery.index', ['tab' => $activeTab])
            ->with('success', ucfirst($type) . ' deleted successfully!')
            ->with('active_tab', $activeTab);
    }
}
