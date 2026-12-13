<h1>{{ $title }}</h1>

<p>Name: {{ $student->name }}</p>
<p>Age: {{ $student->age }}</p>

<h2>Courses</h2>
<ul>
    @foreach ($courses as $course)
        <li>{{ $course }}</li>
    @endforeach
</ul>
