<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Models\KnowledgeArticle;
use App\Models\Post;
use App\Services\AiService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SiteController extends Controller
{
    public function home(): View
    {
        $posts = Post::query()->where('is_published', true)->latest('published_at')->take(3)->get();

        return view('pages.home', compact('posts'));
    }

    public function services(): View
    {
        return view('pages.services');
    }

    public function serviceShow(string $slug): View
    {
        $services = $this->serviceCatalog();
        abort_unless(isset($services[$slug]), 404);

        return view('services.show', [
            'slug' => $slug,
            'service' => $services[$slug],
            'services' => $services,
        ]);
    }

    public function about(): View
    {
        return view('pages.about');
    }

    public function contact(): View
    {
        return view('pages.contact');
    }

    public function contactStore(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:180'],
            'phone' => ['nullable', 'string', 'max:40'],
            'subject' => ['nullable', 'string', 'max:180'],
            'message' => ['required', 'string', 'max:5000'],
        ]);

        ContactMessage::query()->create($data);

        return back()->with('success', 'Thanks! Corrugear will follow up within one business day.');
    }

    public function blog(): View
    {
        $posts = Post::query()->where('is_published', true)->latest('published_at')->paginate(9);

        return view('blog.index', compact('posts'));
    }

    public function blogShow(string $slug): View
    {
        $post = Post::query()->where('slug', $slug)->where('is_published', true)->firstOrFail();

        return view('blog.show', compact('post'));
    }

    public function knowledge(): View
    {
        $articles = KnowledgeArticle::query()->where('is_published', true)->orderBy('category')->orderBy('title')->get()->groupBy('category');

        return view('kb.index', compact('articles'));
    }

    public function knowledgeShow(string $slug): View
    {
        $article = KnowledgeArticle::query()->where('slug', $slug)->where('is_published', true)->firstOrFail();

        return view('kb.show', compact('article'));
    }

    public function chat(Request $request, AiService $ai)
    {
        $data = $request->validate([
            'message' => ['required', 'string', 'max:2000'],
            'session_id' => ['nullable', 'string', 'max:80'],
        ]);

        $result = $ai->chat($data['message'], $data['session_id'] ?? null);

        return response()->json($result);
    }

    /** @return array<string, array<string, string>> */
    protected function serviceCatalog(): array
    {
        return [
            'custom-rsc-boxes' => [
                'title' => 'Custom RSC Boxes',
                'summary' => 'Regular slotted cartons scored to your product footprint.',
                'body' => 'Corrugear quotes board grade and flute, cuts samples, then runs production with lot notes.',
                'image' => 'https://images.unsplash.com/photo-1604719312566-8912e9227c6a?auto=format&fit=crop&w=1600&q=80',
            ],
            'die-cut-mailers' => [
                'title' => 'Die-Cut Mailers',
                'summary' => 'E-commerce mailers with tuck flaps and branded panels.',
                'body' => 'Mailer jobs include die notes and print registration checks.',
                'image' => 'https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?auto=format&fit=crop&w=1600&q=80',
            ],
            'protective-inserts' => [
                'title' => 'Protective Inserts',
                'summary' => 'Corrugated or foam inserts that lock products in transit.',
                'body' => 'Insert designs are sampled against drop-test feedback from buyers.',
                'image' => 'https://images.unsplash.com/photo-1566576721346-d4a3b4eaeb55?auto=format&fit=crop&w=1600&q=80',
            ],
            'short-run-cartons' => [
                'title' => 'Short-Run Cartons',
                'summary' => 'Small lots for launches and seasonal SKUs.',
                'body' => 'Short runs reuse proven dies when possible to keep lead times honest.',
                'image' => 'https://images.unsplash.com/photo-1553413077-190dd305871c?auto=format&fit=crop&w=1600&q=80',
            ],
            'print-brand-panels' => [
                'title' => 'Print & Brand Panels',
                'summary' => 'Flexo or digital brand panels on kraft or white board.',
                'body' => 'Print packages log ink lots and color targets on the job.',
                'image' => 'https://images.unsplash.com/photo-1578575437130-527eed3abbec?auto=format&fit=crop&w=1600&q=80',
            ],
            'pallet-ready-packs' => [
                'title' => 'Pallet-Ready Packs',
                'summary' => 'Bundled cartons staged for warehouse racking.',
                'body' => 'Pallet configs include count, wrap, and label placement notes.',
                'image' => 'https://images.unsplash.com/photo-1494412574643-ff11b5a2ecb4?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
