<form method="POST" action="/students/update/{{ $student->id }}">
    @csrf
    Name: <input type="text" name="name" value="{{ $student->name }}"><br>
    Email: <input type="email" name="email" value="{{ $student->email }}"><br>
    Phone: <input type="text" name="phone" value="{{ $student->phone }}"><br>
    <button type="submit">Update</button>
</form>
