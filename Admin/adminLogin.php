<?php
session_start();

if (isset($_SESSION['adminuser']) || (isset($_COOKIE['adminEmail']) && isset($_COOKIE['adminPass']))) {
    header('location:dashboard.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<title>Admin Login - Learning Platform</title>

<!-- Google Fonts: Poppins -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet" />

<!-- Bootstrap 5 CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />

<style>
    body, html {
        height: 100%;
        margin: 0;
        font-family: 'Poppins', sans-serif;
        background: linear-gradient(135deg, #dbeafe, #eff6ff);
        display: flex;
        justify-content: center;
        align-items: center;
        font-size: 15px;
        color: #1e293b;
    }

    .login-card {
        background: #ffffff;
        border-radius: 18px;
        box-shadow: 0 10px 25px rgba(37, 99, 235, 0.15);
        width: 360px;
        padding: 2.5rem 2rem;
        text-align: center;
    }

    .login-card h2 {
        color: #2563eb;
        margin-bottom: 1.5rem;
        font-weight: 600;
        font-size: 1.7rem;
        letter-spacing: 0.02em;
    }

    .login-card p {
        color: #475569;
        margin-top: 0.5rem;
        margin-bottom: 1.8rem;
        font-weight: 500;
        font-size: 0.95rem;
        letter-spacing: 0.01em;
    }

    input[type="email"],
    input[type="password"] {
        width: 100%;
        padding: 11px 14px;
        margin-bottom: 1.1rem;
        border: 1.5px solid #cbd5e1;
        border-radius: 12px;
        font-size: 1rem;
        font-weight: 400;
        letter-spacing: 0.015em;
        transition: border-color 0.3s ease;
    }

    input[type="email"]:focus,
    input[type="password"]:focus {
        outline: none;
        border-color: #2563eb;
        box-shadow: 0 0 7px rgba(37, 99, 235, 0.3);
    }

    input[type="submit"] {
        background-color: #2563eb;
        color: white;
        border: none;
        padding: 13px 0;
        font-size: 0.95rem;
        font-weight: 600;
        border-radius: 14px;
        cursor: pointer;
        width: 100%;
        transition: background-color 0.3s ease;
        letter-spacing: 0.02em;
        margin-bottom: 1.6rem;
    }

    input[type="submit"]:hover {
        background-color: #1e40af;
    }

    .button-container {
        display: flex;
        justify-content: center;
        gap: 18px;
        flex-wrap: wrap;
    }

    .btn-link {
        background-color: #d1d5db;
        color: #374151;
        border: none;
        padding: 12px 28px;
        border-radius: 14px;
        font-size: 0.95rem;
        font-weight: 600;
        cursor: pointer;
        text-decoration: none;
        user-select: none;
        transition: background-color 0.3s ease, color 0.3s ease, box-shadow 0.3s ease;
        display: inline-block;
        min-width: 140px;
        text-align: center;
    }

    .btn-link:hover {
        background-color: #cbd5e1;
        box-shadow: 0 4px 8px rgba(37, 99, 235, 0.2);
    }

    .btn-link:active {
        background-color: #2563eb;
        color: white;
    }

    .alert {
        font-size: 0.9rem;
        padding: 0.5rem 1rem;
        margin-bottom: 1.25rem;
        font-weight: 600;
        letter-spacing: 0.015em;
    }
</style>
</head>
<body>

<div class="login-card shadow">
    <h2>Welcome Admin</h2>

    <form action="dashboard.php" method="POST" autocomplete="off">
        <input name="adminEmail" type="email" placeholder="Email" required />
        <input name="adminPass" type="password" placeholder="Password" required />

        <p>Please enter your email and password</p>

        <input type="submit" name="adminLogin" value="Login" />
    </form>

    <?php if (isset($_GET['error'])): ?>
        <div class="alert alert-danger" role="alert">
            Invalid username or password.
        </div>
    <?php endif; ?>

    <div class="button-container">
        <a href="../welcomePage.php" class="btn-link" role="button">Not the admin?</a>
    </div>
</div>

</body>
</html>
