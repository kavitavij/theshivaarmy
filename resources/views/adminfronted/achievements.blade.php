@php
$achievement = \App\Models\Achievement::latest()->first();
@endphp

@include('adminlayouts.app')
@if($achievement)
    <div class="container py-5">
        <div class="text-center mx-auto pb-5" style="max-width: 800px;" data-aos="fade-up">
            <h5 class="text-uppercase text-primary">{{ $achievement->title }}</h5>
            <p class="text-dark mb-0">{{ $achievement->description }}</p>
        </div>
    </div>

    <div class="container-fluid py-5 achievement position-relative" style="height: 255px; overflow: hidden;" data-aos="zoom-in">
        <img src="{{ asset('storage/' . $achievement->background_image_path) }}" 
             alt="Achievement Image" 
             class="w-100 position-absolute top-0 start-0 object-fit-cover" 
             style="z-index: 1;">
    </div>
@endif
