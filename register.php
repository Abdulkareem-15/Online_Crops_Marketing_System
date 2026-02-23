<?php
include 'db.php';

$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $role = $_POST['role'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $stmt = $conn->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $name, $email, $password, $role);

    if ($stmt->execute()) {
        header('Location: index.php');
    } else {
        $error = "Email already exists.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Register - Crop Market</title>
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
        .form-container input[type="text"],
        .form-container input[type="email"],
        .form-container input[type="password"],
        .form-container select {
            width: 100%;
            padding: 13px 14px;
            margin: 10px 0;
            border: 1px solid #bcd0ee;
            border-radius: 8px;
            background: #f7fafc;
            font-size: 1em;
            transition: border 0.2s;
        }
        .form-container input:focus,
        .form-container select:focus {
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
        <h2>Create an account to get started</h2>
        <form method="post">
            <input type="text" name="name" placeholder="Full Name" required>
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>
            <select name="role" required>
                <option value="">Select Role</option>
                <option value="farmer">Farmer</option>
                <option value="buyer">Buyer</option>
                <option value="admin">Admin</option>
            </select>
            <button type="submit">Register</button>
        </form>
        <div class="links">
            <a href="index.php">Already have an account? Login</a>
        </div>
        <?php if (!empty($error)) echo "<div class='error'>$error</div>"; ?>
    </div>
</body>
</html>
