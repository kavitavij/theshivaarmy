@include('adminlayouts.adminnavbar')
<div class="container mt-5">
    <h2>Add Team Member</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    {{-- <form method="POST" action="{{ route('admin.teams.store') }}" enctype="multipart/form-data">
        @csrf
        <div class="mb-3">
            <label>Title</label>
            <input type="text" name="title" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Image</label>
            <input type="file" name="image" class="form-control" required>
        </div>
        <button class="btn-hover-bg btn btn-primary w-100 py-2" type="submit">Upload</button>
    </form> --}}
    <form method="POST" action="{{ isset($team) ? route('admin.teams.update', $team->id) : route('admin.teams.store') }}" enctype="multipart/form-data">
    @csrf
    @if(isset($team))
        @method('PUT')
    @endif

    <div class="mb-3">
        <label>Title</label>
        <input type="text" name="title" class="form-control" value="{{ $team->title ?? '' }}" required>
    </div>
    <div class="mb-3">
        <label>Image</label>
        @if(isset($team))
            <div class="mb-2">
                <img src="{{ asset('storage/' . $team->image_path) }}" width="100">
            </div>
        @endif
        <input type="file" name="image" class="form-control" {{ isset($team) ? '' : 'required' }}>
    </div>
    <button class="btn-hover-bg btn btn-primary w-100 py-2" type="submit">
        {{ isset($team) ? 'Update' : 'Upload' }}
    </button>
</form>
@if(isset($teams) && $teams->count())
    <h2 class="mt-5">Team Members</h2>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Image</th>
                <th>Title</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($teams as $t)
                <tr>
                    <td><img src="{{ asset('storage/' . $t->image_path) }}" width="80"></td>
                    <td>{{ $t->title }}</td>
                    <td>
                        <a href="{{ route('admin.teams.edit', $t->id) }}" class="btn btn-warning btn-sm">Edit</a>

                        <form action="{{ route('admin.teams.destroy', $t->id) }}" method="POST" style="display:inline-block;" onsubmit="return confirm('Delete this team member?');">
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

