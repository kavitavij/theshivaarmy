
<style>
    .text-justify-custom {
        text-align: justify;
    }
</style>
@include('adminlayouts.app')

@foreach($abouts as $about)
<div class="container-fluid about py-5">
    <div class="container py-5">
        <div class="row g-5 align-items-center">
            
            <!-- Left Column: Image -->
            <div class="col-xl-5">
                <div class="h-100 animate__animated animate__fadeInLeft animate__delay-1s">
                    <img src="{{ asset('storage/' . $about->image_path) }}"
                         class="img-fluid w-100 h-70 object-fit-cover rounded shadow"
                         alt="Image">
                </div>
            </div>

            <!-- Right Column: Title & Heading -->
            <div class="col-xl-7">
                <div class="animate__animated animate__fadeInRight animate__delay-1s">
                    <h5 class="text-uppercase text-primary">{{ $about->title }}</h5>
                    <h2 class="mb-4">{{ $about->heading }}</h2>
                    <p class="mb-0 text-justify-custom">{{ $about->description }}</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endforeach

