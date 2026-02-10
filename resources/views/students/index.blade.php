<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Student List</title>
</head>
<body>
    <h1>Student List</h1>

    <p><a href="{{ route('students.create') }}">Add New Student</a></p>

    <table border="1">
        <tr>
            <th>Name</th>
            <th>Age</th>
            <th>Course</th>
            <th>Actions</th>
        </tr>

        @foreach ($students as $student)
            <tr>
                <td>{{ $student->name }}</td>
                <td>{{ $student->age }}</td>
                <td>{{ $student->course->course_name ?? 'No Course' }}</td>
                <td>
                    <a href="{{ route('students.show', $student->id) }}">View</a> |
                    <a href="{{ route('students.edit', $student->id) }}">Edit</a> |
                    <form style="display:inline" method="POST" action="{{ route('students.destroy', $student->id) }}" onsubmit="return confirm('Delete this student?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit">Delete</button>
                    </form>
                </td>
            </tr>
        @endforeach
    </table>
</body>
</html>
