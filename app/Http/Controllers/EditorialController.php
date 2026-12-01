<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Language;
use App\Models\Page;
use App\Models\Photo;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class EditorialController extends Controller
{
    private const RESERVED_SLUGS = ['admin', 'dashboard', 'demo', 'login', 'logout', 'register', 'setup', 'up', 'contact', 'blog', 'portfolio', 'pricing', 'services', 'about-us', 'forgot-password', 'reset-password', 'storage'];

    public function index(Request $request)
    {
        [$model, $section] = $this->section($request);
        $status = $request->query('status');
        $entries = $model::query()->latest('updated_at');
        if ($status === 'published') {
            $entries->published();
        } elseif ($status === 'draft') {
            $entries->whereNull('published_at');
        }

        return view('editorial.index', ['section' => $section, 'entries' => $entries->paginate(15)->withQueryString(), 'status' => $status]);
    }

    public function create(Request $request)
    {
        [$model, $section] = $this->section($request);

        return $this->form($section, new $model);
    }

    public function store(Request $request)
    {
        [$model, $section] = $this->section($request);
        $item = new $model;
        if ($item instanceof Page) {
            $item->user()->associate($request->user());
        }
        $item->fill($this->attributes($request, $item))->save();

        return redirect()->route($section.'.edit', $item)->with('success', 'Le contenu a été enregistré.');
    }

    public function edit(Request $request, string $entry)
    {
        [$model, $section] = $this->section($request);

        return $this->form($section, $model::findOrFail($entry));
    }

    public function update(Request $request, string $entry)
    {
        [$model, $section] = $this->section($request);
        $item = $model::findOrFail($entry);
        $item->update($this->attributes($request, $item));

        return redirect()->route($section.'.edit', $item)->with('success', 'Le contenu a été enregistré.');
    }

    public function preview(Request $request, string $entry)
    {
        [$model] = $this->section($request);
        $item = $model::with('photo')->findOrFail($entry);

        return response()
            ->view('site.article', ['entry' => $item, 'preview' => true])
            ->header('Cache-Control', 'private, no-store')
            ->header('X-Robots-Tag', 'noindex, nofollow');
    }

    public function destroy(Request $request, string $entry)
    {
        [$model, $section] = $this->section($request);
        $model::findOrFail($entry)->delete();

        return redirect()->route($section.'.index')->with('success', 'Le contenu a été supprimé.');
    }

    private function section(Request $request): array
    {
        return $request->route('section') === 'post' ? [Post::class, 'post'] : [Page::class, 'page'];
    }

    private function form(string $section, Page|Post $entry)
    {
        return view('editorial.form', [
            'section' => $section,
            'entry' => $entry,
            'languages' => Language::orderByDesc('is_default')->orderBy('name')->get(),
            'categories' => $entry instanceof Post ? Category::orderBy('name')->get() : collect(),
            'photos' => Photo::latest()->limit(100)->get(),
        ]);
    }

    private function attributes(Request $request, Page|Post $entry): array
    {
        $slug = Rule::unique($entry->getTable(), 'slug');
        if ($entry->exists) {
            $slug->ignore($entry->id);
        }

        $data = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'slug' => ['required', 'max:140', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/', Rule::notIn(self::RESERVED_SLUGS), $slug],
            'body' => ['required', 'string', 'max:40000'],
            'meta_title' => ['nullable', 'string', 'max:180'],
            'meta_description' => ['nullable', 'string', 'max:255'],
            'language_id' => ['required', 'exists:languages,id'],
            'photo_id' => ['nullable', 'exists:photos,id'],
            'category_id' => ['nullable', Rule::exists('categories', 'id')->where('language_id', $request->integer('language_id'))],
            'publication' => ['required', Rule::in(['draft', 'published'])],
        ]);

        $data['published_at'] = $data['publication'] === 'published' ? ($entry->published_at ?? now()) : null;
        $data['body'] = clean($data['body']);
        if ($entry instanceof Post) {
            $data['locale'] = Language::findOrFail($data['language_id'])->code;
            $data['category_id'] = $data['category_id'] ?? 0;
            $data['photo_id'] = $data['photo_id'] ?? 0;
            $data['meta_title'] = $data['meta_title'] ?? $data['title'];
            $data['meta_description'] = $data['meta_description'] ?? '';
        }
        unset($data['publication']);

        return $data;
    }
}
