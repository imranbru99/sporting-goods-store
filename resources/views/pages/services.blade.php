@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Fieldmark handles team uniforms, training equipment, racket & ball sports, athletic footwear fittings, special orders, and school/club package quotes for Twin Cities athletes and coaches.</p>
        <div class="grid-3">
            @foreach([
                ['team-uniforms','Team Uniforms','https://images.unsplash.com/photo-1461896836934-ffe607ba6851?auto=format&fit=crop&w=1600&q=80'],
                ['training-equipment','Training Equipment','https://images.unsplash.com/photo-1517649763962-0c623066027c?auto=format&fit=crop&w=1600&q=80'],
                ['athletic-footwear-fit','Athletic Footwear Fit','https://images.unsplash.com/photo-1579952363873-27f3bade9f55?auto=format&fit=crop&w=1600&q=80'],
                ['racket-ball-sports','Racket & Ball Sports','https://images.unsplash.com/photo-1552674605-db6ffd4facb5?auto=format&fit=crop&w=1600&q=80'],
                ['special-order','Special Order','https://images.unsplash.com/photo-1571019614242-c5c5dee9f50b?auto=format&fit=crop&w=1600&q=80'],
                ['club-package-quote','Club Package Quote','https://images.unsplash.com/photo-1518611012118-696072aa579a?auto=format&fit=crop&w=1600&q=80'],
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
