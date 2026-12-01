<?php

namespace App\Http\Controllers;

use App\Models\Language;
use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MenuController extends Controller
{
    public function index()
    {
        return view('site.menus', ['menus' => Menu::with('language')->orderBy('order')->paginate(15)]);
    }

    public function create()
    {
        return $this->form(new Menu);
    }

    public function edit(Menu $menu)
    {
        return $this->form($menu);
    }

    public function store(Request $request)
    {
        Menu::create($this->attributes($request, new Menu));

        return redirect()->route('menu.index')->with('success', 'Le lien a été ajouté à la navigation.');
    }

    public function update(Request $request, Menu $menu)
    {
        $menu->update($this->attributes($request, $menu));

        return redirect()->route('menu.index')->with('success', 'Le lien a été mis à jour.');
    }

    public function destroy(Menu $menu)
    {
        $menu->delete();

        return redirect()->route('menu.index')->with('success', 'Le lien a été retiré de la navigation.');
    }

    private function form(Menu $menu)
    {
        return view('site.menu-form', ['menu' => $menu, 'languages' => Language::orderByDesc('is_default')->get()]);
    }

    private function attributes(Request $request, Menu $menu): array
    {
        $order = Rule::unique('menus', 'order');
        if ($menu->exists) {
            $order->ignore($menu->id);
        }

        return $request->validate([
            'name' => ['required', 'string', 'max:80'],
            'link' => ['required', 'string', 'max:180', function ($attribute, $value, $fail) {
                if (!Menu::isPublicLink($value)) {
                    $fail('Indiquez un chemin du site ou une adresse HTTPS.');
                }
            }],
            'language_id' => ['nullable', 'exists:languages,id'],
            'order' => ['required', 'integer', 'between:1,30000', $order],
        ]);
    }
}
