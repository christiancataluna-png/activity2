<h1>Student List</h1>

<table border="1">
    <tr>
        <th>Name</th>
        <th>Age</th>
        <th>Course</th>
    </tr>

    @foreach ($students as $student)
        <tr>
            <td>{{ $student->name }}</td>
            <td>{{ $student->age }}</td>
            <td>{{ $student->course->course_name ?? 'No Course' }}</td>
        </tr>
    @endforeach
</table>
