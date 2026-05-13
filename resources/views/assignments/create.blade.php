<!DOCTYPE html>
<html>
<head>
    <title>Create Assignment</title>
    <style>
        .error { color: red; }
        input, textarea { margin: 5px; }
    </style>
</head>
<body>
    <h1>Add New Assignment</h1>

    @if ($errors->any())
        <div class="error">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('assignments.store') }}">
        @csrf

        <div>
            <label>Title:</label>
            <input type="text" name="title" value="{{ old('title') }}">
        </div>

        <div>
            <label>Course Name:</label>
            <input type="text" name="course_name" value="{{ old('course_name') }}">
        </div>

        <div>
            <label>Deadline:</label>
            <input type="date" name="deadline" value="{{ old('deadline') }}">
        </div>

        <div>
            <label>Total Marks:</label>
            <input type="number" name="total_marks" value="{{ old('total_marks') }}">
        </div>

        <button type="submit">Save Assignment</button>
    </form>
</body>
</html>