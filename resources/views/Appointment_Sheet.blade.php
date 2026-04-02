@foreach($rec as $r)
    <h3>{{ $r->name }}</h3>
    <p>Email: {{ $r->email }}</p>
    <p>Phone: {{ $r->phone }}</p>
    <p>Department: {{ $r->dr_department }}</p>
    <p>Doctor Name: {{ $r->dr_name }}</p>
    <p>Date: {{ $r->appointment_date }}</p>
@endforeach
