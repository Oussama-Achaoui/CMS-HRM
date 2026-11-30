<?php

namespace App\Http\Controllers;

use App\Models\Photo;
use Illuminate\Http\Request;

class AdminMediasController extends Controller
{
    public function index()
    {
        return view('media.library', ['photos' => Photo::latest()->paginate(18)]);
    }

    public function create()
    {
        return redirect()->route('media.index');
    }

    public function store(Request $request)
    {
        $request->validate(['file' => ['required', 'file']]);
        Photo::fromUpload($request->file('file'));

        return redirect()->route('media.index')->with('success', 'L’image a été ajoutée à la médiathèque.');
    }

    public function destroy(Photo $medium)
    {
        foreach (['pages', 'posts', 'projects', 'services', 'settings', 'members', 'clients', 'sliders', 'languages'] as $table) {
            if (\Illuminate\Support\Facades\Schema::hasColumn($table, 'photo_id')
                && \Illuminate\Support\Facades\DB::table($table)->where('photo_id', $medium->id)->exists()) {
                return back()->withErrors(['file' => 'Une rubrique utilise cette image. Retirez-la de cette rubrique avant de la supprimer.']);
            }
        }
        $medium->delete();
        if (preg_match('/^[a-z0-9]{40}\.(jpe?g|png|webp|gif)$/i', $medium->file)) {
            \Illuminate\Support\Facades\Storage::disk('site-media')->delete($medium->file);
        }

        return redirect()->route('media.index')->with('success', 'L’image a été supprimée.');
    }
}
