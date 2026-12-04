@extends('layout')

@section('title', 'Login')

@section('content')

<div class="row justify-content-center">

    <div class="col-md-6 col-lg-5">

        <div class="card shadow">

            <div class="card-header bg-dark text-white text-center">
                <h4 class="mb-0">Login to Your Account</h4>
            </div>

            <div class="card-body p-4">

                <form action="{{ route('login.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Email Address</label>
                        <input type="email" name="email" class="form-control" placeholder="Enter your email" value="{{ old('email') }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Password</label>

                        <input type="password" name="password" class="form-control" placeholder="Enter your password" required>
                    </div>

                    <button type="submit" class="btn btn-dark w-100">
                        Login
                    </button>

                </form>

                <hr>

                <p class="text-center mb-0">Don't have an account?
                    <a href="{{ route('register') }}">Register Here</a>
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
