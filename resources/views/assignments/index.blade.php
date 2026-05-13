<!DOCTYPE html>
<html>
<head>
    <title>All Assignments</title>
    <style>
        table, th, td {
            border: 1px solid black;
            border-collapse: collapse;
            padding: 8px;
        }
        .error {
            color: red;
        }
        .success {
            color: green;
            margin-bottom: 10px;
        }
        a, button {
            margin: 0 5px;
        }
        form {
            display: inline;
        }
    </style>
</head>
<body>
    <h1>Assignment List</h1>

    @if(session('success'))
        <div class="success">
            {{ session('success') }}
        </div>
    @endif

    @if($assignments->isEmpty())
        <p>No assignments found.</p>
    @else
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Title</th>
                    <th>Course</th>
                    <th>Deadline</th>
                    <th>Total Marks</th>
                    <th>Created At</th>
                    <th>Actions</th>
                </tr>
            </thead>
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

                        <form method="POST" action="{{ route('assignments.destroy', $assignment->id) }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit" onclick="return confirm('Are you sure you want to delete this assignment?')">Delete</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <br>
    <a href="{{ route('assignments.create') }}">Create New Assignment</a>
</body>
</html>