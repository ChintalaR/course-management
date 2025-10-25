@extends('auth.layout')
@section('title', 'Login')
@section('content')
    <div class="container mt-5 w-50">
        <form action="{{ route('authenticate') }}" class="card px-5 py-3" method="POST">
            @csrf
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
                    @session('password')
                        {{ session('password') }}
                    @endsession
                </label>
            </div>
            <div class="mb-3">
                <input type="submit" value="Submit" class="btn btn-primary">
            </div>
            <a href="{{ route('register') }}">Register</a>
        </form>
    </div>
@endsection
