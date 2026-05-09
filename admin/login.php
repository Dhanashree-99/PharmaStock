<?php
session_start(); // Start the security session
require_once '../includes/db_connect.php';

$error = "";

// If the user submits the login form
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    // Find the user in the database
    $stmt = $pdo->prepare("SELECT * FROM admins WHERE username = :user");
    $stmt->execute([':user' => $username]);
    $admin = $stmt->fetch(PDO::FETCH_ASSOC);

    // Check if user exists AND the password matches the scrambled hash
    if ($admin && password_verify($password, $admin['password_hash'])) {
        // Success! Give them the secret VIP wristband
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_username'] = $admin['username'];

        // ---> THIS IS THE LINE THAT CHANGED <---
        // Send them to the new master admin panel!
        header("Location: admin.php");
        exit;
    } else {
        $error = "Invalid username or password!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Admin Login - PharmaStock</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-image: url("bgimg.jpg");
            background-size: cover;
            /* fills entire screen */
            background-position: center;
            /* center the image */
            background-repeat: no-repeat;
            /* no repeat */
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .login-card {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
            width: 350px;
            text-align: center;
        }

        h2 {
            margin-bottom: 20px;
            color: #2d3748;
        }

        input {
            width: 100%;
            padding: 12px;
            margin-bottom: 15px;
            border: 1px solid #cbd5e0;
            border-radius: 4px;
            box-sizing: border-box;
        }

        button {
            width: 100%;
            padding: 12px;
            background: #3182ce;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-weight: bold;
            font-size: 16px;
        }

        button:hover {
            background: #2b6cb0;
        }

        .error {
            color: #e53e3e;
            margin-bottom: 15px;
            font-weight: bold;
        }
    </style>
</head>

<body>

    <div class="login-card">
       <h2 style="white-space: nowrap; margin-left: 0px; margin-top: 20px; font-size: 32px; font-weight: 600; font-family: Arial, sans-serif;">
        <span>➕</span><span style="color: #48bb78;">Pharma</span><span style="color: #00BFFF;">Stock</span>
</h2>
        <?php if ($error): ?>
            <div class="error"><?= $error ?></div>
        <?php endif; ?>
        <form method="POST" action="login.php">
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit">Login</button>
        </form>
    </div>

</body>

</html>