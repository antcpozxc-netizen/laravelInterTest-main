<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\OrientationVideo; // นำเข้าโมเดล OrientationVideo
use Illuminate\Support\Facades\Storage;

class OrientationVideoController extends Controller
{
    public function show()
    {
        $videos = OrientationVideo::latest()->get();
        return view('intern.dashboard_after_approve.orientation', compact('videos'));
    }

    public function upload(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'video_file' => 'required|mimes:mp4|max:51200'
        ]);

        $file = $request->file('video_file');
        $path = $file->store('public/orientation_videos');
        $url = Storage::url($path);

        OrientationVideo::create([
            'title' => $request->title,
            'description' => $request->description,
            'video_url' => $url,
        ]);

        return redirect()->route('intern.orientation.index')->with('success', 'Video uploaded successfully.');
    }
}
