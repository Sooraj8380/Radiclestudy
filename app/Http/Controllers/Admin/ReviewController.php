<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class ReviewController extends Controller
{
    /**
     * Display the review management page with video list.
     */
    public function index(Request $request)
    {
        $query = Review::query();

        // Search by video name if provided
        if ($request->filled('search')) {
            $search = trim($request->input('search'));
            $query->where('original_name', 'like', "%{$search}%");
        }

        // Filter by status if provided
        if ($request->filled('status') && in_array($request->status, ['active', 'inactive'])) {
            $query->where('status', $request->status);
        }

        $reviews = $query->latest()->paginate(10)->withQueryString();

        $totalVideos = Review::count();
        $activeVideos = Review::where('status', 'active')->count();
        $inactiveVideos = Review::where('status', 'inactive')->count();

        return view('admin.reviews.index', compact('reviews', 'totalVideos', 'activeVideos', 'inactiveVideos'));
    }

    /**
     * Store a newly uploaded video review (video upload only).
     */
    public function store(Request $request)
    {
        $request->validate([
            'video' => 'required|file|mimes:mp4,mov,ogg,qt,webm,avi,mkv|max:102400',
        ], [
            'video.required' => 'Please select a video file to upload.',
            'video.file'     => 'The uploaded item must be a valid file.',
            'video.mimes'    => 'Only video files are allowed: MP4, MOV, WEBM, OGG, AVI, MKV.',
            'video.max'      => 'Video file size must not exceed 100MB.',
        ]);

        $file = $request->file('video');
        $originalName = $file->getClientOriginalName();
        $fileSizeBytes = $file->getSize();
        $formattedSize = $this->formatFileSize($fileSizeBytes);

        $uploadDir = public_path('uploads/reviews/videos');
        if (!File::exists($uploadDir)) {
            File::makeDirectory($uploadDir, 0755, true, true);
        }

        $ext = strtolower($file->extension() ?: 'mp4');
        $filename = 'review_video_' . time() . '_' . uniqid() . '.' . $ext;
        $file->move($uploadDir, $filename);

        Review::create([
            'video_path'    => 'uploads/reviews/videos/' . $filename,
            'original_name' => $originalName,
            'file_size'     => $formattedSize,
            'status'        => 'active',
        ]);

        return redirect()->route('admin.reviews.index')
            ->with('success', 'Video review uploaded successfully!');
    }

    /**
     * Update the specified video review by replacing the video.
     */
    public function update(Request $request, $id)
    {
        $review = Review::findOrFail($id);

        $request->validate([
            'video' => 'required|file|mimes:mp4,mov,ogg,qt,webm,avi,mkv|max:102400',
        ], [
            'video.required' => 'Please choose a replacement video file.',
            'video.file'     => 'The uploaded item must be a valid file.',
            'video.mimes'    => 'Only video files are allowed: MP4, MOV, WEBM, OGG, AVI, MKV.',
            'video.max'      => 'Video file size must not exceed 100MB.',
        ]);

        // Delete old video file
        if ($review->video_path && File::exists(public_path($review->video_path))) {
            File::delete(public_path($review->video_path));
        }

        $file = $request->file('video');
        $originalName = $file->getClientOriginalName();
        $fileSizeBytes = $file->getSize();
        $formattedSize = $this->formatFileSize($fileSizeBytes);

        $uploadDir = public_path('uploads/reviews/videos');
        if (!File::exists($uploadDir)) {
            File::makeDirectory($uploadDir, 0755, true, true);
        }

        $ext = strtolower($file->extension() ?: 'mp4');
        $filename = 'review_video_' . time() . '_' . uniqid() . '.' . $ext;
        $file->move($uploadDir, $filename);

        $review->update([
            'video_path'    => 'uploads/reviews/videos/' . $filename,
            'original_name' => $originalName,
            'file_size'     => $formattedSize,
        ]);

        return redirect()->route('admin.reviews.index')
            ->with('success', 'Video review replaced successfully!');
    }

    /**
     * Remove the specified video review from storage.
     */
    public function destroy($id)
    {
        $review = Review::findOrFail($id);

        // Delete video file from public directory
        if ($review->video_path && File::exists(public_path($review->video_path))) {
            File::delete(public_path($review->video_path));
        }

        $review->delete();

        return redirect()->route('admin.reviews.index')
            ->with('success', 'Video review deleted successfully!');
    }

    /**
     * Toggle status between active and inactive.
     */
    public function toggleStatus($id)
    {
        $review = Review::findOrFail($id);
        $review->status = ($review->status === 'active') ? 'inactive' : 'active';
        $review->save();

        return redirect()->route('admin.reviews.index')
            ->with('success', "Video status updated to {$review->status} successfully!");
    }

    /**
     * Format bytes into human readable format.
     */
    private function formatFileSize($bytes): string
    {
        if ($bytes >= 1073741824) {
            return number_format($bytes / 1073741824, 2) . ' GB';
        } elseif ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 2) . ' MB';
        } elseif ($bytes >= 1024) {
            return number_format($bytes / 1024, 2) . ' KB';
        }
        return $bytes . ' bytes';
    }
}
