<!DOCTYPE html>
<html>
<head>
    <title>Edit Assignment</title>
    <style>
        .error { color: red; }
        .success { color: green; }
        input { margin: 5px; }
    </style>
</head>
<body>
    <h1>Edit Assignment</h1>

    @if ($errors->any())
        <div class="error">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('assignments.update', $assignment->id) }}">
        @csrf
        @method('PUT')

        <div>
            <label>Title:</label>
            <input type="text" name="title" value="{{ old('title', $assignment->title) }}">
        </div>

        <div>
            <label>Course Name:</label>
            <input type="text" name="course_name" value="{{ old('course_name', $assignment->course_name) }}">
        </div>

        <div>
            <label>Deadline:</label>
            <input type="date" name="deadline" value="{{ old('deadline', $assignment->deadline) }}">
        </div>

        <div>
            <label>Total Marks:</label>
            <input type="number" name="total_marks" value="{{ old('total_marks', $assignment->total_marks) }}">
        </div>

        <button type="submit">Update Assignment</button>
        <a href="{{ route('assignments.index') }}">Cancel</a>
    </form>
</body>
</html>
<tbody>
    @foreach($assignments as $assignment)
    <tr>
        <td>{{ $assignment->id }}</td>
        <td>{{ $assignment->title }}</td>
        <td>{{ $assignment->course_name }}</td>
        <td>{{ $assignment->deadline }}</td>
        <td>{{ $assignment->total_marks }}</td>
        <td>{{ $assignment->created_at }}</td>
        <td>
            <a href="{{ route('assignments.edit', $assignment->id) }}">Edit</a>

            <form method="POST" action="{{ route('assignments.destroy', $assignment->id) }}" style="display:inline;">
                @csrf
                @method('DELETE')
                <button type="submit" onclick="return confirm('Are you sure you want to delete this assignment?')">Delete</button>
            </form>
        </td>
    </tr>
    @endforeach
</tbody>