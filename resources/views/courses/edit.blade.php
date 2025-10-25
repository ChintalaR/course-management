@extends('layout')
@section('title', 'Add Course')
@section('content')
    <div class="container mt-5 w-50">
        <form action="{{ route('course.update', $course->id) }}" class="card px-5 py-3" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label for="title" class="form-label">Title</label>
                <input type="text" class="form-control" name="title" placeholder="Course Title"
                    value="{{ old('title', $course->title) }}">
                <label class="text-danger">
                    @error('title')
                        {{ $message }}
                    @enderror
                </label>
            </div>
            <div class="mb-3">
                <label for="description" class="form-label">Description</label>
                <textarea class="form-control" name="description" placeholder="Course Description">{{ old('description', $course->description) }}</textarea>
                <label class="text-danger">
                    @error('description')
                        {{ $message }}
                    @enderror
                </label>
            </div>
            <div class="mb-3">
                <label for="duration" class="form-label">Duration</label>
                <input type="number" class="form-control" name="duration" placeholder="Course Duration in Hours"
                    value="{{ old('duration', $course->duration) }}">
                <label class="text-danger">
                    @error('duration')
                        {{ $message }}
                    @enderror
                </label>
            </div>
            <div class="mb-3">
                <input type="submit" value="Submit" class="btn btn-primary">
            </div>
        </form>
    </div>
@endsection
