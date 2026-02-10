<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Edit Student</title>
</head>
<body>
    <h2>Edit Student</h2>

    @if ($errors->any())
        <div>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('students.update', $student->id) }}">
        @csrf
        @method('PUT')
        <div>
            <label>Name</label>
            <input type="text" name="name" value="{{ old('name', $student->name) }}">
        </div>
        <div>
            <label>Age</label>
            <input type="number" name="age" value="{{ old('age', $student->age) }}">
        </div>
        <div>
            <label>Course</label>
            <select name="course_id">
                @foreach($courses as $course)
                    <option value="{{ $course->id }}" {{ $student->course_id == $course->id ? 'selected' : '' }}>{{ $course->course_name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <button type="submit">Update</button>
        </div>
    </form>

    <p><a href="{{ route('students.index') }}">Back to list</a></p>
</body>
</html>