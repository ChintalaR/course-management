<div class="col-3">
    <div class="card mb-3" style="width: 18rem;">
        <div class="card-body">
            <h5 class="card-title">{{ $title }}</h5>
            <h6 class="card-subtitle mb-2 text-body-secondary">{{ $description }}</h6>
            <p class="card-text">{{ $duration }} hr's</p>
            <h6 class="card-subtitle mb-2 text-body-secondary">By {{ $teacher }}</h6>
            @if ($enrolledAt)
                <p class="card-text">{{ $enrolledAt }}</p>
            @endif
            <div class="d-flex gap-3">
                @if (auth()->user()->role == 'teacher')
                    <a href="{{ route('course.edit', $id) }}" class="btn btn-primary">Edit</a>
                    <form action="{{ route('course.destroy', $id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">Delete</button>
                    </form>
                    <a href="{{ route('course.show', $id) }}" class="btn btn-warning">View</a>
                @endif
                @if (auth()->user()->role == 'student')
                    @if (!$enrollment)
                        <form action="{{ route('enrollment.store') }}" method="POST">
                            @csrf
                            <input type="hidden" value="{{ $id }}" name="course_id" />
                            <button type="submit" class="btn btn-primary">Enroll</button>
                        </form>
                    @else
                        <form action="{{ route('enrollment.destroy', $enrollment) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">Unroll</button>
                        </form>
                    @endif
                @endif
            </div>
        </div>
    </div>
</div>
