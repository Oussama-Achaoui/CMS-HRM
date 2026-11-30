<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Models\Faqs;
use App\Models\HomeSetting;
use App\Models\Language;
use App\Models\Page;
use App\Models\Post;
use App\Models\Pricing;
use App\Models\Project;
use App\Models\Service;
use Illuminate\Http\Request;

class PublicSiteController extends Controller
{
    public function home()
    {
        return view('site.home', [
            'posts' => Post::published()->latest('published_at')->limit(3)->get(),
            'intro' => HomeSetting::first(),
        ]);
    }

    public function collection(Request $request)
    {
        [$title, $description, $items] = match ($request->route()->getName()) {
            'blog' => ['Journal', 'Conseils, ressources et actualités de CodeUp.', Post::published()->latest('published_at')],
            'services' => ['Services', 'Découvrez les domaines dans lesquels CodeUp peut vous accompagner.', Service::latest()],
            'portfolio' => ['Réalisations', 'Explorez les projets publiés par notre équipe.', Project::latest()],
            'pricing' => ['Offres', 'Parcourez les offres présentées par CodeUp.', Pricing::latest()],
        };

        return view('site.collection', ['kind' => $request->route()->getName(), 'title' => $title, 'description' => $description, 'items' => $items->paginate(12)]);
    }

    public function about()
    {
        return view('site.about', ['intro' => HomeSetting::first()]);
    }

    public function page(string $slug)
    {
        return $this->renderArticle(Page::published()->with('photo')->where('slug', $slug)->firstOrFail());
    }

    public function post(string $slug)
    {
        return $this->renderArticle(Post::published()->with('photo')->where('slug', $slug)->firstOrFail());
    }

    public function project(string $slug)
    {
        return $this->renderArticle(Project::with('photo')->where('slug', $slug)->firstOrFail());
    }

    public function contact()
    {
        return view('site.contact', ['faqs' => Faqs::latest()->limit(6)->get()]);
    }

    public function sendContact(Request $request)
    {
        $data = $request->validate([
            'website' => ['nullable', 'max:0'],
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:180'],
            'subject' => ['required', 'string', 'max:180'],
            'message' => ['required', 'string', 'min:10', 'max:4000'],
        ]);

        ContactMessage::create($data);

        return redirect()->route('contact')->with('success', 'Votre message a bien été transmis à l’équipe.');
    }

    public function language(string $lang)
    {
        abort_unless(Language::where('code', $lang)->exists(), 404);
        session(['lang' => $lang]);

        return redirect()->route('home');
    }

    private function renderArticle($entry)
    {
        return view('site.article', ['entry' => $entry]);
    }
}
