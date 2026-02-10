<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Student Details</title>
</head>
<body>
    <h2>Student Details</h2>

    <p><strong>Name:</strong> {{ $student->name }}</p>
    <p><strong>Age:</strong> {{ $student->age }}</p>
    <p><strong>Course:</strong> {{ $student->course->course_name ?? 'No Course' }}</p>

    <p>
        <a href="{{ route('students.edit', $student->id) }}">Edit</a>
    </p>

    <form method="POST" action="{{ route('students.destroy', $student->id) }}" onsubmit="return confirm('Delete this student?');">
        @csrf
        @method('DELETE')
        <button type="submit">Delete</button>
    </form>

    <p><a href="{{ route('students.index') }}">Back to list</a></p>
</body>
</html>