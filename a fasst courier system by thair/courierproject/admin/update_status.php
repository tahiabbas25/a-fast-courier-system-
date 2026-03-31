<?php
session_start();
include '../config/db_connect.php';

if ($_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $awb_no = $_POST['awb_no'];
    $status = $_POST['status'];
    $remarks = $_POST['remarks'];

    $check_sql = "SELECT * FROM tracking WHERE awb_no='$awb_no'";
    $check_result = $conn->query($check_sql);

    if ($check_result->num_rows > 0) {
        $sql = "UPDATE tracking SET delivery_status='$status', remarks='$remarks' WHERE awb_no='$awb_no'";
    } else {
        $sql = "INSERT INTO tracking (awb_no, delivery_status, remarks) VALUES ('$awb_no', '$status', '$remarks')";
    }

    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Status updated!'); window.location='dashboard.php';</script>";
    } else {
        echo "Error: " . $conn->error;
    }
}

$awb = $_GET['awb'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Update Status - Admin</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <header>
        <nav>
            <div class="logo">Fast Courier - Admin</div>
            <ul>
                <li><a href="dashboard.php">Dashboard</a></li>
                <li><a href="../logout.php">Logout</a></li>
            </ul>
        </nav>
    </header>

    <section>
        <h2>Update Status for AWB: <?php echo $awb; ?></h2>
        <form action="update_status.php" method="POST">
            <input type="hidden" name="awb_no" value="<?php echo $awb; ?>">
            <label for="status">Delivery Status:</label>
            <select name="status" required style="padding: 0.8rem; margin-bottom: 1rem; border: 1px solid #ccc; border-radius: 4px;">
                <option value="Pending">Pending</option>
                <option value="In Transit">In Transit</option>
                <option value="Out for Delivery">Out for Delivery</option>
                <option value="Delivered">Delivered</option>
                <option value="Returned">Returned</option>
            </select>
            <label for="remarks">Remarks:</label>
            <textarea name="remarks" placeholder="Enter remarks" required></textarea>
            <button type="submit" class="btn">Update Status</button>
        </form>
    </section>

    <footer>
        <p>&copy; 2026 Fast Courier System by Thair. All Rights Reserved.</p>
    </footer>
</body>
</html>
