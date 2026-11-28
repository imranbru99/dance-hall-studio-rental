@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Floorrhythm offers hourly studio rentals, full-hall buyouts, rehearsal blocks, workshop hosting, AV kits, and mirror-room setups across Nashville.</p>
        <div class="grid-3">
            @foreach([
                ['hourly-studio-rental','Hourly Studio Rental','https://images.unsplash.com/photo-1508700929628-666bc0868219?auto=format&fit=crop&w=1600&q=80'],
                ['full-hall-buyout','Full Hall Buyout','https://images.unsplash.com/photo-1504609773096-104ff2c73ba4?auto=format&fit=crop&w=1600&q=80'],
                ['rehearsal-block','Rehearsal Block','https://images.unsplash.com/photo-1524594152303-9fd13543fe6e?auto=format&fit=crop&w=1600&q=80'],
                ['workshop-hosting','Workshop Hosting','https://images.unsplash.com/photo-1518611012118-696072aa579a?auto=format&fit=crop&w=1600&q=80'],
                ['av-kit-add-on','AV Kit Add-On','https://images.unsplash.com/photo-1547153760-18fc86324424?auto=format&fit=crop&w=1600&q=80'],
                ['mirror-room-setup','Mirror Room Setup','https://images.unsplash.com/photo-1551288049-bebda4e38f71?auto=format&fit=crop&w=1600&q=80'],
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
