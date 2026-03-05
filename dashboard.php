<?php
include('php/db_connection.php');

// Get total students
$studentsResult = $conn->query("SELECT COUNT(*) AS total_students FROM students");
$totalStudents = $studentsResult->fetch_assoc()['total_students'];

// Get total payments
$paymentsResult = $conn->query("SELECT SUM(amount_paid) AS total_payments FROM payments");
$totalPayments = $paymentsResult->fetch_assoc()['total_payments'] ?? 0;

// Get total pending fees
$pendingResult = $conn->query("SELECT SUM(balance) AS total_pending FROM student_fees");
$totalPending = $pendingResult->fetch_assoc()['total_pending'] ?? 0;

// Get total payments grouped by fee name
$paymentPerFee = $conn->query("
    SELECT p.payment_for AS fee_name, SUM(p.amount_paid) AS total_paid
    FROM payments p
    GROUP BY p.payment_for
");

// Get pending summary grouped by fee name
$pendingPerFee = $conn->query("
    SELECT f.fee_name, SUM(sf.balance) AS total_pending
    FROM student_fees sf
    JOIN fees f ON sf.fee_id = f.id
    GROUP BY f.fee_name
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="css/dashboard.css">
</head>
<body class="dashboard-body">

    <!-- Sidebar -->
    <div class="sidebar">
        <h2>Admin Panel</h2>
        <ul>
            <li><a href="dashboard.php" class="active">Dashboard</a></li>
            <li><a href="manage_fees.php">Manage Fees</a></li>
            <li><a href="students.php">Students</a></li>
            <li><a href="payments.php">Payments</a></li>
            <li><a href="manage_users.php">Manage Users</a></li>
            <li><a href="index.html">Log Out</a></li>
        </ul>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <h1>Welcome, Admin!</h1>
        <p>Here you can manage the school fee and payment system.</p>

        <div class="summary-cards">
            <div class="card">
                <h3>Total Students</h3>
                <p><?= $totalStudents ?></p>
            </div>
            <div class="card">
                <h3>Total Payments</h3>
                <p>₱<?= number_format($totalPayments, 2) ?></p>
            </div>
            <div class="card">
                <h3>Pending Fees</h3>
                <p>₱<?= number_format($totalPending, 2) ?></p>
            </div>
        </div>

        <!-- Summary by Fee Name (Side by Side) -->
<div style="display: flex; gap: 40px; margin-top: 40px;">
    <!-- Payment Summary -->
    <div style="flex: 1;">
        <h2>Payment Fee Summary</h2>
        <table border="1" cellpadding="10" cellspacing="0" width="100%">
            <thead>
                <tr>
                    <th>Fee Name</th>
                    <th>Total Payments (₱)</th>
                </tr>
            </thead>
            <tbody>
                <?php $paymentPerFee->data_seek(0); while ($row = $paymentPerFee->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['fee_name']) ?></td>
                        <td><?= number_format($row['total_paid'], 2) ?></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>

    <!-- Pending Summary -->
    <div style="flex: 1;">
        <h2>Pending Fee Summary</h2>
        <table border="1" cellpadding="10" cellspacing="0" width="100%">
            <thead>
                <tr>
                    <th>Fee Name</th>
                    <th>Total Pending Fees (₱)</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $pendingPerFee->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['fee_name']) ?></td>
                        <td><?= number_format($row['total_pending'], 2) ?></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>