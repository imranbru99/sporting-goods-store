@extends('layouts.app')

@section('title', 'Fieldmark Athletics')
@section('meta_description', 'Minneapolis sporting goods with team fitting notes, special-order tracking, and floor stock that matches real seasons — not empty endcaps at tip-off.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Fieldmark<br>Athletics</h1>
        <p>Minneapolis sporting goods with team fitting notes, special-order tracking, and floor stock that matches real seasons — not empty endcaps at tip-off.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Shop team gear</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Browse store services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Fieldmark handles team uniforms, training equipment, racket & ball sports, athletic footwear fittings, special orders, and school/club package quotes for Twin Cities athletes and coaches.</p>
        <div class="grid-3">
            @foreach([
                ['team-uniforms','Team Uniforms','Roster-ready kits with size memory.','https://images.unsplash.com/photo-1461896836934-ffe607ba6851?auto=format&fit=crop&w=1600&q=80'],
                ['training-equipment','Training Equipment','Club staples that stay in stock.','https://images.unsplash.com/photo-1517649763962-0c623066027c?auto=format&fit=crop&w=1600&q=80'],
                ['athletic-footwear-fit','Athletic Footwear Fit','Sport-specific fittings with notes.','https://images.unsplash.com/photo-1579952363873-27f3bade9f55?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Twin Cities teams shop Fieldmark</h2>
        <p class="lede">Retailers who treat sizing, league rules, and restocks as craft — tracked from fitting to invoice.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Team fitting memory</h3>
                <p>Roster sizes and jersey notes stay on the customer record for reorder season.</p>
            </div>
            <div class="panel">
                <h3>In-stock honesty</h3>
                <p>Floor counts sync to Filament so coaches hear what is actually available.</p>
            </div>
            <div class="panel">
                <h3>ERP-run floor</h3>
                <p>Special orders, invoices, and pickup appointments live in one ops stack.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Fieldmark ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>86</strong> Open orders</div>
                    <div class="metric"><strong>$142k</strong> Month retail</div>
                    <div class="metric"><strong>1.2k</strong> Active SKUs</div>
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
