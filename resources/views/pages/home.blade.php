@extends('layouts.app')

@section('title', 'Corrugear Packaging')
@section('meta_description', 'Milwaukee packaging plant for custom RSC boxes, die-cut mailers, and protective inserts — flute, ink, and pallet counts live on one ops record from sample to ship.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Corrugear<br>Packaging</h1>
        <p>Milwaukee packaging plant for custom RSC boxes, die-cut mailers, and protective inserts — flute, ink, and pallet counts live on one ops record from sample to ship.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Request packaging samples</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">View packaging lines</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Corrugear manufactures custom RSC boxes, die-cut mailers, foam/paper inserts, short-run cartons, print & brand panels, and fulfillment-ready pallet packs across Southeast Wisconsin.</p>
        <div class="grid-3">
            @foreach([
                ['custom-rsc-boxes','Custom RSC Boxes','Scored samples before bulk board runs.','https://images.unsplash.com/photo-1604719312566-8912e9227c6a?auto=format&fit=crop&w=1600&q=80'],
                ['die-cut-mailers','Die-Cut Mailers','E-commerce packs with brand panels.','https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?auto=format&fit=crop&w=1600&q=80'],
                ['protective-inserts','Protective Inserts','Transit locks matched to your SKU.','https://images.unsplash.com/photo-1566576721346-d4a3b4eaeb55?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why SE Wisconsin ships with Corrugear</h2>
        <p class="lede">Converters who treat board grade, print plates, and pallet configs as one system — not three spreadsheets.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Samples before bulk</h3>
                <p>Scored samples get signed off before the plant commits full sheets.</p>
            </div>
            <div class="panel">
                <h3>Board & ink logged</h3>
                <p>Flute, liner, and ink lots stay attached to the job for QC.</p>
            </div>
            <div class="panel">
                <h3>ERP-run production</h3>
                <p>Quotes, inventory, and invoices share one timeline for buyers.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Corrugear ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>14</strong> Open cartons</div>
                    <div class="metric"><strong>$310k</strong> Pack pipeline</div>
                    <div class="metric"><strong>28</strong> Board SKUs</div>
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
