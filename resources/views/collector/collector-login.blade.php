
@include('adminlayouts.app')
 <div class="container mt-5">
        <h2  class="text-center mb-4">Collector Login</h2>
        <form method="POST" action="{{ route('collector.login') }}">
            @csrf
            <div class="mb-3">
                <label>Email</label>
                <input type="email" name="email" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <button type="submit" class="btn-hover-bg btn btn-primary w-100 py-2">Login</button>
        </form>
    </div>