@extends('layouts.app')

@section('title', 'Floorrhythm Studio Hall')
@section('meta_description', 'Nashville dance halls with sprung floors, hourly rentals, and rehearsal blocks — rooms, sound, and invoices tracked in one ERP.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Floorrhythm<br>Studio Hall</h1>
        <p>Nashville dance halls with sprung floors, hourly rentals, and rehearsal blocks — rooms, sound, and invoices tracked in one ERP.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Reserve studio hours</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Browse hall packages</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Floorrhythm offers hourly studio rentals, full-hall buyouts, rehearsal blocks, workshop hosting, AV kits, and mirror-room setups across Nashville.</p>
        <div class="grid-3">
            @foreach([
                ['hourly-studio-rental','Hourly Studio Rental','Sprung floors by the hour.','https://images.unsplash.com/photo-1508700929628-666bc0868219?auto=format&fit=crop&w=1600&q=80'],
                ['rehearsal-block','Rehearsal Block','Multi-hour holds for casts.','https://images.unsplash.com/photo-1504609773096-104ff2c73ba4?auto=format&fit=crop&w=1600&q=80'],
                ['workshop-hosting','Workshop Hosting','Rooms + AV for teachers.','https://images.unsplash.com/photo-1524594152303-9fd13543fe6e?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Nashville books Floorrhythm</h2>
        <p class="lede">A hall that treats room calendars, sound checks, and mirror setups as one system — not a text thread that loses the hold.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Rooms with published floors</h3>
                <p>Sprung vs hard-floor notes stay on the booking.</p>
            </div>
            <div class="panel">
                <h3>Rehearsals without double-holds</h3>
                <p>Calendar locks keep rival companies off your hour.</p>
            </div>
            <div class="panel">
                <h3>ERP-run workshops</h3>
                <p>Invoices, AV kits, and cleaning fees share one job.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Floorrhythm ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>142</strong> Hours booked</div>
                    <div class="metric"><strong>$27k</strong> Rental MRR</div>
                    <div class="metric"><strong>11</strong> Workshops month</div>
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
