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

        return back()->with('success', 'Thanks! Keelstone Project Controls will follow up within one business day.');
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
            'owners-representative-services' => [
                'title' => 'Owner’s Representative Services',
                'summary' => 'Independent advocacy on schedule, budget, and quality for Boston-area capital owners.',
                'body' => 'Keelstone embeds as your owner’s rep on healthcare, life science, higher-ed, and municipal capital projects. We attend OAC meetings, validate pay apps, track contractor performance, and keep leadership aligned on scope, change orders, and milestone decisions — without replacing your in-house team.',
                'image' => 'https://images.unsplash.com/photo-1541888946425-d81bb19240f5?auto=format&fit=crop&w=1600&q=80',
            ],
            'capital-project-controls-reporting' => [
                'title' => 'Capital Project Controls & Reporting',
                'summary' => 'Monthly dashboards, earned value snapshots, and board-ready status packs.',
                'body' => 'We normalize cost and schedule data from contractors and design partners into a single controls package: variance narratives, look-ahead milestones, contingency tracking, and trend lines owners can trust in steering committee reviews.',
                'image' => 'https://images.unsplash.com/photo-1460925895917-afdab827c52f?auto=format&fit=crop&w=1600&q=80',
            ],
            'cpm-schedule-development-updates' => [
                'title' => 'CPM Schedule Development & Updates',
                'summary' => 'Primavera or P6-ready logic, baseline reviews, and biweekly schedule maintenance.',
                'body' => 'Whether you are standing up a new baseline or repairing a fragile update cycle, Keelstone builds defensible CPM logic, flags critical path drift, and documents delay narratives tied to meeting minutes and RFIs — so claims conversations start from facts, not spreadsheets.',
                'image' => 'https://images.unsplash.com/photo-1551288049-bebda4e38f71?auto=format&fit=crop&w=1600&q=80',
            ],
            'risk-issue-management-workshops' => [
                'title' => 'Risk & Issue Management Workshops',
                'summary' => 'Facilitated risk registers, issue triage, and response planning with field and design teams.',
                'body' => 'We run half-day and full-day workshops that get superintendents, designers, and owner reps on the same page. Outputs include ranked risk registers, issue logs with owners and due dates, and mitigation plans your PMO can sustain after we roll off.',
                'image' => 'https://images.unsplash.com/photo-1522071820081-009f0129c71c?auto=format&fit=crop&w=1600&q=80',
            ],
            'pmo-setup-playbook-design' => [
                'title' => 'PMO Setup & Playbook Design',
                'summary' => 'Templates, meeting cadences, and governance for growing owner-side PM teams.',
                'body' => 'Opening a new capital program or refreshing a tired PMO? Keelstone designs stage-gate checklists, report templates, RACI charts, and onboarding playbooks sized for Massachusetts owners who need consistency across multiple concurrent jobs.',
                'image' => 'https://images.unsplash.com/photo-1556761174-b413da4baf72?auto=format&fit=crop&w=1600&q=80',
            ],
            'bid-procurement-advisory' => [
                'title' => 'Bid & Procurement Advisory',
                'summary' => 'Pre-bid meetings, leveling support, and contract packaging for fair procurements.',
                'body' => 'We help owners write clear bid instructions, run structured pre-bid Q&A, tabulate alternates, and document award recommendations. The goal is transparent procurement that survives audit — and contracts that reflect real site constraints.',
                'image' => 'https://images.unsplash.com/photo-1454165804604-c03d57bc13b9?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}