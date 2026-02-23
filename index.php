<?php
session_start();
include 'db.php';

$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $pass = trim($_POST['password']);

    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if ($user && password_verify($pass, $user['password'])) {
        // Store user info in session
        $_SESSION['user'] = $user;

        // Redirect by role
        if ($user['role'] == 'farmer') {
            header('Location: farmer.php');
        } elseif ($user['role'] == 'buyer') {
            header('Location: buyer_dashboard.php');
        } elseif ($user['role'] == 'admin') {
            header('Location: admin.php');
        }
        exit();
    } else {
        $error = "Invalid email or password.";
    }
}
?>


<!DOCTYPE html>
<html>
<head>
    <title>Login - Crop Market</title>
    <link rel="stylesheet" href="assets/styles.css">
    <style>
        body {
    min-height: 100vh;
    background: 

    url('background.jpeg') no-repeat center center fixed;
    background-size: cover;
    display: flex;
    align-items: center;
    justify-content: center;
    font-family: 'Segoe UI', 'Roboto', Arial, sans-serif;
}
        .form-container {
            background: #fff;
            border-radius: 18px;
            box-shadow: 0 4px 24px rgba(30, 41, 59, 0.12);
            padding: 40px 32px 32px 32px;
            max-width: 400px;
            width: 100%;
            text-align: center;
        }
        .form-container h1 {
            color: #256029;
            font-size: 1.7em;
            margin-bottom: 8px;
            font-weight: 700;
        }
        .form-container h2 {
            color: #3a5a40;
            margin-bottom: 22px;
            font-weight: 600;
            font-size: 1.2em;
        }
        .form-container input[type="email"],
        .form-container input[type="password"] {
            width: 100%;
            padding: 13px 14px;
            margin: 10px 0;
            border: 1px solid #bcd0ee;
            border-radius: 8px;
            background: #f7fafc;
            font-size: 1em;
            transition: border 0.2s;
        }
        .form-container input:focus {
            border-color: #38b6ff;
            outline: none;
        }
        .form-container button {
            width: 100%;
            padding: 13px 0;
            background: linear-gradient(90deg, #38b6ff 0%, #4f8cff 100%);
            color: #fff;
            border: none;
            border-radius: 8px;
            font-size: 1.08em;
            font-weight: 600;
            margin-top: 12px;
            cursor: pointer;
            box-shadow: 0 2px 8px rgba(56, 182, 255, 0.08);
            transition: background 0.2s, box-shadow 0.2s;
        }
        .form-container button:hover {
            background: linear-gradient(90deg, #4f8cff 0%, #38b6ff 100%);
            box-shadow: 0 4px 16px rgba(56, 182, 255, 0.16);
        }
        .form-container .links {
            margin-top: 18px;
            font-size: 1em;
        }
        .form-container .links a {
            color: #38b6ff;
            text-decoration: none;
            margin: 0 6px;
            transition: color 0.2s;
        }
        .form-container .links a:hover {
            color: #2563eb;
            text-decoration: underline;
        }
        .form-container .error {
            color: #e74c3c;
            background: #ffeaea;
            border-radius: 7px;
            padding: 8px 0;
            margin-top: 14px;
            font-weight: 500;
        }
        @media (max-width: 500px) {
            .form-container { padding: 18px 4px; }
        }
    </style>
</head>
<body>
    <div class="form-container">
        <h1>Welcome to Crop Marketing System</h1>
        <h2>Login or create an account to proceed</h2>
        <form method="post">
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit">Login</button>
        </form>
        <div class="links">
            <a href="register.php">Create an account</a> | 
            <a href="forgot_password.php">Forgot password?</a>
        </div>
        <?php if (!empty($error)) echo "<div class='error'>$error</div>"; ?>
    </div>
</body>
</html>
