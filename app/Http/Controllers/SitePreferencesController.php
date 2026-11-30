<?php

namespace App\Http\Controllers;

use App\Models\HomeSetting;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SitePreferencesController extends Controller
{
    public function edit()
    {
        return view('site.preferences', ['site' => Setting::firstOrFail(), 'intro' => HomeSetting::firstOrFail()]);
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:100'],
            'about_title' => ['required', 'string', 'max:160'],
            'about_description' => ['required', 'string', 'max:500'],
        ]);

        DB::transaction(function () use ($data) {
            Setting::firstOrFail()->update(['title' => $data['title']]);
            HomeSetting::firstOrFail()->update([
                'about_title' => $data['about_title'],
                'about_description' => $data['about_description'],
            ]);
        });

        return redirect()->route('setting.edit')->with('success', 'Les réglages du site ont été enregistrés.');
    }
}
