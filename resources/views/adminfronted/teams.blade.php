<style>
    .text-justify-custom {
        text-align: justify;
    }
</style>
@include('adminlayouts.app')
{{-- <div class="container-fluid service py-5">
    <div class="container py-5">
        <div class="text-center mx-auto pb-5" style="max-width: 800px;">
            <h5 class="text-uppercase text-primary">👥 Our Team</h5>
            <p class="text-dark mb-0">Our dedicated team is the backbone of our mission. With a shared passion for
                service and sustainability, we work together to bring positive change to communities and the
                environment. Each member contributes with heart, skill, and a commitment to make a difference.</p>
        </div>
        <div class="row g-4">
            @foreach ($teams as $team)
            <div class="col-md-6 col-lg-6 col-xl-3">
                <div class="service-item">
                    <img src="{{ asset('storage/' . $team->image_path) }}" class="img-fluid w-100" alt="Image">
                    <div class="service-link">
                        <a href="#" class="h4 mb-0">{{ $team->title }}</a>
                    </div>
                </div>
            </div>
            @endforeach

        </div>
    </div>
</div> --}}

<div class="container-fluid service py-5">
    <div class="container py-5">
        <div class="text-center mx-auto pb-5 animate-on-scroll" style="max-width: 800px;">
            <h5 class="text-uppercase text-primary">👥 Our Team</h5>
            <p class="text-dark mb-0">
                Our dedicated team is the backbone of our mission...
            </p>
        </div>

        <div class="row g-4">
            @foreach ($teams as $team)
                <div class="col-md-6 col-lg-6 col-xl-3 animate-on-scroll">
                    <div class="service-item splitting cells" style="--row-total: 6; --col-total: 6;">
                        <img src="{{ asset('storage/' . $team->image_path) }}" alt="Team Member" />
                        <div class="cell-grid">

                            @for ($row = 0; $row < 6; $row++)
                                @for ($col = 0; $col < 6; $col++)
                                    <div class="cell"
                                        style="--row-index: {{ $row }}; --col-index: {{ $col }};">
                                        <div class="cell-inner"
                                            style="background-image: url('{{ asset('storage/' . $team->image_path) }}');">
                                        </div>

                                    </div>
                                @endfor
                            @endfor
                        </div>
                        <div class="service-link">
                            <a href="#" class="h4 mb-0">{{ $team->title }}</a>
                        </div>
                    </div>

                </div>
            @endforeach
        </div>
    </div>
</div>
