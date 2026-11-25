@extends('layouts.app')

@section('title', 'About')

@section('content')
<section class="page-hero">
    <div class="wrap">
        <div class="eyebrow">About</div>
        <h1 style="font-family:var(--font-display);font-size:clamp(2rem,4vw,3.2rem);margin:.4rem 0 .75rem">Built for Blue Ridge flues</h1>
        <p class="lede" style="margin:0">FlueTrail Chimney Care is an Asheville chimney sweep and masonry team specializing in creosote removal, camera inspections, stainless relining, caps, and roof-line repairs for mountain homes.</p>
    </div>
</section>
<section class="section">
    <div class="wrap grid-2" style="align-items:center">
        <img src="https://images.unsplash.com/photo-1470246973918-29a932ac75c9?auto=format&fit=crop&w=1200&q=80" alt="Mountain cabin with chimney" style="border-radius:1.25rem;width:100%">
        <div>
            <h2>Our approach</h2>
            <p class="lede">We start with how you burn — wood stove, open hearth, or gas insert — then inspect draft, liner condition, and the roof intersection. Mountain weather punishes weak caps and soft mortar; we document every finding before quoting repairs.</p>
            <p class="lede">Technicians are employed, not gig-matched. That means consistent sealing practices, floor protection, and a photo-backed report before we leave the driveway.</p>
        </div>
    </div>
</section>
@endsection
