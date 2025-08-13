@include('adminlayouts.adminnavbar')
<div class="container mt-5">
    <h2>Add Carousel Slide</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form action="{{ route('admin.carousels.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="mb-3">
            <label>Subtitle</label>
            <input type="text" name="subtitle" class="form-control" placeholder="Enter subtitle" >
        </div>
        <div class="mb-3">
            <label>Title</label>
            <input type="text" name="title" class="form-control" placeholder="Enter title">
        </div>
        <div class="mb-3">
            <label>Paragraph</label>
            <textarea name="paragraph" class="form-control" placeholder="Enter paragraph text" rows="4" ></textarea>
        </div>
        <div class="mb-3">
            <label>Image</label>
            <input type="file" name="image" class="form-control" >
        </div>
        <button class="btn-hover-bg btn btn-primary w-100 py-2" type="submit">Upload</button>
    </form>
     <h2>All Carousel Slides</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Image</th>
                <th>Title</th>
                <th>Subtitle</th>
                <th>Paragraph</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($carousels as $carousel)
                <tr>
                    <td><img src="{{ asset('storage/' . $carousel->image) }}" width="100"></td>
                    <td>{{ $carousel->title }}</td>
                    <td>{{ $carousel->subtitle }}</td>
                    <td>{{ Str::limit($carousel->paragraph, 50) }}</td>
                    <td>
                        <a href="{{ route('admin.carousels.edit', $carousel->id) }}" class="btn btn-warning btn-sm">Edit</a>

                        <form action="{{ route('admin.carousels.destroy', $carousel->id) }}" method="POST" style="display:inline-block;" onsubmit="return confirm('Are you sure?');">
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