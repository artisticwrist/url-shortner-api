<?php

namespace App\Http\Controllers;

use App\Models\ShortUrl;
use Illuminate\Http\Request;

class ShortUrlController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'url' => 'required|url',
            'short_code' => 'required|unique:short_urls,short_code'
        ]);
    
        $short = ShortUrl::create([
            'original_url' => $request->url,
            'short_code' => $request->short_code,
        ]);
    
        return response()->json([
            'short_url' => url($short->short_code),
            'code' => $short->short_code
        ]);
    }


    public function redirect($code)
    {
        $short = ShortUrl::where('short_code', $code)->firstOrFail();
        return redirect($short->original_url);
    }
    
    public function update(Request $request, $code)
    {
        $request->validate([
            'url' => 'required|url',
        ]);
    
        $short = ShortUrl::where('short_code', $code)->firstOrFail();
        $short->original_url = $request->url;
        $short->save();
    
        return response()->json([
            'message' => 'URL updated successfully',
            'short_code' => $short->short_code,
            'new_url' => $short->original_url,
        ]);
    }
    
    
    public function errorPage()
    {
        return redirect('/error');
    }


}
