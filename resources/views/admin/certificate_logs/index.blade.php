<!DOCTYPE html>
<html>
<head>
    <title>Issued Certificates</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid #ccc;
            padding: 10px;
        }
        th {
            background: #f5f5f5;
        }
    </style>
</head>
<body>

<h2>Issued Certificates</h2>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Resident</th>
            <th>Certificate Type</th>
            <th>Issued At</th>
            <th>Issued By</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        @foreach($logs as $log)
            <tr>
                <td>{{ $log->id }}</td>
                <td>{{ $log->resident->full_name }}</td>
                <td>{{ ucfirst(str_replace('_', ' ', $log->certificate_type)) }}</td>
                <td>{{ $log->issued_at }}</td>
                <td>{{ $log->issued_by }}</td>
                <td>
                    <a href="/admin/certificate-logs/{{ $log->id }}/download">
                        Download PDF
                    </a>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>

<br>

{{ $logs->links() }}

</body>
</html>
