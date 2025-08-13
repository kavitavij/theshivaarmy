@include('adminlayouts.app')
<div class="container mt-5">
    <h2>Edit Carousel Slide</h2>
 @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    <form action="{{ route('admin.carousels.update', $carousel->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Subtitle</label>
            <input type="text" name="subtitle" value="{{ $carousel->subtitle }}" class="form-control" >
        </div>
        <div class="mb-3">
            <label>Title</label>
            <input type="text" name="title" value="{{ $carousel->title }}" class="form-control" >
        </div>
        <div class="mb-3">
            <label>Paragraph</label>
            <textarea name="paragraph" class="form-control" rows="4" >{{ $carousel->paragraph }}</textarea>
        </div>
        <div class="mb-3">
            <label>Current Image</label><br>
            <img src="{{ asset('storage/' . $carousel->image) }}" width="100">
        </div>
        <div class="mb-3">
            <label>New Image (Optional)</label>
            <input type="file" name="image" class="form-control">
        </div>
        <button class="btn btn-primary" type="submit">Update</button>
    </form>
</div>
