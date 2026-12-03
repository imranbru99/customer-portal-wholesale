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

        return back()->with('success', 'Thanks! Slatepeak will follow up within one business day.');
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
            'record' => [
                'title' => 'Customer Portal Wholesale',
                'category' => 'Wholesale',
                'blurb' => 'Order number, Account, Priority, Tax, Balance, Renewal',
                'body' => 'Umberbarn records Customer Portal Wholesale for Customer Portal Wholesale in Berlin.',
                'image' => '',
            ],
            'party' => [
                'title' => 'Accounts · Customer Portal Wholesale',
                'category' => 'Wholesale',
                'blurb' => 'Account, Contact, Channel, Quantity, Amount, Handler',
                'body' => 'Umberbarn records Accounts · Customer Portal Wholesale for Customer Portal Wholesale in Berlin.',
                'image' => '',
            ],
            'cash' => [
                'title' => 'Money · Umberbarn',
                'category' => 'Wholesale',
                'blurb' => 'Currency, Approved, Issued, Net, Money state, Receipt sent',
                'body' => 'Umberbarn records Money · Umberbarn for Customer Portal Wholesale in Berlin.',
                'image' => '',
            ],
            'crew' => [
                'title' => 'Crew · Berlin',
                'category' => 'Wholesale',
                'blurb' => 'Station, Skill, Crew note, Shift, Hired, Active',
                'body' => 'Umberbarn records Crew · Berlin for Customer Portal Wholesale in Berlin.',
                'image' => '',
            ],
            'supply' => [
                'title' => 'Suppliers · Customer Portal Wholesale',
                'category' => 'Wholesale',
                'blurb' => 'Supplier SKU, Next delivery, Preferred, Supplier contact, Contract until, Supply note',
                'body' => 'Umberbarn records Suppliers · Customer Portal Wholesale for Customer Portal Wholesale in Berlin.',
                'image' => '',
            ],
            'diary' => [
                'title' => 'Diary · Umberbarn',
                'category' => 'Wholesale',
                'blurb' => 'Witness, Visible to the team, Extra note, Time, What happened, Severity',
                'body' => 'Umberbarn records Diary · Umberbarn for Customer Portal Wholesale in Berlin.',
                'image' => '',
            ],
        ];
    }
}
