<?php
include 'config/db_connect.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $contact = $_POST['contact'];
    $loginid = $_POST['loginid'];
    $password = $_POST['password']; // In production, use password_hash
    $role = $_POST['role'];

    $sql = "INSERT INTO users (name, email, contact, loginid, password, role) 
            VALUES ('$name', '$email', '$contact', '$loginid', '$password', '$role')";

    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Registration successful!'); window.location='login.php';</script>";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register - Fast Courier</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header>
        <nav>
            <div class="logo">Fast Courier</div>
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="login.php">Login</a></li>
            </ul>
        </nav>
    </header>

    <section class="form-container">
        <h2>Register</h2>
        <form id="register-form" action="register.php" method="POST">
            <input type="text" name="name" placeholder="Full Name" required>
            <input type="email" name="email" placeholder="Email Address" required>
            <input type="text" name="contact" placeholder="Contact Number" required>
            <input type="text" name="loginid" placeholder="Login ID" required>
            <input type="password" name="password" placeholder="Password" required>
            <select name="role" required style="padding: 0.8rem; border-radius: 4px; border: 1px solid #ccc;">
                <option value="customer">Customer</option>
                <option value="employee">Employee</option>
            </select>
            <button type="submit" class="btn">Register</button>
        </form>
    </section>

    <footer>
        <p>&copy; 2026 Fast Courier System by Thair. All Rights Reserved.</p>
    </footer>

    <script src="js/script.js"></script>
</body>
</html>
