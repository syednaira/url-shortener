<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Url;
use Illuminate\Support\Str;

class UrlController extends Controller
{
    // Show form
    public function index()
    {
        return view('url_form');
    }

    // Store new short URL
    public function store(Request $request)
    {
        $request->validate([
            'original_url' => 'required|url'
        ]);

        $shortCode = Str::random(6);

        Url::create([
            'original_url' => $request->original_url,
            'short_code' => $shortCode
        ]);

        return back()->with('short_url', url($shortCode));
    }

    // Redirect short URL to original
    public function show($shortCode)
    {
        $url = Url::where('short_code', $shortCode)->firstOrFail();
        return redirect($url->original_url);
    }
}
