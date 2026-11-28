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

        return back()->with('success', 'Thanks! Floorrhythm will follow up within one business day.');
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
            'hourly-studio-rental' => [
                'title' => 'Hourly Studio Rental',
                'summary' => 'Sprung-floor rooms by the hour with check-in.',
                'body' => 'Floorrhythm locks calendar hours and notes floor type on the booking.',
                'image' => 'https://images.unsplash.com/photo-1508700929628-666bc0868219?auto=format&fit=crop&w=1600&q=80',
            ],
            'full-hall-buyout' => [
                'title' => 'Full Hall Buyout',
                'summary' => 'Exclusive hall time for showcases and company runs.',
                'body' => 'Buyouts include cleaning windows so the next booking starts clean.',
                'image' => 'https://images.unsplash.com/photo-1504609773096-104ff2c73ba4?auto=format&fit=crop&w=1600&q=80',
            ],
            'rehearsal-block' => [
                'title' => 'Rehearsal Block',
                'summary' => 'Multi-hour holds for casts and choreographers.',
                'body' => 'Rehearsal blocks prevent mid-day interruptions with hard calendar locks.',
                'image' => 'https://images.unsplash.com/photo-1524594152303-9fd13543fe6e?auto=format&fit=crop&w=1600&q=80',
            ],
            'workshop-hosting' => [
                'title' => 'Workshop Hosting',
                'summary' => 'Public or private workshops with registration support.',
                'body' => 'Workshops invoice room, AV, and host fees as one job.',
                'image' => 'https://images.unsplash.com/photo-1518611012118-696072aa579a?auto=format&fit=crop&w=1600&q=80',
            ],
            'av-kit-add-on' => [
                'title' => 'AV Kit Add-On',
                'summary' => 'Speakers, mics, and playback for rehearsals.',
                'body' => 'AV kits pull from inventory so dead batteries show before call time.',
                'image' => 'https://images.unsplash.com/photo-1547153760-18fc86324424?auto=format&fit=crop&w=1600&q=80',
            ],
            'mirror-room-setup' => [
                'title' => 'Mirror Room Setup',
                'summary' => 'Portable mirrors and barre placement for technique classes.',
                'body' => 'Mirror setups document layout photos on the rental record.',
                'image' => 'https://images.unsplash.com/photo-1551288049-bebda4e38f71?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
