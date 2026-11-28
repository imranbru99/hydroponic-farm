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

        return back()->with('success', 'Thanks! Clearflow will follow up within one business day.');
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
            'nft-lettuce' => [
                'title' => 'NFT Lettuce Cycle',
                'summary' => 'Butter and romaine heads on recirculating NFT channels.',
                'body' => 'Clearflow seeds density against standing orders and logs EC/pH so harvest texture stays consistent.',
                'image' => 'https://images.unsplash.com/photo-1530836369250-ef72a3f5cda8?auto=format&fit=crop&w=1600&q=80',
            ],
            'dwc-herbs' => [
                'title' => 'DWC Herb Cycle',
                'summary' => 'Basil and specialty herbs on deep-water culture rafts.',
                'body' => 'Herb cycles include cut windows for garnish programs that cannot wait on field weather.',
                'image' => 'https://images.unsplash.com/photo-1416879595882-3373a0480b5b?auto=format&fit=crop&w=1600&q=80',
            ],
            'grocery-cases' => [
                'title' => 'Grocery Case Pack',
                'summary' => 'Retail-ready cases with lot codes for Front Range stores.',
                'body' => 'Cases pull from harvest holds so school and restaurant accounts are not oversold.',
                'image' => 'https://images.unsplash.com/photo-1466692476866-aef1dfb1e735?auto=format&fit=crop&w=1600&q=80',
            ],
            'school-contract' => [
                'title' => 'School Contract',
                'summary' => 'Weekly leaf contracts sized for cafeteria prep calendars.',
                'body' => 'School jobs include delivery windows and invoice milestones tracked in the ERP.',
                'image' => 'https://images.unsplash.com/photo-1591857177580-dc82b9ac4e1e?auto=format&fit=crop&w=1600&q=80',
            ],
            'nutrient-service' => [
                'title' => 'Nutrient Service Day',
                'summary' => 'Reservoir checks, calibrations, and kit restocks for partner rooms.',
                'body' => 'Service days document EC/pH and kit usage so partner growers keep lines stable.',
                'image' => 'https://images.unsplash.com/photo-1585320806297-9794b3e4eeae?auto=format&fit=crop&w=1600&q=80',
            ],
            'system-consult' => [
                'title' => 'System Consult',
                'summary' => 'NFT/DWC layout advice for small commercial rooms.',
                'body' => 'Consults cover channel spacing, reservoir sizing, and harvest labor assumptions before you buy hardware.',
                'image' => 'https://images.unsplash.com/photo-1464226184884-fa280b87c399?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
