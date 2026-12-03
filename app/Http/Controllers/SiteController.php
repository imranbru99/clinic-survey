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
                'title' => 'Clinic Survey',
                'category' => 'Healthcare',
                'blurb' => 'Chart, Clinician, Fee, Due, Priority, Balance',
                'body' => 'Pioneerandco records Clinic Survey for Clinic Survey in Manila.',
                'image' => '',
            ],
            'party' => [
                'title' => 'Accounts · Clinic Survey',
                'category' => 'Healthcare',
                'blurb' => 'Patient, Chart, Visits, Next visit, Open balance, Due',
                'body' => 'Pioneerandco records Accounts · Clinic Survey for Clinic Survey in Manila.',
                'image' => '',
            ],
            'cash' => [
                'title' => 'Money · Pioneerandco',
                'category' => 'Healthcare',
                'blurb' => 'Reference, Currency, Issued, Net, Method, Money state',
                'body' => 'Pioneerandco records Money · Pioneerandco for Clinic Survey in Manila.',
                'image' => '',
            ],
            'crew' => [
                'title' => 'Crew · Manila',
                'category' => 'Healthcare',
                'blurb' => 'Phone, Review, Overtime ok, Badge, Emergency contact, Shift',
                'body' => 'Pioneerandco records Crew · Manila for Clinic Survey in Manila.',
                'image' => '',
            ],
            'supply' => [
                'title' => 'Suppliers · Clinic Survey',
                'category' => 'Healthcare',
                'blurb' => 'Supplier SKU, Lead days, Preferred, Minimum order, Supply note, Tax number',
                'body' => 'Pioneerandco records Suppliers · Clinic Survey for Clinic Survey in Manila.',
                'image' => '',
            ],
            'diary' => [
                'title' => 'Diary · Pioneerandco',
                'category' => 'Healthcare',
                'blurb' => 'File reference, Minutes, Next step, Time, Closed, What happened',
                'body' => 'Pioneerandco records Diary · Pioneerandco for Clinic Survey in Manila.',
                'image' => '',
            ],
        ];
    }
}
