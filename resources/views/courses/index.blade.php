@extends('layout')
@section('title', 'Courses')
@section('content')
    <div class="container card mt-5 py-3">
        <h1 class="text-center">Courses</h1>
        @if (auth()->user()->role == 'teacher')
            <a class="btn btn-outline-primary" style="width: 200px" href="{{ route('course.create') }}">Add Course</a>
        @endif
        @if ($courses->count() > 0)
            <div class="row my-5 gap-3">
                @foreach ($courses as $course)
                    <x-card id="{{ $course->id }}" title="{{ $course->title }}" description="{{ $course->description }}"
                        duration="{{ $course->duration }}" teacher="{{ $course->teachers->name }}"
                        enrollment="{{ $course->enrolled?->id }}" />
                @endforeach
            </div>
        @endif
    </div>
@endsection
