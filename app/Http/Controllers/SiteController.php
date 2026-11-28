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

        return back()->with('success', 'Thanks! Crossberth will follow up within one business day.');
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
            'sourcing-intros' => [
                'title' => 'Sourcing Intros',
                'summary' => 'Supplier shortlists with MOQ and lead-time notes.',
                'body' => 'Crossberth attaches factory capacity notes so quotes are not wishful thinking.',
                'image' => 'https://images.unsplash.com/photo-1494412574643-ff11b0a5c1c3?auto=format&fit=crop&w=1600&q=80',
            ],
            'landed-cost-quotes' => [
                'title' => 'Landed-Cost Quotes',
                'summary' => 'Freight, duties, and fees modeled before you book.',
                'body' => 'Quotes freeze assumptions so buyers see what changed if fuel or duties move.',
                'image' => 'https://images.unsplash.com/photo-1578574577315-52ac1753fb67?auto=format&fit=crop&w=1600&q=80',
            ],
            'ocean-booking' => [
                'title' => 'Ocean Booking Support',
                'summary' => 'Carrier options with sail windows and cutoffs.',
                'body' => 'Booking jobs track cutoffs so cargo does not miss the vessel.',
                'image' => 'https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?auto=format&fit=crop&w=1600&q=80',
            ],
            'customs-docs' => [
                'title' => 'Customs Document Packs',
                'summary' => 'Commercial invoice, packing list, and BOL checklist.',
                'body' => 'Doc packets stay versioned on the deal so exams do not scramble email.',
                'image' => 'https://images.unsplash.com/photo-1566576912321-d58ddd7a6088?auto=format&fit=crop&w=1600&q=80',
            ],
            'last-mile-handoff' => [
                'title' => 'Last-Mile Handoff',
                'summary' => 'Drayage and warehouse handoff with appointment notes.',
                'body' => 'We pass POD and appointment windows to domestic partners without losing the trail.',
                'image' => 'https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?auto=format&fit=crop&w=1600&q=80',
            ],
            'trade-finance' => [
                'title' => 'Trade Finance Coordination',
                'summary' => 'LC and payment milestone tracking with the buyer.',
                'body' => 'Finance notes live on the deal — not in a separate spreadsheet.',
                'image' => 'https://images.unsplash.com/photo-1551288049-bebda4e38f71?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
