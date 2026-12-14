@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <h2 class="card-header">Admin Login</h2>
                <div class="card-body">
                    <form method="POST" action="{{ route('admin.login') }}">
                        @csrf

                        <div class="mb-3">
                            <label for="email" class="form-label"><strong>Email:</strong></label>
                            <input
                                id="email"
                                type="email"
                                name="email"
                                value="{{ old('email') }}"
                                class="form-control @error('email') is-invalid @enderror"
                                required
                                autofocus
                            >
                            @error('email')
                                <div class="form-text text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label"><strong>Password:</strong></label>
                            <input
                                id="password"
                                type="password"
                                name="password"
                                class="form-control @error('password') is-invalid @enderror"
                                required
                            >
                            @error('password')
                                <div class="form-text text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                       <div class="d-flex justify-content-between align-items-center">
                            <a href="{{ route('admin.register') }}" class="text-info text-decoration-none">
                                doesnt have an account? register
                            </a>
                        </div>

                        <br>

                        <button type="submit" class="btn btn-p3r-primary">
                            <i class="fa-solid fa-right-to-bracket me-1"></i> Login
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection