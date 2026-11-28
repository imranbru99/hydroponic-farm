@extends('layouts.app')

@section('title', 'Clearflow Hydro')
@section('meta_description', 'Hydroponic leafy greens on NFT and DWC lines for Denver kitchens — EC, pH, and harvest windows tracked from channel to delivery tote.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Clearflow<br>Hydro</h1>
        <p>Hydroponic leafy greens on NFT and DWC lines for Denver kitchens — EC, pH, and harvest windows tracked from channel to delivery tote.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Request a produce quote</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">View hydro programs</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Clearflow runs NFT lettuce, DWC herbs, grocery cases, school contracts, nutrient service days, and system consults across the Denver Front Range.</p>
        <div class="grid-3">
            @foreach([
                ['nft-lettuce','NFT Lettuce Cycle','Butter and romaine on recirculating channels.','https://images.unsplash.com/photo-1530836369250-ef72a3f5cda8?auto=format&fit=crop&w=1600&q=80'],
                ['dwc-herbs','DWC Herb Cycle','Basil and garnish herbs on raft systems.','https://images.unsplash.com/photo-1416879595882-3373a0480b5b?auto=format&fit=crop&w=1600&q=80'],
                ['grocery-cases','Grocery Case Pack','Retail cases with lot codes for stores.','https://images.unsplash.com/photo-1466692476866-aef1dfb1e735?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Front Range buyers choose Clearflow</h2>
        <p class="lede">Stable EC/pH logs, predictable harvest days, and cases that match prep sheets — not limp greens after a long dryland truck run.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Channel-level QC</h3>
                <p>We log EC and pH by line so lettuce texture holds through lunch service.</p>
            </div>
            <div class="panel">
                <h3>Harvest calendar sync</h3>
                <p>Standing restaurant orders drive seeding density before channels fill.</p>
            </div>
            <div class="panel">
                <h3>ERP-run cases</h3>
                <p>Nutrient kits, totes, and invoices stay on one job record for staff and buyers.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Clearflow ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>18</strong> Active channels</div>
                    <div class="metric"><strong>$124k</strong> Pipeline</div>
                    <div class="metric"><strong>31</strong> Wholesale accounts</div>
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
