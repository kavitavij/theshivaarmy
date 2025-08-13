

@if($org)
<div class="container-fluid bg-light py-5">
    <div class="container py-5">
        <div class="contact p-5">
            <div class="row g-4">
                <div class="col-xl-5">
                    <h1 class="mb-4">Get in touch</h1>
                    <p class="mb-4">{{ $org->name }}</p>
                    <p><strong>Address:</strong> {{ $org->address }}</p>
                    <p><strong>Email:</strong> {{ $org->email }}</p>
                    <p><strong>Contact:</strong>
                        @foreach(explode(',', $org->contact_numbers) as $number)
                            {{ trim($number) }} |
                        @endforeach
                    </p>
                </div>
                <div class="col-xl-7">
                    <iframe class="w-100" style="height: 412px;" src="{{ $org->map_embed_url }}"
                        loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>
            </div>
        </div>
    </div>
</div>
@endif
