@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Corrugear manufactures custom RSC boxes, die-cut mailers, foam/paper inserts, short-run cartons, print & brand panels, and fulfillment-ready pallet packs across Southeast Wisconsin.</p>
        <div class="grid-3">
            @foreach([
                ['custom-rsc-boxes','Custom RSC Boxes','https://images.unsplash.com/photo-1604719312566-8912e9227c6a?auto=format&fit=crop&w=1600&q=80'],
                ['die-cut-mailers','Die-Cut Mailers','https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?auto=format&fit=crop&w=1600&q=80'],
                ['protective-inserts','Protective Inserts','https://images.unsplash.com/photo-1566576721346-d4a3b4eaeb55?auto=format&fit=crop&w=1600&q=80'],
                ['short-run-cartons','Short-Run Cartons','https://images.unsplash.com/photo-1553413077-190dd305871c?auto=format&fit=crop&w=1600&q=80'],
                ['print-brand-panels','Print & Brand Panels','https://images.unsplash.com/photo-1578575437130-527eed3abbec?auto=format&fit=crop&w=1600&q=80'],
                ['pallet-ready-packs','Pallet-Ready Packs','https://images.unsplash.com/photo-1494412574643-ff11b5a2ecb4?auto=format&fit=crop&w=1600&q=80'],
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
