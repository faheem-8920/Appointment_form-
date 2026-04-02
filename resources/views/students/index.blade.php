<a href="/students/create">Add Student</a>

<table border="1">
<tr>
    <th>Name</th>
    <th>Email</th>
    <th>Phone</th>
    <th>Action</th>
</tr>

@foreach($students as $s)
<tr>
    <td>{{ $s->name }}</td>
    <td>{{ $s->email }}</td>
    <td>{{ $s->phone }}</td>
    <td>
        <a href="/students/edit/{{ $s->id }}">Edit</a> |
        <a href="/students/delete/{{ $s->id }}">Delete</a>
    </td>
</tr>
@endforeach
</table>
