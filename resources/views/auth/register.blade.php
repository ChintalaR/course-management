@extends('auth.layout')
@section('title', 'Register')
@section('content')
    <div class="container mt-5 w-50">
        <form action="{{ route('registration') }}" class="card px-5 py-3" method="POST">
            @csrf
            <div class="mb-3">
                <label for="name" class="form-label">Name</label>
                <input type="text" class="form-control" name="name" placeholder="Enter your Name"
                    value="{{ old('name') }}">
                <label class="text-danger">
                    @error('name')
                        {{ $message }}
                    @enderror
                </label>
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="text" class="form-control" name="email" placeholder="Enter your Email"
                    value="{{ old('email') }}">
                <label class="text-danger">
                    @error('email')
                        {{ $message }}
                    @enderror
                </label>
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" class="form-control" name="password" placeholder="********">
                <label class="text-danger">
                    @error('password')
                        {{ $message }}
                    @enderror
                </label>
            </div>
            <div class="mb-3">
                <label for="confirm_password" class="form-label">Confirm Password</label>
                <input type="password" class="form-control" name="confirm_password" placeholder="********">
                <label class="text-danger">
                    @error('confirm_password')
                        {{ $message }}
                    @enderror
                </label>
            </div>
            <div class="mb-3">
                <input type="submit" value="Submit" class="btn btn-primary">
            </div>
            <a href="{{ route('login') }}">Login</a>
        </form>
    </div>
@endsection
