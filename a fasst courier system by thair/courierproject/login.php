<?php
include 'config/db_connect.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $loginid = $_POST['loginid'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE loginid='$loginid' AND password='$password'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['user_name'] = $user['name'];

        if ($user['role'] == 'admin') {
            header("Location: admin/dashboard.php");
        } elseif ($user['role'] == 'employee') {
            header("Location: employee/dashboard.php");
        } else {
            header("Location: index.php");
        }
        exit();
    } else {
        echo "<script>alert('Invalid credentials!');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login - Fast Courier</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header>
        <nav>
            <div class="logo">Fast Courier</div>
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="register.php">Register</a></li>
            </ul>
        </nav>
    </header>

    <section class="form-container">
        <h2>Login</h2>
        <form action="login.php" method="POST">
            <input type="text" name="loginid" placeholder="Login ID" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit" class="btn">Login</button>
        </form>
    </section>

    <footer>
        <p>&copy; 2026 Fast Courier System by Thair. All Rights Reserved.</p>
    </footer>

    <script src="js/script.js"></script>
</body>
</html>
