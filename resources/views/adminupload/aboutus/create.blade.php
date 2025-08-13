

@include('adminlayouts.adminnavbar')
{{-- <div class="container mt-5">
    <h2>Add About Section</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

<form method="POST" action="{{ route('admin.about.store') }}" enctype="multipart/form-data">
        @csrf
        <div class="mb-3">
            <label>Title</label>
            <input type="text" name="title" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Heading</label>
            <input type="text" name="heading" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Description</label>
            <textarea name="description" class="form-control" required></textarea>
        </div>
        <div class="mb-3">
            <label>Image</label>
            <input type="file" name="image" class="form-control" required>
        </div>
        <button type="submit" class="btn-hover-bg btn btn-primary w-100 py-2">Upload</button>
    </form>
</div> --}}

<div class="container mt-5">
    <h2>Add About Section</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    {{-- <form method="POST" action="{{ route('admin.about.store') }}" enctype="multipart/form-data">
        @csrf
        <div class="mb-3">
            <label>Title</label>
            <input type="text" name="title" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Heading</label>
            <input type="text" name="heading" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Description</label>
            <textarea name="description" class="form-control" required></textarea>
        </div>
        <div class="mb-3">
            <label>Image</label>
            <input type="file" name="image" class="form-control" required>
        </div>
        <button type="submit" class="btn-hover-bg btn btn-primary w-100 py-2">Upload</button>
    </form> --}}
    <form method="POST" action="{{ isset($about) ? route('admin.about.update', $about->id) : route('admin.about.store') }}" enctype="multipart/form-data">
    @csrf
    @if(isset($about))
        @method('PUT')
    @endif

    <div class="mb-3">
        <label>Title</label>
        <input type="text" name="title" class="form-control" value="{{ $about->title ?? '' }}" required>
    </div>

    <div class="mb-3">
        <label>Heading</label>
        <input type="text" name="heading" class="form-control" value="{{ $about->heading ?? '' }}" required>
    </div>

    <div class="mb-3">
        <label>Description</label>
        <textarea name="description" class="form-control" required>{{ $about->description ?? '' }}</textarea>
    </div>

    <div class="mb-3">
        <label>Image</label>
        @if(isset($about))
            <div class="mb-2">
                <img src="{{ asset('storage/' . $about->image_path) }}" width="100">
            </div>
        @endif
        <input type="file" name="image" class="form-control" {{ isset($about) ? '' : 'required' }}>
    </div>

    <button type="submit" class="btn btn-primary w-100 py-2">
        {{ isset($about) ? 'Update' : 'Upload' }}
    </button>
</form>


    <h2 class="mt-5">About Sections</h2>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Image</th>
                <th>Title</th>
                <th>Heading</th>
                <th>Description</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($abouts as $about)
                <tr>
                    <td><img src="{{ asset('storage/' . $about->image_path) }}" width="100"></td>
                    <td>{{ $about->title }}</td>
                    <td>{{ $about->heading }}</td>
                    <td>{{ \Str::limit($about->description, ) }}</td>
                    <td>
                        {{-- Edit (Optional: implement modal or separate route) --}}
                       <a href="{{ route('admin.about.edit', $about->id) }}" class="btn btn-warning btn-sm">Edit</a>
                       <BR></BR>

                        {{-- Delete --}}
                        <form action="{{ route('admin.about.destroy', $about->id) }}" method="POST" style="display:inline-block;" onsubmit="return confirm('Delete this entry?');">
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
