<?php
include 'config/db_connect.php';

$awb_no = "";
$tracking_result = null;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $awb_no = $_POST['awb_no'];

    $sql = "SELECT c.user_name, c.address, t.delivery_status, t.remarks, t.updated_at 
            FROM couriers c 
            JOIN tracking t ON c.awb_no = t.awb_no 
            WHERE c.awb_no = '$awb_no'";
    $tracking_result = $conn->query($sql);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Track Courier - Fast Courier</title>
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

    <section>
        <h2>Tracking Details for AWB: <?php echo $awb_no; ?></h2>
        
        <?php if ($tracking_result && $tracking_result->num_rows > 0) { ?>
            <?php while($row = $tracking_result->fetch_assoc()) { ?>
                <div class="tracking-info">
                    <p><strong>User Name:</strong> <?php echo $row['user_name']; ?></p>
                    <p><strong>Address:</strong> <?php echo $row['address']; ?></p>
                    <p><strong>Status:</strong> <?php echo $row['delivery_status']; ?></p>
                    <p><strong>Remarks:</strong> <?php echo $row['remarks']; ?></p>
                    <p><strong>Last Updated:</strong> <?php echo $row['updated_at']; ?></p>
                </div>
            <?php } ?>
        <?php } else { ?>
            <p>No tracking information found for this AWB number.</p>
        <?php } ?>
        <br>
        <a href="index.php" class="btn">Back to Home</a>
    </section>

    <footer>
        <p>&copy; 2026 Fast Courier System by Thair. All Rights Reserved.</p>
    </footer>
</body>
</html>
