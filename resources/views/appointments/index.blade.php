<table>
<tr><th>ID</th><th>Resident</th><th>Date</th><th>Purpose</th><th>Status</th></tr>
@foreach($appointments as $a)
<tr>
<td>{{ $a->id }}</td>
<td>{{ $a->resident->full_name }}</td>
<td>{{ $a->appointment_date }}</td>
<td>{{ $a->purpose }}</td>
<td>{{ $a->status }}</td>
</tr>
@endforeach
</table>
