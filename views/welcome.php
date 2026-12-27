<!DOCTYPE html>
<html lang="en">
<head>
    <title>StrayCare Center - Login</title>
    <style>
        body {
            margin: 0;
            padding: 20px;
            background: #f5f8f5;
            color: #26382b;
            font-family: Arial, sans-serif;
            text-align: center;
        }
        .login-box {
            max-width: 450px;
            margin: 100px auto;
            padding: 30px 20px;
            background: white;
            border: 1px solid #cbd9ce;
            border-radius: 8px;
        }
        h1 {
            color: #245b38;
            background: #dceedd;
            padding: 18px;
            border-radius: 5px;
        }
        button {
            padding: 11px 30px;
            background: #397b50;
            color: white;
            border: 0;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
        }
        button:hover { background: #285f3b; }
    </style>
</head>
<body>

<div class="login-box">
    <h1>Welcome to StrayCare Center</h1>
    <p>Click the button below to continue.</p>

    <form action="controllers/home.php" method="get">
        <button type="submit">Login</button>
    </form>
</div>

</body>
</html>
