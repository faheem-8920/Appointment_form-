<form method="POST" action="/students/store">
    @csrf
    Name: <input type="text" name="name"><br>
    Email: <input type="email" name="email"><br>
    Phone: <input type="text" name="phone"><br>
    <button type="submit">Save</button>
</form>
