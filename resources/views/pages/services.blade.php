@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Designforge2 offers Design Thinking Diagnostic, Spatial Reasoning Coaching, Visual Literacy Block, Biscayne Studio Lab, Design Learner Cohort, and Department Chair Progress Review across Miami, Brickell, Wynwood, Coral Gables & Greater Miami.</p>
        <div class="grid-3">
            @foreach([
                ['design-thinking-diagnostic','Design Thinking Diagnostic','https://images.unsplash.com/photo-1581291514531-7fe21a4db097?auto=format&fit=crop&w=1600&q=80'],
                ['spatial-reasoning-coaching','Spatial Reasoning Coaching','https://images.unsplash.com/photo-1561070791-36c3274172bc?auto=format&fit=crop&w=1600&q=80'],
                ['visual-literacy-block','Visual Literacy Block','https://images.unsplash.com/photo-1516321498417-b88ed373cc6b?auto=format&fit=crop&w=1600&q=80'],
                ['biscayne-studio-lab','Biscayne Studio Lab','https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&w=1600&q=80'],
                ['design-learner-cohort','Design Learner Cohort','https://images.unsplash.com/photo-1503676260728-1c00da237a0e?auto=format&fit=crop&w=1600&q=80'],
                ['department-chair-progress-review','Department Chair Progress Review','https://images.unsplash.com/photo-1580582932707-520aed937bd7?auto=format&fit=crop&w=1600&q=80'],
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
