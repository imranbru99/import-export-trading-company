@extends('layouts.app')

@section('title', 'Crossberth Trading')
@section('meta_description', 'Long Beach import/export deals with container milestones, customs packets, and landed-cost math on one trade file — not a maze of email threads.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Crossberth<br>Trading</h1>
        <p>Long Beach import/export deals with container milestones, customs packets, and landed-cost math on one trade file — not a maze of email threads.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Request a trade consult</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Browse trading services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Crossberth handles sourcing intros, landed-cost quoting, ocean booking support, customs document packs, domestic last-mile handoff, and trade financing coordination for LA/Long Beach importers and exporters.</p>
        <div class="grid-3">
            @foreach([
                ['landed-cost-quotes','Landed-Cost Quotes','Duties and freight before you commit.','https://images.unsplash.com/photo-1494412574643-ff11b0a5c1c3?auto=format&fit=crop&w=1600&q=80'],
                ['customs-docs','Customs Docs','Versioned packets on the deal.','https://images.unsplash.com/photo-1578574577315-52ac1753fb67?auto=format&fit=crop&w=1600&q=80'],
                ['ocean-booking','Ocean Booking','Sail windows and cutoffs tracked.','https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why SoCal importers choose Crossberth</h2>
        <p class="lede">A trading desk that treats HS codes, vessel ETAs, and buyer payments as one deal record — not three folders that go missing before clearance.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Landed-cost quotes</h3>
                <p>Freight, duties, and fees sit on the offer before you commit.</p>
            </div>
            <div class="panel">
                <h3>Doc packets that travel</h3>
                <p>Commercial invoices, packing lists, and BOL notes share the job.</p>
            </div>
            <div class="panel">
                <h3>Container milestones</h3>
                <p>Sail, arrival, and exam holds update without a phone-tree chase.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Crossberth ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>27</strong> Open deals</div>
                    <div class="metric"><strong>$1.1M</strong> Pipeline</div>
                    <div class="metric"><strong>9</strong> Containers</div>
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
