@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Icarspan offers Crop Science Skills Diagnostic, Field Trial Methods Coaching, Extension Literature Review Block, Krishi Bhavan Lab Studio, Graduate Agronomy Cohort, and Director Progress Review across New Delhi, NCR, Gurgaon, Noida & National Capital Region.</p>
        <div class="grid-3">
            @foreach([
                ['crop-science-skills-diagnostic','Crop Science Skills Diagnostic','https://images.unsplash.com/photo-1625246333195-d8b81d8a9b4d?auto=format&fit=crop&w=1600&q=80'],
                ['field-trial-methods-coaching','Field Trial Methods Coaching','https://images.unsplash.com/photo-1464229100373-c4a6ab9d1df6?auto=format&fit=crop&w=1600&q=80'],
                ['extension-literature-review-block','Extension Literature Review Block','https://images.unsplash.com/photo-1500595042846-35913d156e6d?auto=format&fit=crop&w=1600&q=80'],
                ['krishi-bhavan-lab-studio','Krishi Bhavan Lab Studio','https://images.unsplash.com/photo-1500382017468-904228772af8?auto=format&fit=crop&w=1600&q=80'],
                ['graduate-agronomy-cohort','Graduate Agronomy Cohort','https://images.unsplash.com/photo-1574943324774-a8e9c41b8b15?auto=format&fit=crop&w=1600&q=80'],
                ['director-progress-review','Director Progress Review','https://images.unsplash.com/photo-153261904302-ba1644220b75?auto=format&fit=crop&w=1600&q=80'],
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
