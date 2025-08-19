<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Student Login Details</title>
</head>
<body>
    <h2>Welcome to Jyothi ERP!</h2>

    <p>Your account has been approved.</p>

    <p><strong>Login Details:</strong></p>
    <ul>
        <li><strong>Email:</strong> {{ $user->email }}</li>
        <li><strong>Password:</strong> {{ $password }}</li>
    </ul>

    <p>You can now log in at: <a href="{{ url('/') }}">{{ url('/') }}</a></p>

    <p>Regards,<br>Jyothi ERP Admin</p>
</body>
</html>
