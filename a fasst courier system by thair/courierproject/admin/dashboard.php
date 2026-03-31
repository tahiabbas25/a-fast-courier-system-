<?php
session_start();
include '../config/db_connect.php';

if ($_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

// Fetch couriers
$courier_sql = "SELECT * FROM couriers";
$courier_result = $conn->query($courier_sql);

// Fetch employees
$employee_sql = "SELECT * FROM users WHERE role='employee'";
$employee_result = $conn->query($employee_sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard - Fast Courier</title>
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
        <h2>Welcome, <?php echo $_SESSION['user_name']; ?></h2>
        
        <h3>Employees Management</h3>
        <table border="1" width="100%" style="border-collapse: collapse; text-align: left;">
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Contact</th>
                <th>Login ID</th>
            </tr>
            <?php while($emp = $employee_result->fetch_assoc()) { ?>
            <tr>
                <td><?php echo $emp['name']; ?></td>
                <td><?php echo $emp['email']; ?></td>
                <td><?php echo $emp['contact']; ?></td>
                <td><?php echo $emp['loginid']; ?></td>
            </tr>
            <?php } ?>
        </table>
        <br>
        <a href="../register.php" class="btn">Add New Employee</a>

        <h3>Manage Couriers</h3>
        <table border="1" width="100%" style="border-collapse: collapse; text-align: left; margin-top: 1rem;">
            <tr>
                <th>AWB No</th>
                <th>User Name</th>
                <th>Address</th>
                <th>Weight (kg)</th>
                <th>Price ($)</th>
                <th>Action</th>
            </tr>
            <?php while($courier = $courier_result->fetch_assoc()) { ?>
            <tr>
                <td><?php echo $courier['awb_no']; ?></td>
                <td><?php echo $courier['user_name']; ?></td>
                <td><?php echo $courier['address']; ?></td>
                <td><?php echo $courier['weight']; ?></td>
                <td><?php echo $courier['price']; ?></td>
                <td>
                    <a href="update_status.php?awb=<?php echo $courier['awb_no']; ?>">Update Status</a>
                </td>
            </tr>
            <?php } ?>
        </table>
    </section>

    <footer>
        <p>&copy; 2026 Fast Courier System by Thair. All Rights Reserved.</p>
    </footer>
</body>
</html>
