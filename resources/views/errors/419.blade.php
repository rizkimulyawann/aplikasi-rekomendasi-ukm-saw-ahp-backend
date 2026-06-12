<!DOCTYPE html>
<html>
<head>
    <title>419 - Page Expired</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            background-color: #f5f5f5;
        }
        .container {
            text-align: center;
            padding: 40px;
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        h1 { color: #dc3545; margin-bottom: 10px; }
        p { color: #666; margin-bottom: 20px; }
        a {
            display: inline-block;
            padding: 10px 20px;
            background: #007bff;
            color: white;
            text-decoration: none;
            border-radius: 4px;
        }
        a:hover { background: #0056b3; }
    </style>
</head>
<body>
    <div class="container">
        <h1>419 - Page Expired</h1>
        <p>Your session has expired. Please refresh the page and try again.</p>
        <a href="javascript:history.back()">Go Back</a>
        <a href="{{ route('login') }}" style="margin-left: 10px;">Login</a>
    </div>
</body>
</html>








