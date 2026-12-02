@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Automforge offers PLC Readiness Diagnostic, Control Systems Math Coaching, Blueprint Literacy Block, Jefferson Avenue Workshop Lab, Automation Technician Cohort, and Plant Mentor Progress Review across Detroit, Downtown, Midtown, Dearborn & Metro Detroit.</p>
        <div class="grid-3">
            @foreach([
                ['plc-readiness-diagnostic','PLC Readiness Diagnostic','https://images.unsplash.com/photo-1581091226825-a6a2a5aee158?auto=format&fit=crop&w=1600&q=80'],
                ['control-systems-math-coaching','Control Systems Math Coaching','https://images.unsplash.com/photo-1558618666-fcd25c85cd64?auto=format&fit=crop&w=1600&q=80'],
                ['blueprint-literacy-block','Blueprint Literacy Block','https://images.unsplash.com/photo-1485827400103-d89ca9a1aa5?auto=format&fit=crop&w=1600&q=80'],
                ['jefferson-avenue-workshop-lab','Jefferson Avenue Workshop Lab','https://images.unsplash.com/photo-1565299624946-b28f40a0ae38?auto=format&fit=crop&w=1600&q=80'],
                ['automation-technician-cohort','Automation Technician Cohort','https://images.unsplash.com/photo-1551288049-bebda4e38f71?auto=format&fit=crop&w=1600&q=80'],
                ['plant-mentor-progress-review','Plant Mentor Progress Review','https://images.unsplash.com/photo-1526374965328-7f61d4dc18e9?auto=format&fit=crop&w=1600&q=80'],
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
