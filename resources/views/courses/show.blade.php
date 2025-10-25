@extends('layout')
@section('title', 'Courses')
@section('content')
    <div class="container card mt-5 py-3">

        <h1 class="text-center">{{ $course->title }} ({{ $course->enrollments->count() }})</h1>
        @if ($course->enrollments->count() > 0)
            <div class="row my-5 gap-3">
                @foreach ($course->enrollments as $enrollment)
                    <div class="col-3">
                        <div class="card mb-3" style="width: 18rem;">
                            <div class="card-body">
                                <h3 class="card-title">{{ $enrollment->students->name }}</h3>
                                <label class="card-text"><span class="fw-bold">Email:
                                    </span>{{ $enrollment->students->email }}
                                </label>
                                <label class="card-text"><span class="fw-bold">Enrolled At:
                                    </span>{{ $enrollment->created_at }}
                                </label>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
@endsection
