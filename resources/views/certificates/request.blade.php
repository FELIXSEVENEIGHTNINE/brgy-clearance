<!DOCTYPE html>
<html>
<head>
    <title>Barangay Clearance Request</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; }
        label { display: block; margin-top: 15px; }
        select, input, button {
            padding: 8px;
            width: 300px;
        }
        .success {
            background: #d4edda;
            padding: 10px;
            margin-bottom: 15px;
        }
    </style>
</head>
<body>

<h2>Barangay Clearance Request</h2>

@if(session('success'))
    <div class="success">
        {{ session('success') }}
    </div>
@endif

<form method="POST" action="/certificates/request">
    @csrf

    <label>Resident</label>
    <select name="resident_id" required>
        <option value="">-- Select Resident --</option>
        @foreach($residents as $resident)
            <option value="{{ $resident->id }}">
                {{ $resident->full_name }}
            </option>
        @endforeach
    </select>

    <label>Purpose</label>
    <input type="text" name="purpose" placeholder="e.g. Local Employment" required>

    <br><br>
    <button type="submit">Generate Clearance</button>
</form>

@if(session('file'))
    <p>
        <strong>Generated File:</strong><br>
        {{ session('file') }}
    </p>
@endif

</body>
</html>
