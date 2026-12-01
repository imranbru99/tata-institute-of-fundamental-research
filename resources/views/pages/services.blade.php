@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Tifrspan offers Theoretical Physics Skills Diagnostic, Quantum Methods Coaching, Fundamental Literature Review Block, Colaba Lab Studio, Graduate Theory Cohort, and Distinguished Professor Progress Review across Mumbai, Colaba, Nariman Point, Navi Mumbai & MMR.</p>
        <div class="grid-3">
            @foreach([
                ['theoretical-physics-skills-diagnostic','Theoretical Physics Skills Diagnostic','https://images.unsplash.com/photo-153261904302-ba1644220b75?auto=format&fit=crop&w=1600&q=80'],
                ['quantum-methods-coaching','Quantum Methods Coaching','https://images.unsplash.com/photo-1484313111201-164be2a2a851?auto=format&fit=crop&w=1600&q=80'],
                ['fundamental-literature-review-block','Fundamental Literature Review Block','https://images.unsplash.com/photo-1581091226825-a6a2a5aee158?auto=format&fit=crop&w=1600&q=80'],
                ['colaba-lab-studio','Colaba Lab Studio','https://images.unsplash.com/photo-1532187860170-429bf4b68bba?auto=format&fit=crop&w=1600&q=80'],
                ['graduate-theory-cohort','Graduate Theory Cohort','https://images.unsplash.com/photo-1629909613654-28e377c37b09?auto=format&fit=crop&w=1600&q=80'],
                ['distinguished-professor-progress-review','Distinguished Professor Progress Review','https://images.unsplash.com/photo-1509062522246-3755977927d7?auto=format&fit=crop&w=1600&q=80'],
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
