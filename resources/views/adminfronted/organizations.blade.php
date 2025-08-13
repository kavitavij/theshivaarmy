
{{-- Organization Image Banner with animation --}}
<div class="container-fluid py-5 organization position-relative animate-on-scroll" data-delay="0" style="height: 227px; overflow: hidden;">
    <img src="{{ asset('assets/img/WhatsApp_Image_2025-05-25_at_16.38.24_e99ba54c.jpg') }}" 
         alt="Organization Image" 
         class="w-100 position-absolute top-0 start-0 object-fit-cover" 
         style="z-index: 1;">
</div>

<div class="container-fluid py-3">
    <div class="container py-5">
        <div class="contact p-5 rounded shadow animate-on-scroll" data-delay="100">

            {{-- Heading Section --}}
            <div class="mb-5 text-center animate-on-scroll" data-delay="200">
                <h1 class="mb-4">Get in touch</h1>
                <p class="mb-4">
                    Welcome to <strong>{{ $org->name }}</strong>. Reach out to us using the contact details provided or visit us using the map.
                </p>
            </div>

            {{-- Contact Cards --}}
            <div class="row g-4 mb-4">
                <div class="col-md-3 animate-on-scroll" data-delay="300">
                    <div class="bg-light p-4 rounded shadow text-center h-100">
                        <i class="fas fa-user fa-2x text-primary mb-3"></i>
                        <h5 class="fw-bold">Name</h5>
                        <p class="mb-0">{{ $org->name }}</p>
                    </div>
                </div>

                <div class="col-md-3 animate-on-scroll" data-delay="400">
                    <div class="bg-light p-4 rounded shadow text-center h-100">
                        <i class="fas fa-map-marker-alt fa-2x text-primary mb-3"></i>
                        <h5 class="fw-bold">Address</h5>
                        <p class="mb-0">{{ $org->address }}</p>
                    </div>
                </div>

                <div class="col-md-3 animate-on-scroll" data-delay="500">
                    <div class="bg-light p-4 rounded shadow text-center h-100">
                        <i class="fas fa-envelope fa-2x text-primary mb-3"></i>
                        <h5 class="fw-bold">Mail Us</h5>
                        <p class="mb-0">{{ $org->email }}</p>
                    </div>
                </div>

                <div class="col-md-3 animate-on-scroll" data-delay="600">
                    <div class="bg-light p-4 rounded shadow text-center h-100">
                        <i class="fa fa-phone-alt fa-2x text-primary mb-3"></i>
                        <h5 class="fw-bold">Telephone</h5>
                        @foreach (explode(',', $org->contact_numbers) as $number)
                            <p class="mb-0">{{ trim($number) }}</p>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- Map --}}
            <div class="rounded overflow-hidden shadow animate-on-scroll" data-delay="700">
                <iframe class="w-100" style="height: 400px; border: 0;" loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade"
                    src="https://www.google.com/maps?q={{ urlencode($org->address) }}&output=embed">
                </iframe>
            </div>

        </div>
    </div>
</div>
<script>
document.addEventListener("DOMContentLoaded", function () {
    const observer = new IntersectionObserver(entries => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const delay = entry.target.getAttribute('data-delay') || 0;
                setTimeout(() => {
                    entry.target.classList.add('visible');
                }, parseInt(delay));
            }
        });
    }, { threshold: 0.1 });

    document.querySelectorAll('.animate-on-scroll').forEach(el => {
        observer.observe(el);
    });
});
</script>
