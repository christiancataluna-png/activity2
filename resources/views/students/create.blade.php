<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Create Student</title>
</head>
<body>
    <h2>Create Student</h2>

    @if ($errors->any())
        <div>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('students.store') }}">
        @csrf
        <div>
            <label>Name</label>
            <input type="text" name="name" value="{{ old('name') }}">
        </div>
        <div>
            <label>Age</label>
            <input type="number" name="age" value="{{ old('age') }}">
        </div>
        <div>
            <label>Course</label>
            <select name="course_id">
                @foreach($courses as $course)
                    <option value="{{ $course->id }}">{{ $course->course_name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <button type="submit">Create</button>
        </div>
    </form>

    <p><a href="{{ route('students.index') }}">Back to list</a></p>
</body>
</html>