<?php
session_start();
include "connect.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $Email = mysqli_real_escape_string($conn, $_POST['Email']);
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE Email = '$Email'";
    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0) {
        $users = $result->fetch_assoc();
        if (password_verify($password, $users['password'])) {
            $_SESSION['Fullname'] = $users['Fullname'];
            header("Location: index.php");
            exit();
        } else {
            $error = "Incorrect Password";
        }
    } else {
        $error = "NO USER WITH THIS EMAIL";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Login - Lost & Found Service</title>
    <link rel="stylesheet" href="registerstyle.css">
</head>

<body>

    <header class="topbar">
        <div class="brand"> <img src="main logo.png" alt="I Found logo" class="logo">
            <div class="brand-text">
                <h1>I Found</h1>
                <p>Locate. Report. Resolve.</p>
            </div>
        </div>
        <nav class="main-nav">

            <button class="btn sign"><a href="index.php">Home</a></button>
        </nav>
    </header>
    <main>
        <div class="container">
            <section class="welcome-section">
                <div class="welcome-text">
                    <h2>Welcome to Our Lost and Found Website!</h2>
                    <p>Easily report lost items and search for found belongings.</p>
                </div>
            </section>
            <section class="login-section">
                <h2>Login</h2>
                <?php if (isset($error)) echo "<p style='color:red;'>$error</p>"; ?>
                <form method="POST" autocomplete="off">
                    <div class="form-control">
                        <label for="Email">Email</label>
                        <input type="email" name="Email" id="Email" required>
                    </div>
                    <div class="form-control">
                        <label for="password">Password</label>
                        <input type="password" name="password" id="password" required>
                    </div>
                    <div class="button-group">
                        <button type="submit">Login</button>
                        <a href="register.php"><button type="button">Register</button></a>
                    </div>
                    <a class="forgot" href="#">Forgot Password?</a>
                </form>
            </section>
        </div>
    </main>
    <footer>

        <div class="footer-section">
            <h3>Help</h3>
            <a href="/support">Customer Support</a>
            <a href="/terms">Terms & Conditions</a>
            <a href="/privacy">Privacy Policy</a>
        </div>
        <div class="footer-section">
            <p>@Copyright 2025 Lost and Found <br>All Right Reserved </p>

        </div>
        <div class="footer-section">
            <h3>Links</h3>
            <a href="https://linkedin.com">LinkedIn</a>
            <a href="https://facebook.com">Facebook</a>
            <a href="https://youtube.com">YouTube</a>
            <a href="/about">About Us</a>
        </div>

    </footer>
</body>

</html>