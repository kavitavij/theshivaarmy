@include('adminlayouts.app')
<form method="POST" action="{{ route('admin.organization.update', $org->id) }}">
    @csrf
    @method('PUT')

    <div class="container mt-4">
        <h4 class="mb-4">Update Organization Details</h4>

        <div class="mb-3">
            <label for="name" class="form-label">Organization Name</label>
            <input type="text" id="name" name="name" value="{{ $org->name }}" class="form-control" >
        </div>

        <div class="mb-3">
            <label for="address" class="form-label">Address</label>
            <input type="text" id="address" name="address" value="{{ $org->address }}" class="form-control" >
        </div>

        <div class="mb-3">
            <label for="contact_numbers" class="form-label">Contact Numbers (comma separated)</label>
            <input type="text" id="contact_numbers" name="contact_numbers" value="{{ $org->contact_numbers }}" class="form-control" >
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">Email Address</label>
            <input type="email" id="email" name="email" value="{{ $org->email }}" class="form-control" >
        </div>

        <div class="mb-3">
            <label for="map_embed_url" class="form-label">Map Embed URL</label>
            <textarea id="map_embed_url" name="map_embed_url" class="form-control" rows="4">{{ $org->map_embed_url }}</textarea>
        </div>

        <button type="submit" class="btn btn-primary w-100">Update</button>
    </div>
</form>
