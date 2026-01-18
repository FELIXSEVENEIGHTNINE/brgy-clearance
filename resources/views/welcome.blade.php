<!DOCTYPE html>
<html>
<head>
    <title>Barangay Clearance System</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            background: #f4f6f8;
        }
        header {
            background: #003366;
            color: white;
            padding: 20px;
            text-align: center;
        }
        .container {
            padding: 40px;
            max-width: 1000px;
            margin: auto;
        }
        .cards {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
        }
        .card {
            background: white;
            padding: 25px;
            border-radius: 6px;
            flex: 1;
            min-width: 250px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .card h3 {
            margin-top: 0;
        }
        .btn {
            display: inline-block;
            margin-top: 15px;
            padding: 10px 15px;
            background: #003366;
            color: white;
            text-decoration: none;
            border-radius: 4px;
        }
        footer {
            background: #eee;
            padding: 15px;
            text-align: center;
            font-size: 14px;
            margin-top: 40px;
        }
    </style>
</head>
<body>

<header>
    <h1>Barangay Clearance & Certificate System</h1>
    <p>Republic of the Philippines</p>
</header>

<div class="container">

    <h2>Welcome</h2>
    <p>
        This system allows residents to request official barangay certificates
        such as <strong>Barangay Clearance</strong>, <strong>Certificate of Residency</strong>,
        and <strong>Certificate of Indigency</strong>.
    </p>

    <div class="cards">

        <div class="card">
            <h3>Request a Certificate</h3>
            <p>
                Barangay residents may request official certificates online.
                Processing is faster and more convenient.
            </p>
            <a href="/certificates/request" class="btn">
                Request Certificate
            </a>
        </div>

        <div class="card">
            <h3>Barangay Office</h3>
            <p>
                Authorized barangay personnel can issue, track, and manage
                certificates through the admin dashboard.
            </p>
            <a href="/admin/certificate-logs" class="btn">
                Admin Dashboard
            </a>
        </div>

    </div>

</div>

<footer>
    <p>
        © {{ date('Y') }} Barangay Clearance System<br>
        Barangay ________, Municipality of ________
    </p>
</footer>

</body>
</html>
