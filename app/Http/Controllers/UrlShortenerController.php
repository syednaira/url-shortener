<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\ShortUrl;

class UrlShortenerController extends Controller
{
    // Show form
    public function index()
    {
        return view('url_shortener');
    }

    // Store shortened URL
    public function store(Request $request)
    {
        // Validate the URL
        $request->validate([
            'original_url' => 'required|url'
        ]);

        // Create the short URL
        $shortUrl = ShortUrl::create([
            'original_url' => $request->original_url,
            'short_code'   => Str::random(6) // generates a random 6-character code
        ]);

        // Show success message with the short link
        return back()->with('success', 'Short URL created: ' . url($shortUrl->short_code));
    }

    // Redirect to the original URL
    public function redirect($code)
    {
        $shortUrl = ShortUrl::where('short_code', $code)->firstOrFail();
        return redirect()->away($shortUrl->original_url);
    }
}
