<form method="POST" action="/admin/appointments">
    @csrf
    <select name="resident_id" required>
        @foreach($residents as $resident)
        <option value="{{ $resident->id }}">{{ $resident->full_name }}</option>
        @endforeach
    </select>
    <input type="datetime-local" name="appointment_date" required>
    <input type="text" name="purpose" placeholder="Purpose" required>
    <button type="submit">Schedule</button>
</form>
