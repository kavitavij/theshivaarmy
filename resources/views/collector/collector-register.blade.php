

@include('adminlayouts.app')
  <div class="container mt-5">
    <h2 class="text-center mb-4" >Collector Register</h2>
    <form class="form-control border-0 bg-secondary w-100 py-3 ps-4 pe-5" method="POST" action="{{ route('collector.handleRegister') }}">
        @csrf
        <div class="mb-3">
            <label>Name</label>
            <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
            @error('name')<small class="text-danger">{{ $message }}</small>@enderror
        </div>
        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
            @error('email')<small class="text-danger">{{ $message }}</small>@enderror
        </div>
         <div class="mb-3">
            <label>Phone</label>
            <input type="text" name="phone_number" class="form-control" required>
            @error('phone_number')<small class="text-danger">{{ $message }}</small>@enderror
        </div>
        <div class="mb-3">
            <label>Password</label>
            <input type="password" name="password" class="form-control" required>
            @error('password')<small class="text-danger">{{ $message }}</small>@enderror
        </div>
        <div class="mb-3">
            <label>Confirm Password</label>
            <input type="password" name="password_confirmation" class="form-control" required>
        </div>
        <button class="btn-hover-bg btn btn-primary w-100 py-2" type="submit">Register</button>
    </form>
</div>
