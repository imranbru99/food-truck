@extends('layouts.app')

@section('title', 'Torchlane Street Kitchen')
@section('meta_description', 'Portland street food with posted stop times, prep sheets that match the truck menu, and event bookings that know how many pans you actually need.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Torchlane<br>Street Kitchen</h1>
        <p>Portland street food with posted stop times, prep sheets that match the truck menu, and event bookings that know how many pans you actually need.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Book the truck</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">See today\'s menu</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Torchlane runs street service, private pop-ups, festival slots, and small-event catering for Portland clients who want clear menus and on-time truck arrival.</p>
        <div class="grid-3">
            @foreach([
                ['street-service','Street Service Shift','Posted stops with real arrival windows.','https://images.unsplash.com/photo-1565123409695-7b5ef63a2efb?auto=format&fit=crop&w=1600&q=80'],
                ['private-pop-up','Private Pop-Up','Closed truck for your guest list.','https://images.unsplash.com/photo-1551504734-5ee1c4a1479b?auto=format&fit=crop&w=1600&q=80'],
                ['small-event-catering','Small Event Catering','Truck menus scaled to headcount.','https://images.unsplash.com/photo-1466978913421-dad2ebd01d17?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Portland follows Torchlane</h2>
        <p class="lede">A food truck that treats routes, inventory, and event deposits like a real kitchen — tracked in one ops stack.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Honest stop times</h3>
                <p>Location posts include arrival windows so you are not guessing on Alberta.</p>
            </div>
            <div class="panel">
                <h3>Prep that matches sales</h3>
                <p>Par levels and event tickets pull from the same product catalog.</p>
            </div>
            <div class="panel">
                <h3>ERP on the road</h3>
                <p>Orders, deposits, and truck inventory live in Filament between stops.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Torchlane ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>18</strong> Open tickets</div>
                    <div class="metric"><strong>$41k</strong> Month sales</div>
                    <div class="metric"><strong>86</strong> SKU lines</div>
                </div>
                <div class="bars">
                    <span style="height:45%"></span><span style="height:70%"></span><span style="height:55%"></span>
                    <span style="height:85%"></span><span style="height:60%"></span><span style="height:92%"></span>
                    <span style="height:68%"></span>
                </div>
            </div>
            <div>
                <h3 style="font-family:var(--font-display);margin-top:0">Live modules</h3>
                <ul style="line-height:1.9;padding-left:1.1rem;color:rgba(255,255,255,.86)">
                    <li>Customers & jobs</li>
                    <li>Inventory / products</li>
                    <li>Invoices & payments</li>
                    <li>Appointments</li>
                    <li>AI Studio & chatbot logs</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>From the journal</h2>
        <p class="lede">Practical notes for customers and crews.</p>
        <div class="grid-3">
            @foreach($posts as $post)
                <a class="panel" href="{{ route('blog.show', $post->slug) }}">
                    <h3>{{ $post->title }}</h3>
                    <p>{{ $post->excerpt }}</p>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
