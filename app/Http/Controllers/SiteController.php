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

        return back()->with('success', 'Thanks! Fieldmark will follow up within one business day.');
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
            'team-uniforms' => [
                'title' => 'Team Uniforms',
                'summary' => 'Jersey and kit packages with roster size tracking.',
                'body' => 'Fieldmark builds uniform packages from league rules and saved roster notes — not last-minute guesses.',
                'image' => 'https://images.unsplash.com/photo-1461896836934-ffe607ba6851?auto=format&fit=crop&w=1600&q=80',
            ],
            'training-equipment' => [
                'title' => 'Training Equipment',
                'summary' => 'Cones, weights, nets, and gym staples for clubs.',
                'body' => 'We stock training gear coaches actually reorder, with floor counts that match the shelf.',
                'image' => 'https://images.unsplash.com/photo-1517649763962-0c623066027c?auto=format&fit=crop&w=1600&q=80',
            ],
            'athletic-footwear-fit' => [
                'title' => 'Athletic Footwear Fit',
                'summary' => 'Sport-specific shoe fitting with gait notes.',
                'body' => 'Fittings include sport and surface notes so the next pair starts from what worked.',
                'image' => 'https://images.unsplash.com/photo-1579952363873-27f3bade9f55?auto=format&fit=crop&w=1600&q=80',
            ],
            'racket-ball-sports' => [
                'title' => 'Racket & Ball Sports',
                'summary' => 'Tennis, pickleball, and court gear.',
                'body' => 'Demo strings and grip advice stay on the ticket for regulars.',
                'image' => 'https://images.unsplash.com/photo-1552674605-db6ffd4facb5?auto=format&fit=crop&w=1600&q=80',
            ],
            'special-order' => [
                'title' => 'Special Order',
                'summary' => 'Hard-to-find sizes and team colors on request.',
                'body' => 'Special orders track ETA and deposit so coaches know when gear lands.',
                'image' => 'https://images.unsplash.com/photo-1571019614242-c5c5dee9f50b?auto=format&fit=crop&w=1600&q=80',
            ],
            'club-package-quote' => [
                'title' => 'Club Package Quote',
                'summary' => 'Season packages for schools and clubs.',
                'body' => 'Quotes bundle uniforms, balls, and training SKUs with clear invoice lines.',
                'image' => 'https://images.unsplash.com/photo-1518611012118-696072aa579a?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
