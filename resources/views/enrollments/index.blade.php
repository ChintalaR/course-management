@extends('layout')
@section('title', 'Courses')
@section('content')
    <div class="container card mt-5 py-3">
        <h1 class="text-center">Enrollments ({{ $enrollments->count() }})</h1>
        @if ($enrollments->count() > 0)
            <div class="row my-5 gap-3">
                @foreach ($enrollments as $enrollment)
                    <x-card title="{{ $enrollment->courses->title }}" description="{{ $enrollment->courses->description }}"
                        duration="{{ $enrollment->courses->duration }}" teacher="{{ $enrollment->courses->teachers->name }}"
                        enrollment="{{ $enrollment->id }}" enrolledAt="{{ $enrollment->created_at }}" />
                @endforeach
            </div>
        @endif
    </div>
@endsection
