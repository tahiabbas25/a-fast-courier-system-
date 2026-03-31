<?php
session_start();
include '../config/db_connect.php';

if ($_SESSION['role'] != 'employee') {
    header("Location: ../login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_name = $_POST['user_name'];
    $address = $_POST['address'];
    $weight = $_POST['weight'];
    $price = $_POST['price'];
    $awb_no = "AWB" . rand(1000, 9999); // Simple AWB generation

    $sql = "INSERT INTO couriers (user_name, address, weight, price, awb_no) 
            VALUES ('$user_name', '$address', '$weight', '$price', '$awb_no')";

    if ($conn->query($sql) === TRUE) {
        $track_sql = "INSERT INTO tracking (awb_no, delivery_status, remarks) VALUES ('$awb_no', 'Pending', 'Courier registered.')";
        $conn->query($track_sql);
        echo "<script>alert('Courier booked! AWB No: $awb_no'); window.location='dashboard.php';</script>";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Employee Dashboard - Fast Courier</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <header>
        <nav>
            <div class="logo">Fast Courier - Employee</div>
            <ul>
                <li><a href="dashboard.php">Dashboard</a></li>
                <li><a href="../logout.php">Logout</a></li>
            </ul>
        </nav>
    </header>

    <section>
        <h2>Welcome, <?php echo $_SESSION['user_name']; ?></h2>
        
        <h3>Register New Courier</h3>
        <form action="dashboard.php" method="POST">
            <input type="text" name="user_name" placeholder="User Name" required>
            <textarea name="address" placeholder="Address" required></textarea>
            <input type="number" step="0.01" name="weight" placeholder="Weight (kg)" required>
            <input type="number" step="0.01" name="price" placeholder="Price ($)" required>
            <button type="submit" class="btn">Register Courier</button>
        </form>

        <h3>Track Courier</h3>
        <form action="../track_status.php" method="POST" style="flex-direction: row; margin-top: 1rem;">
            <input type="text" name="awb_no" placeholder="Enter AWB Number" required>
            <button type="submit" class="btn">Track</button>
        </form>
    </section>

    <footer>
        <p>&copy; 2026 Fast Courier System by Thair. All Rights Reserved.</p>
    </footer>
</body>
</html>
