@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Clearflow runs NFT lettuce, DWC herbs, grocery cases, school contracts, nutrient service days, and system consults across the Denver Front Range.</p>
        <div class="grid-3">
            @foreach([
                ['nft-lettuce','NFT Lettuce Cycle','https://images.unsplash.com/photo-1530836369250-ef72a3f5cda8?auto=format&fit=crop&w=1600&q=80'],
                ['dwc-herbs','DWC Herb Cycle','https://images.unsplash.com/photo-1416879595882-3373a0480b5b?auto=format&fit=crop&w=1600&q=80'],
                ['grocery-cases','Grocery Case Pack','https://images.unsplash.com/photo-1466692476866-aef1dfb1e735?auto=format&fit=crop&w=1600&q=80'],
                ['school-contract','School Contract','https://images.unsplash.com/photo-1591857177580-dc82b9ac4e1e?auto=format&fit=crop&w=1600&q=80'],
                ['nutrient-service','Nutrient Service Day','https://images.unsplash.com/photo-1585320806297-9794b3e4eeae?auto=format&fit=crop&w=1600&q=80'],
                ['system-consult','System Consult','https://images.unsplash.com/photo-1464226184884-fa280b87c399?auto=format&fit=crop&w=1600&q=80'],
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
