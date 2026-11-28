@extends('layouts.app')
@section('title', 'Project Controls Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Keelstone supports Greater Boston owners with representative services, schedule controls, risk facilitation, PMO design, and procurement advisory.</p>
        <div class="grid-3">
            @foreach([
                ['owners-representative-services','Owner’s Representative Services','https://images.unsplash.com/photo-1541888946425-d81bb19240f5?auto=format&fit=crop&w=1200&q=80'],
                ['capital-project-controls-reporting','Capital Project Controls & Reporting','https://images.unsplash.com/photo-1460925895917-afdab827c52f?auto=format&fit=crop&w=1200&q=80'],
                ['cpm-schedule-development-updates','CPM Schedule Development & Updates','https://images.unsplash.com/photo-1551288049-bebda4e38f71?auto=format&fit=crop&w=1200&q=80'],
                ['risk-issue-management-workshops','Risk & Issue Management Workshops','https://images.unsplash.com/photo-1522071820081-009f0129c71c?auto=format&fit=crop&w=1200&q=80'],
                ['pmo-setup-playbook-design','PMO Setup & Playbook Design','https://images.unsplash.com/photo-1556761174-b413da4baf72?auto=format&fit=crop&w=1200&q=80'],
                ['bid-procurement-advisory','Bid & Procurement Advisory','https://images.unsplash.com/photo-1454165804604-c03d57bc13b9?auto=format&fit=crop&w=1200&q=80'],
            ] as [$slug,$title,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad"><h3>{{ $title }}</h3></div>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection