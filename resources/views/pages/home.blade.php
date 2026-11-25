@extends('layouts.app')

@section('title', 'FlueTrail Chimney Care')
@section('meta_description', 'Asheville chimney sweeping, Level 1 & 2 inspections, relining, caps, and masonry repair for Blue Ridge homes.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <div class="eyebrow" style="color:var(--ember);margin-bottom:.6rem;">Asheville · Blue Ridge</div>
        <h1>FlueTrail Chimney Care</h1>
        <p>Safe flues, clean hearths, and documented inspections — the mountain-home chimney crew that shows up with cameras, brushes, and a written report.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Book a sweep</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Explore services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services we perform</h2>
        <p class="lede">From annual creosote removal to stainless relining and tuckpointing above the roof line — every job is logged in our ERP.</p>
        <div class="grid-3">
            @foreach([
                ['chimney-sweeping','Chimney Sweeping','Creosote removal and flue brushing with a service report.','https://images.unsplash.com/photo-1513694203232-719a280e022f?auto=format&fit=crop&w=1200&q=80'],
                ['chimney-inspection','Camera Inspections','Level 1 & Level 2 scoping before sales or storms.','https://images.unsplash.com/photo-1464146072230-91cabc968266?auto=format&fit=crop&w=1200&q=80'],
                ['chimney-relining','Stainless Relining','Liners sized for draft at Blue Ridge elevations.','https://images.unsplash.com/photo-1542719514-5374b3e16cf6?auto=format&fit=crop&w=1200&q=80'],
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
        <h2>Why FlueTrail</h2>
        <p class="lede">A Western North Carolina team that treats creosote stages, draft physics, and roof-line masonry as one system — not three separate vendors.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Documented creosote stages</h3>
                <p>Every sweep notes Stage 1–3 deposits so you know when brushing is enough and when advanced cleaning is safer.</p>
            </div>
            <div class="panel">
                <h3>Camera-first inspections</h3>
                <p>Level 2 video scoping for home sales, storm damage, and appliance changes across Buncombe County.</p>
            </div>
            <div class="panel">
                <h3>ERP-run crews</h3>
                <p>Jobs, inventory, appointments, and invoices live in one stack — fewer missed seasonal bookings.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the FlueTrail ERP used to schedule sweeps, track liner SKUs, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>22</strong> Active jobs</div>
                    <div class="metric"><strong>$68k</strong> Pipeline</div>
                    <div class="metric"><strong>16</strong> Sweep visits</div>
                </div>
                <div class="bars">
                    <span style="height:40%"></span><span style="height:65%"></span><span style="height:50%"></span>
                    <span style="height:80%"></span><span style="height:55%"></span><span style="height:90%"></span>
                    <span style="height:70%"></span>
                </div>
            </div>
            <div>
                <h3 style="font-family:var(--font-display);margin-top:0">Live modules</h3>
                <ul style="line-height:1.9;padding-left:1.1rem;color:rgba(255,255,255,.86)">
                    <li>Customers & contact inbox</li>
                    <li>Jobs / chimney projects</li>
                    <li>Parts & liner inventory</li>
                    <li>Invoices & payments</li>
                    <li>AI Studio content tools</li>
                </ul>
                <a class="btn btn-primary" href="/admin" style="margin-top:1rem">Open admin login</a>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>From the journal</h2>
        <p class="lede">Practical notes on safer wood burning and mountain flues.</p>
        <div class="grid-3">
            @forelse($posts as $post)
                <a class="panel" href="{{ route('blog.show', $post->slug) }}" style="display:block;overflow:hidden;padding:0">
                    <img src="{{ $post->cover_image }}" alt="{{ $post->title }}" style="width:100%;aspect-ratio:16/10;object-fit:cover">
                    <div style="padding:1.1rem 1.2rem 1.3rem">
                        <h3 style="margin:0 0 .4rem;font-family:var(--font-display);font-size:1.15rem">{{ $post->title }}</h3>
                        <p style="margin:0;color:var(--steel);font-size:.95rem">{{ $post->excerpt }}</p>
                    </div>
                </a>
            @empty
                <p>Journal posts appear after seeding.</p>
            @endforelse
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap panel" style="text-align:center;background:linear-gradient(145deg,#d8ebe2,#eef3f6 45%,#ffe8de)">
        <h2 style="margin-top:0">Ready for a safer burn season?</h2>
        <p class="lede" style="margin-inline:auto">Book a sweep or Level 2 inspection. We’ll bring ladders, cameras, and a clear written report.</p>
        <a class="btn btn-primary" href="{{ route('contact') }}">Contact FlueTrail</a>
    </div>
</section>
@endsection
