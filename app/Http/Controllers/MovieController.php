<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Movie;
use Illuminate\Support\Str;
use App\Models\AdSetting;
use Illuminate\Support\Facades\Http;

class MovieController extends Controller
{
    // এডমিন পেজ - মুভি লিস্ট ও ফর্ম
    public function index() {
        $movies = \App\Models\Movie::latest()->get();
        $adSetting = AdSetting::where('key_name', 'direct_link')->first();
        $adLink = $adSetting ? $adSetting->value : '';
        return view('admin.index', compact('movies', 'adLink'));
    }

    // অ্যাড আপডেট করার জন্য নতুন মেথড
    public function updateAd(Request $request) {
        AdSetting::updateOrCreate(
            ['key_name' => 'direct_link'],
            ['value' => $request->ad_link]
        );
        return back()->with('success', 'Ad Link Updated Successfully!');
    }

    // মুভি সেভ করা
    public function store(Request $request) {
        preg_match('/(?:\/d\/|id=)([\w-]+)/', $request->drive_link, $matches);
        $videoId = $matches[1] ?? null;

        if (!$videoId) return back()->with('error', 'Invalid Drive Link!');

        // Google API দিয়ে তথ্য সংগ্রহ
        $apiKey = env('GOOGLE_DRIVE_API_KEY');
        $response = Http::get("https://www.googleapis.com/drive/v3/files/{$videoId}?fields=name,size&key={$apiKey}");

        $data = $response->json();
        $title = $data['name'] ?? 'Unknown Movie';
        $sizeInBytes = $data['size'] ?? 0;

        // Size-কে MB/GB তে রূপান্তর
        $fileSize = $sizeInBytes > 0 ? round($sizeInBytes / (1024 * 1024), 2) . ' MB' : 'Unknown';

        $movie = \App\Models\Movie::create([
            'title' => $title,
            'drive_link' => $request->drive_link,
            'slug' => \Illuminate\Support\Str::slug($title) . '-' . rand(100, 999),
            'file_size' => $fileSize,
            'description' => $request->description
        ]);

        return back()->with('success', 'Movie Added Automatically!');
    }

   public function show($slug) {
        $movie = \App\Models\Movie::where('slug', $slug)->firstOrFail();

        // ভিজিটর সংখ্যা বাড়ানো
        $movie->increment('views');

        $adLink = \App\Models\AdSetting::where('key_name', 'direct_link')->value('value');
        preg_match('/(?:\/d\/|id=)([\w-]+)/', $movie->drive_link, $matches);
        $videoId = $matches[1] ?? '';

        // ড্রাইভ লিঙ্ক থেকে আইডি বের করার লজিক
        preg_match('/[-\w]{25,}/', $movie->drive_link, $matches);
        $driveId = $matches[0] ?? '';

        return view('movie_player', compact('movie', 'videoId', 'adLink', 'driveId'));
    }



    public function destroy($id) {
        \App\Models\Movie::findOrFail($id)->delete();
        return back()->with('success', 'Movie deleted successfully!');
    }
}
