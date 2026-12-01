<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Storage;

class SiteImageController extends Controller
{
    public function __invoke(string $filename)
    {
        $disk = Storage::disk('site-media');
        abort_unless($disk->exists($filename), 404);

        return response()->file($disk->path($filename), [
            'Cache-Control' => 'public, max-age=2592000, immutable',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}
