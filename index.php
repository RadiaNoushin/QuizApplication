<?php
$errorcredentials = '';
if (isset($_GET['error']) && $_GET['error'] === 'Invalid_credentials') {
    $errorcredentials = 'Your credentials are invalid';
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #e9ecef;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .container {
            background-color: #ffffff;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            width: 360px;
            max-width: 100%;
            box-sizing: border-box;
        }
        h2 {
            text-align: center;
            color: #333;
            margin-bottom: 20px;
        }
        h3 {
            color: #dc3545;
            text-align: center;
            margin: 0 0 20px 0;
        }
        form {
            display: flex;
            flex-direction: column;
        }
        label {
            margin-bottom: 5px;
            color: #495057;
        }
        input[type="text"], input[type="password"] {
            padding: 12px;
            margin-bottom: 15px;
            border: 1px solid #ced4da;
            border-radius: 8px;
            width: 100%;
            box-sizing: border-box;
        }
        .checkbox-label {
            display: flex;
            align-items: center;
            margin-bottom: 15px;
        }
        .checkbox-label input[type="checkbox"] {
            margin-right: 8px;
        }
        .form-links {
            display: flex;
            justify-content: space-between;
            margin-bottom: 20px;
        }
        .form-links a {
            color: #007bff;
            text-decoration: none;
        }
        .form-links a:hover {
            text-decoration: underline;
        }
        .button-group {
            display: flex;
            justify-content: space-between;
        }
        .button-group input[type="submit"], .button-group button {
            background-color: #007bff;
            color: #ffffff;
            border: none;
            padding: 12px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
            width: 48%;
        }
        .button-group input[type="submit"]:hover, .button-group button:hover {
            background-color: #0056b3;
        }
        .button-group button {
            background-color: #6c757d;
        }
        .button-group button:hover {
            background-color: #5a6268;
        }
    </style>
</head>
<body>
    <div class="container">
        <h3><?php echo htmlspecialchars($errorcredentials); ?></h3>
        <h2>Login to Your Account</h2>
        <form action="login.php" method="get">
            <label for="email">Email:</label>
            <input type="text" id="email" name="email" required>
            <label for="password">Password:</label>
            <input type="password" id="password" name="password" required>

            <div class="checkbox-label">
                <input type="checkbox" id="remember" name="remember_me">
                <label for="remember">Remember me</label>
            </div>

            <div class="form-links">
                <a href="#">Forgot password?</a>
            </div>

            <div class="button-group">
                <input type="submit" value="Login">
                <button type="button" onclick="window.location.href='index.php';">Cancel</button>
            </div>
        </form>
    </div>
</body>
</html>
