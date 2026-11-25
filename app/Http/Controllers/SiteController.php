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
        return view('pages.services', ['services' => $this->serviceCatalog()]);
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

        return back()->with('success', 'Thanks! FlueTrail Chimney Care will follow up within one business day.');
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
            'chimney-sweeping' => [
                'title' => 'Chimney Sweeping & Cleaning',
                'summary' => 'Creosote removal, flue brushing, and smoke-chamber cleaning for wood and gas systems.',
                'body' => 'Blue Ridge winters build glaze fast. FlueTrail technicians brush the flue, vacuum the firebox, and document Stage 1–3 creosote so you know when a sweep alone is enough — and when a more advanced clean is safer. We protect floors, seal the firebox during work, and leave a written service report.',
                'image' => 'https://images.unsplash.com/photo-1513694203232-719a280e022f?auto=format&fit=crop&w=1600&q=80',
            ],
            'chimney-inspection' => [
                'title' => 'Chimney Inspections',
                'summary' => 'Level 1 & Level 2 visual and camera inspections before transfers, storms, or new inserts.',
                'body' => 'A proper inspection catches cracked flue tiles, missing mortar joints, and blocked caps before they become fire hazards. Level 1 covers routine annual checks; Level 2 adds camera scoping and is recommended after chimney fires, weather damage, or real-estate transactions across Asheville and surrounding counties.',
                'image' => 'https://images.unsplash.com/photo-1464146072230-91cabc968266?auto=format&fit=crop&w=1600&q=80',
            ],
            'chimney-relining' => [
                'title' => 'Chimney Relining',
                'summary' => 'Stainless flexible and rigid liners sized for your appliance draft.',
                'body' => 'Damaged clay tiles and oversized flues waste heat and invite carbon monoxide risk. We size stainless liners to your stove or fireplace, install insulated wraps where required, and reconnect dampers so draft stays strong through mountain elevation changes.',
                'image' => 'https://images.unsplash.com/photo-1542719514-5374b3e16cf6?auto=format&fit=crop&w=1600&q=80',
            ],
            'cap-damper-repair' => [
                'title' => 'Caps, Crowns & Dampers',
                'summary' => 'Rain caps, animal guards, crown sealing, and damper rebuilds.',
                'body' => 'A missing cap invites water, raccoons, and nesting birds. We fabricate or fit stainless caps, rebuild crumbling crowns with waterproof mortar, and restore or replace dampers so rooms stop smelling like last winter’s ash.',
                'image' => 'https://images.unsplash.com/photo-1572120360610-d971b9d7767c?auto=format&fit=crop&w=1600&q=80',
            ],
            'fireplace-service' => [
                'title' => 'Fireplace & Insert Service',
                'summary' => 'Wood, gas, and pellet fireplace cleaning plus insert swap support.',
                'body' => 'From open hearths in historic Biltmore-area homes to modern inserts, we clean glass, check gaskets, verify clearances, and coordinate liner work when you upgrade appliances. Gas logs get burner and vent checks; wood systems get full creosote documentation.',
                'image' => 'https://images.unsplash.com/photo-1600047509807-ba8f99d36b0a?auto=format&fit=crop&w=1600&q=80',
            ],
            'masonry-repair' => [
                'title' => 'Masonry & Tuckpointing',
                'summary' => 'Repointing, flashing, and structural chimney rebuilds above the roof line.',
                'body' => 'Freeze-thaw cycles crack joints on Blue Ridge stacks. Our masonry crews tuckpoint, replace spalled brick, reseal flashing at the roof intersection, and rebuild freestanding tops so water stops migrating into living spaces.',
                'image' => 'https://images.unsplash.com/photo-1558618666-fcd25c85f82e?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
