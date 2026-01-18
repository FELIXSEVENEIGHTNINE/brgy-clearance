<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Barangay Clearance</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            margin: 40px;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
        }
        .header h2, .header h3 {
            margin: 0;
        }
        .content {
            text-align: justify;
            line-height: 1.8;
        }
        .signature {
            margin-top: 60px;
            text-align: right;
        }
    </style>
</head>
<body>

<div class="header">
    <h3>Republic of the Philippines</h3>
    <h3>Province of __________</h3>
    <h3>Municipality of __________</h3>
    <h2><strong>BARANGAY __________</strong></h2>
    <hr>
    <h2>BARANGAY CLEARANCE</h2>
</div>

<div class="content">
    <p>
        This is to certify that <strong>{{ $resident->full_name }}</strong>,
        of legal age, Filipino, and currently residing at
        <strong>{{ $resident->address }}</strong>,
        is known to be of good moral character and law-abiding citizen of this barangay.
    </p>

    <p>
        This certification is issued upon the request of the above-named person
        for <strong>{{ $purpose }}</strong>.
    </p>

    <p>
        Issued this <strong>{{ now()->format('jS') }}</strong> day of
        <strong>{{ now()->format('F Y') }}</strong>
        at Barangay __________.
    </p>
</div>

<div class="signature">
    <p><strong>__________________________</strong></p>
    <p>Barangay Captain</p>
</div>

</body>
</html>
