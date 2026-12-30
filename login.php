<!DOCTYPE html>
<html>
<head>
    <title>Oakwood Login</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
</head>

<body>

<h1>Oakwood Boarding Institute</h1>
<h2>Login Portal</h2>

<form action="login_process.php" method="POST">

    <label>Email Address:</label><br>
    <input type="email" name="email" required>

    <br><br>

    <label>Password:</label><br>
    <input type="password" name="password" required>

    <br><br>

    <label>Login As:</label><br>

    <select name="role" required>
        <option value="">Select Role</option>
        <option value="warden">Warden</option>
        <option value="student">Student</option>
        <option value="parent">Parent</option>
    </select>

    <br><br>

    <button type="submit">Login</button>

</form>

</body>
</html>