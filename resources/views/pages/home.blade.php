@extends('layouts.app')

@section('title', 'Keelstone Project Controls')
@section('meta_description', 'Owner’s representative services, CPM schedules, risk workshops, PMO advisory, and capital project controls for Austin / Central Texas owners by Keelstone Project Controls.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Keelstone<br>Project Controls</h1>
        <p>Independent project controls for capital owners — schedule discipline, transparent reporting, and field insight across Austin / Central Texas healthcare, life science, and civic builds.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Schedule a consultation</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">View advisory services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Advisory services</h2>
        <p class="lede">Owner’s rep, controls reporting, CPM maintenance, risk workshops, PMO playbooks, and procurement support — scoped for Massachusetts capital programs.</p>
        <div class="grid-3">
            @foreach([
                ['owners-representative-services','Owner’s Representative Services','Independent advocacy on budget, quality, and contractor performance.','https://images.unsplash.com/photo-1541888946425-d81bb19240f5?auto=format&fit=crop&w=1200&q=80'],
                ['capital-project-controls-reporting','Capital Project Controls & Reporting','Board-ready dashboards and earned value snapshots.','https://images.unsplash.com/photo-1460925895917-afdab827c52f?auto=format&fit=crop&w=1200&q=80'],
                ['cpm-schedule-development-updates','CPM Schedule Development & Updates','Baselines, biweekly updates, and defensible critical path narratives.','https://images.unsplash.com/photo-1551288049-bebda4e38f71?auto=format&fit=crop&w=1200&q=80'],
            ] as [$slug,$title,$blurb,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad">
                        <h3>{{ $title }}</h3>
                        <p>{{ $blurb }}</p>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Why Keelstone</h2>
        <p class="lede">Boston-area specialists who treat the schedule, risk register, and status pack as instruments of governance — not admin paperwork.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Owner-first counsel</h3>
                <p>We sit on your side of the table — reviewing submittals, COs, and pay apps with transparent recommendations.</p>
            </div>
            <div class="panel">
                <h3>Schedule truth</h3>
                <p>CPM logic tied to meeting minutes and RFIs so delay conversations start with documentation, not opinion.</p>
            </div>
            <div class="panel">
                <h3>ERP-backed delivery</h3>
                <p>Engagements, workshops, and report cycles run through one Filament ERP — invoices, schedules, and AI assist included.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Controls dashboard preview</h2>
        <p class="lede">A glimpse of the Keelstone ERP used to track capital jobs, workshop deliverables, retainers, and client reporting.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>9</strong> Active engagements</div>
                    <div class="metric"><strong>$2.4M</strong> Fee pipeline</div>
                    <div class="metric"><strong>14</strong> Open milestones</div>
                </div>
                <div class="bars">
                    <span style="height:40%"></span><span style="height:65%"></span><span style="height:50%"></span>
                    <span style="height:80%"></span><span style="height:55%"></span><span style="height:90%"></span>
                    <span style="height:70%"></span>
                </div>
            </div>
            <div>
                <h3 style="font-family:var(--font-display);margin-top:0;font-size:1.4rem;font-weight:800">Live modules</h3>
                <ul style="line-height:1.9;padding-left:1.1rem;color:rgba(255,255,255,.86)">
                    <li>Capital jobs & milestones</li>
                    <li>Retainer & workshop products</li>
                    <li>Invoices & payments</li>
                    <li>AI content + controls assist</li>
                </ul>
                <a class="btn btn-primary" style="margin-top:1rem" href="/admin">Open admin ERP</a>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>From the PMO desk</h2>
        <p class="lede">Field notes for owners, facility leaders, and capital program managers in Austin / Central Texas.</p>
        <div class="grid-3">
            @forelse($posts as $post)
                <a class="panel" href="{{ route('blog.show', $post->slug) }}">
                    <h3>{{ $post->title }}</h3>
                    <p>{{ $post->excerpt }}</p>
                </a>
            @empty
                <div class="panel"><p>Blog posts will appear after seeding.</p></div>
            @endforelse
        </div>
    </div>
</section>
@endsection