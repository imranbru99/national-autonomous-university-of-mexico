@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Unamcrest offers Heritage Skills Diagnostic, Analytic Methods Coaching, Manuscript Review Block, Campus Lab Studio, Autonomous Scholar Cohort, and Director Progress Review across Mexico City, Tlalnepantla, Naucalpan, Ecatepec & Valley Metro.</p>
        <div class="grid-3">
            @foreach([
                ['heritage-skills-diagnostic','Heritage Skills Diagnostic','https://images.unsplash.com/photo-1540959733332-eab4de83b42e?auto=format&fit=crop&w=1600&q=80'],
                ['analytic-methods-coaching','Analytic Methods Coaching','https://images.unsplash.com/photo-1524177813758-c1d9f3b70437?auto=format&fit=crop&w=1600&q=80'],
                ['manuscript-review-block','Manuscript Review Block','https://images.unsplash.com/photo-1506744038136-46273834b3fb?auto=format&fit=crop&w=1600&q=80'],
                ['campus-lab-studio','Campus Lab Studio','https://images.unsplash.com/photo-1573164713704-8395c97db3c7?auto=format&fit=crop&w=1600&q=80'],
                ['autonomous-scholar-cohort','Autonomous Scholar Cohort','https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&w=1600&q=80'],
                ['director-progress-review','Director Progress Review','https://images.unsplash.com/photo-1557804506-669a67965ba0?auto=format&fit=crop&w=1600&q=80'],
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
