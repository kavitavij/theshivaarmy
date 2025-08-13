@include('adminlayouts.adminnavbar')
{{-- <div class="container">
    <h2>Organization Details</h2>

    @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form method="POST" action="{{ route('admin.organization.store') }}">
        @csrf

        <div class="mb-3">
            <label>Name</label>
            <input type="text" name="name" class="form-control">
        </div>

        <div class="mb-3">
            <label>Address</label>
            <input type="text" name="address" class="form-control">
        </div>

        <div class="mb-3">
            <label>Contact Numbers (comma separated)</label>
            <input type="text" name="contact_numbers" class="form-control">
        </div>

        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control">
        </div>

        <div class="mb-3">
            <label>Map Embed URL</label>
            <textarea name="map_embed_url" class="form-control">

            </textarea>
        </div>

        <button type="submit" class="btn-hover-bg btn btn-primary w-100 py-2">Save</button>
    </form>
</div> --}}
<div class="container mt-5">
    <h2>Organization Details</h2>

    @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
    @endif



    <form method="POST" action="{{ route('admin.organization.store') }}">
        @csrf

        <div class="mb-3">
            <label>Name</label>
            <input type="text" name="name" class="form-control">
        </div>

        <div class="mb-3">
            <label>Address</label>
            <input type="text" name="address" class="form-control">
        </div>

        <div class="mb-3">
            <label>Contact Numbers (comma separated)</label>
            <input type="text" name="contact_numbers" class="form-control">
        </div>

        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control">
        </div>

        <div class="mb-3">
            <label>Map Embed URL</label>
            <textarea name="map_embed_url" class="form-control">

            </textarea>
        </div>

        <button type="submit" class="btn-hover-bg btn btn-primary w-100 py-2">Save</button>
    </form>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Name</th>
                <th>Address</th>
                <th>Contact Numbers</th>
                <th>Email</th>
                {{-- <th>Map</th> --}}
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($orgs as $org)
            <tr>
                <td>{{ $org->name }}</td>
                <td>{{ $org->address }}</td>
                <td>{{ $org->contact_numbers }}</td>
                <td>{{ $org->email }}</td>
                {{-- <td>{!! \Str::limit($org->map_embed_url, 50) !!}</td> --}}
                <td>
                    <a href="{{ route('admin.organization.edit', $org->id) }}" class="btn btn-warning btn-sm">Edit</a>
                    <form action="{{ route('admin.organization.destroy', $org->id) }}" method="POST"
                        style="display:inline-block" onsubmit="return confirm('Delete this entry?');">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>