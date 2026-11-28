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

        return back()->with('success', 'Thanks! Bondhaven will follow up as soon as possible.');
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
            'felony-bond' => [
                'title' => 'Felony Bond',
                'summary' => 'Licensed posting for felony cases with premium and collateral notes.',
                'body' => 'Bondhaven walks families through premium percentages, collateral options, and release timing before paperwork is signed.',
                'image' => 'https://images.unsplash.com/photo-1589829545856-d10d557cf95f?auto=format&fit=crop&w=1600&q=80',
            ],
            'misdemeanor-bond' => [
                'title' => 'Misdemeanor Bond',
                'summary' => 'Faster intake for misdemeanor cases with clear payment terms.',
                'body' => 'Misdemeanor bonds include court-date reminders and payment receipts stored on the case file.',
                'image' => 'https://images.unsplash.com/photo-1450101499163-c8848c66ca85?auto=format&fit=crop&w=1600&q=80',
            ],
            'collateral-intake' => [
                'title' => 'Collateral Intake',
                'summary' => 'Photo-logged property, titles, and jewelry held as collateral.',
                'body' => 'Collateral intakes photograph items, log storage bins, and note return conditions when the case closes.',
                'image' => 'https://images.unsplash.com/photo-1505664194779-8beaceb93744?auto=format&fit=crop&w=1600&q=80',
            ],
            'immigration-bond-assist' => [
                'title' => 'Immigration Bond Assist',
                'summary' => 'Coordination support for immigration-related bond paperwork.',
                'body' => 'We help families assemble documents and schedule follow-ups — never legal advice substitutes.',
                'image' => 'https://images.unsplash.com/photo-1521791136064-7986c2920216?auto=format&fit=crop&w=1600&q=80',
            ],
            'payment-plan-bond' => [
                'title' => 'Payment Plan Bond',
                'summary' => 'Structured premium payments with written schedules.',
                'body' => 'Payment plans invoice installments and flag missed dates before court risk grows.',
                'image' => 'https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?auto=format&fit=crop&w=1600&q=80',
            ],
            'court-date-check-in' => [
                'title' => 'Court Date Check-In',
                'summary' => 'Reminder calls and appearance confirmations for bonded clients.',
                'body' => 'Check-ins log contact attempts and appearance status so the office can act early.',
                'image' => 'https://images.unsplash.com/photo-1436450412740-6b98866ca484?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
