@include('adminlayouts.adminnavbar')
<div class="container mt-5">
    <h2>Add Achievement</h2>

    @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
    @endif



    <form
        action="{{ isset($achievement) ? route('admin.achievements.update', $achievement->id) : route('admin.achievements.store') }}"
        method="POST" enctype="multipart/form-data">
        @csrf
        @if(isset($achievement))
        @method('PUT')
        @endif

        <div class="mb-3">
            <label>Title</label>
            <input type="text" name="title" class="form-control" value="{{ $achievement->title ?? '' }}" required>
        </div>

        <div class="mb-3">
            <label>Description</label>
            <textarea name="description" class="form-control" rows="4"
                required>{{ $achievement->description ?? '' }}</textarea>
        </div>

        <div class="mb-3">
            <label>Background Image</label><br>
            @if(isset($achievement) && $achievement->background_image_path)
            <img src="{{ asset('storage/' . $achievement->background_image_path) }}" width="120" class="mb-2"><br>
            @endif
            <input type="file" name="background_image_path" class="form-control">
        </div>

        <button type="submit" class="btn-hover-bg btn btn-primary w-100 py-2">
            {{ isset($achievement) ? 'Update' : 'Submit' }}
        </button>
    </form>
    @if(isset($achievements) && $achievements->count())
    <h2 class="mt-5">All Achievements</h2>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Image</th>
                <th>Title</th>
                <th>Description</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($achievements as $a)
            <tr>
                <td>
                    @if($a->background_image_path)
                    <img src="{{ asset('storage/' . $a->background_image_path) }}" width="100">
                    @else
                    No Image
                    @endif
                </td>
                <td>{{ $a->title }}</td>
                <td>{{ \Str::limit($a->description) }}</td>
                <td>
                    <a href="{{ route('admin.achievements.edit', $a->id) }}" class="btn btn-warning btn-sm">Edit</a>

                    <form action="{{ route('admin.achievements.destroy', $a->id) }}" method="POST"
                        style="display:inline-block;" onsubmit="return confirm('Delete this achievement?');">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @endif

</div>