<?php
include('php/db_connection.php');

// Fetch students
$students_sql = "SELECT * FROM students";
$students_result = $conn->query($students_sql);

// Fetch payments
// Fetch payments
$payments_sql = "
SELECT 
    p.*, 
    s.student_name, 
    s.course, 
    s.year_level,
    s.section,
    p.payment_for AS fee_name,
    p.semester
FROM payments p
JOIN students s ON p.student_id = s.student_id
ORDER BY p.date_paid DESC";

$payments_result = $conn->query($payments_sql);

// Message
$message = $_GET['message'] ?? '';

$fees_result = $conn->query("SELECT * FROM fees");

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Payments - Admin Dashboard</title>
    <link rel="stylesheet" href="css/dashboard.css">
    <style>
        
        .form-container, .table-container {
            margin-bottom: 20px;
            padding: 20px;
            border: 1px solid #ccc;
            border-radius: 8px;
            background-color: #f9f9f9;
        }
        .form-container h3, .table-container h3 {
            font-size: 22px;
            margin-bottom: 15px;
        }
        .form-container label {
            display: block;
            margin: 8px 0 5px;
            font-weight: bold;
        }
        .form-container input, .form-container select {
            width: 100%;
            padding: 10px;
            margin-bottom: 12px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        .form-container button {
            padding: 10px 15px;
            border: none;
            border-radius: 4px;
            font-size: 16px;
        }
        .form-container .submit-btn {
            background-color: #28a745;
            color: white;
        }
        .form-container .cancel-btn {
            background-color: #6c757d;
            color: white;
        }
        .message {
            background-color: #d4edda;
            padding: 10px;
            color: #155724;
            margin-bottom: 20px;
            border: 1px solid #c3e6cb;
            border-radius: 5px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        table th, table td {
            border: 1px solid #ddd;
            padding: 10px;
        }
        table th {
            background-color: #f1f1f1;
        }
        .actions {
    display: flex;
    gap: 6px;
    justify-content: center;
    align-items: center;
    flex-wrap: wrap;
}

.actions button {
    padding: 6px 10px;
    font-size: 14px;
    border: none;
    border-radius: 4px;
    color: white;
    cursor: pointer;
    min-width: 70px;
    text-align: center;
}

.edit-btn { background-color: #007bff; }
.edit-btn:hover { background-color: #0056b3; }

.delete-btn { background-color: #dc3545; }
.delete-btn:hover { background-color: #c82333; }
        
.modal-overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100vw;
    height: 100vh;
    background: rgba(0,0,0,0.6);
    display: flex;
    justify-content: center;
    align-items: center;
    z-index: 999;
}

.modal-content {
    background: white;
    padding: 25px;
    border-radius: 10px;
    width: 90%;
    max-width: 500px;
    box-shadow: 0 0 10px rgba(0,0,0,0.3);
    animation: fadeIn 0.3s ease;
    margin: auto;
}


@keyframes fadeIn {
    from { opacity: 0; transform: scale(0.95); }
    to { opacity: 1; transform: scale(1); }
}


.modal-content h2 {
    text-align: center;
    margin-bottom: 20px;
}

.modal-content label {
    display: block;
    margin-top: 12px;
    font-weight: bold;
}

.modal-content input,
.modal-content select {
    width: 100%;
    padding: 10px;
    margin-top: 5px;
    border-radius: 4px;
    border: 1px solid #ccc;
}

.modal-buttons {
    text-align: right;
    margin-top: 20px;
}

.submit-btn {
    background-color: #28a745;
    color: white;
    border: none;
    padding: 10px 18px;
    border-radius: 4px;
}

.cancel-btn {
    background-color: #6c757d;
    color: white;
    padding: 10px 18px;
    margin-left: 10px;
    border: none;
    border-radius: 4px;
}

    </style>
</head>
<body class="dashboard-body">

<!-- Sidebar -->
<div class="sidebar">
    <h2>Admin Panel</h2>
    <ul>
    <li><a href="dashboard.php">Dashboard</a></li>
        <li><a href="manage_fees.php">Manage Fees</a></li>
        <li><a href="students.php">Students</a></li>
        <li><a href="payments.php">Payments</a></li>
        <li><a href="manage_users.php" class="active">Manage Users</a></li>
        <li><a href="index.html">Log Out</a></li>
    </ul>
</div>

<!-- Main Content -->
<div class="main-content">
    <h1>Payments</h1>

    <?php if ($message): ?>
        <p class="message"><?= htmlspecialchars($message) ?></p>
    <?php endif; ?>

    <!-- Add Payment Form -->
<div class="form-container">
    <h3>Add Payment</h3>
    <form action="php/add_payment.php" method="POST">
    <label for="student_id">Select Student</label>
<select name="student_id" id="studentSelect" required>
    <option value="">-- Select Student --</option>
    <?php
    // Reset result pointer if already used above
    $students_result->data_seek(0);
    while($student = $students_result->fetch_assoc()):
        $selected = ($student['student_id'] == ($_GET['student_id'] ?? '')) ? 'selected' : '';
    ?>
        <option value="<?= $student['student_id'] ?>" <?= $selected ?>>
            <?= $student['student_name'] ?> (<?= $student['student_id'] ?>)
        </option>
    <?php endwhile; ?>
</select>

<script>
document.getElementById("studentSelect").addEventListener("change", function () {
    const studentId = this.value;
    if (studentId) {
        window.location.href = "payments.php?student_id=" + studentId;
    }
});
$selected = ($student['student_id'] == ($_GET['student_id'] ?? '')) ? 'selected' : '';
</script>


        <label for="payment_for">Select Fee</label>
    <?php
    include('php/db_connection.php');

    $student_id = $_GET['student_id'] ?? '';
    $student_stmt = $conn->prepare("SELECT year_level, course FROM students WHERE student_id = ?");
    $student_stmt->bind_param("s", $student_id);
    $student_stmt->execute();
    $student_result = $student_stmt->get_result();
    $student_data = $student_result->fetch_assoc();
    $year = $student_data['year_level'] ?? '';
    $course = $student_data['course'] ?? '';

    $fees_stmt = $conn->prepare("SELECT id, fee_name FROM fees WHERE year_level = ? AND course = ?");
    $fees_stmt->bind_param("ss", $year, $course);
    $fees_stmt->execute();
    $fees_result = $fees_stmt->get_result();

    echo '<select name="payment_for" required>';
    echo '<option value="">-- Select Fee --</option>';
    while ($fee = $fees_result->fetch_assoc()) {
        echo "<option value='{$fee['id']}'>{$fee['fee_name']}</option>";
    }
    echo '</select>';
    ?>

        <label for="semester">Semester</label>
        <select name="semester" required>
    <option value="">-- Select Student --</option>
    <option value="1st Semester">1st Semester</option>
    <option value="2nd Semester">2nd Semester</option>
        </select>

        <label for="amount_paid">Amount Paid</label>
        <input type="number" name="amount_paid" step="0.01" required>

        <label for="payment_method">Payment Method</label>
        <select name="payment_method" required>
            <option value="">-- Select Method --</option>
            <option value="Cash">Cash</option>
            <option value="GCash">GCash</option>
            <option value="Maya">Maya</option>
            <option value="Hello Money">Hello Money</option>
        </select>

        <label for="reference_no">Reference No. (if online)</label>
        <input type="text" name="reference_no">

        <button type="submit" class="submit-btn">Add Payment</button>
    </form>
</div>


    <!-- Payments Table -->
<div class="table-container">
<div class="header-bar" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; width: 100%; margin-bottom: 15px; gap: 10px;">
    <h3 style="margin: 0;">Payment Records</h3>

    <div style="display: flex; gap: 10px; align-items: center;">
        <select id="filterCourse" style="padding: 6px 12px; border: 1px solid #ccc; border-radius: 6px;">
            <option value="">All Courses</option>
            <?php
            $course_query = $conn->query("SELECT DISTINCT course FROM students ORDER BY course ASC");
            while ($course = $course_query->fetch_assoc()) {
                echo "<option value='" . htmlspecialchars($course['course']) . "'>" . htmlspecialchars($course['course']) . "</option>";
            }
            ?>
        </select>

        <select id="filterYear" style="padding: 6px 12px; border: 1px solid #ccc; border-radius: 6px;">
            <option value="">All Years</option>
            <?php
            $year_query = $conn->query("SELECT DISTINCT year_level FROM students ORDER BY year_level ASC");
            while ($year = $year_query->fetch_assoc()) {
                echo "<option value='" . htmlspecialchars($year['year_level']) . "'>" . htmlspecialchars($year['year_level']) . "</option>";
            }
            ?>
        </select>

        <input type="text" id="paymentSearch" placeholder="Search student..." style="padding: 6px 12px; border: 1px solid #ccc; border-radius: 6px; width: 200px;">
    </div>
</div>

    <table>
        <thead>
            <tr>
                <th>Date</th>
                <th>Student ID</th>
                <th>Name</th>
                <th>Course</th>
                <th>Year</th>
                <th>Section</th>
                <th>Fee Name</th>
                <th>Amount Paid</th>
                <th>Method</th>
                <th>Reference No.</th>
                <th>Semester</th> <!-- Add Semester Column -->
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($payments_result->num_rows > 0): ?>
                <?php while($payment = $payments_result->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars($payment['date_paid']) ?></td>
                        <td><?= htmlspecialchars($payment['student_id']) ?></td>
                        <td><?= htmlspecialchars($payment['student_name']) ?></td>
                        <td><?= htmlspecialchars($payment['course']) ?></td>
                        <td><?= htmlspecialchars($payment['year_level']) ?></td>
                        <td><?= htmlspecialchars($payment['section']) ?></td>
                        <td><?= htmlspecialchars($payment['fee_name']) ?></td>
                        <td>₱<?= number_format($payment['amount_paid'], 2) ?></td>
                        <td><?= htmlspecialchars($payment['payment_method']) ?></td>
                        <td><?= htmlspecialchars($payment['reference_no']) ?></td>
                        <td><?= htmlspecialchars($payment['semester']) ?></td> <!-- Display Semester -->
                        <!-- Edit and Delete Actions -->
                        <td class="actions">
                        <button class="edit-btn" onclick="openEditModal(<?= $payment['id'] ?>, '<?= htmlspecialchars($payment['student_name'], ENT_QUOTES) ?>', '<?= htmlspecialchars($payment['fee_name'], ENT_QUOTES) ?>', <?= $payment['amount_paid'] ?>, '<?= htmlspecialchars($payment['payment_method'], ENT_QUOTES) ?>', '<?= htmlspecialchars($payment['reference_no'], ENT_QUOTES) ?>')">Edit</button>
                            <a href="php/delete_payment.php?id=<?= $payment['id'] ?>" onclick="return confirm('Are you sure?')">
                                <button class="delete-btn">Delete</button>
                            </a>
                            <a href="php/receipt.php?id=<?= $payment['id'] ?>" target="_blank">
                                <button class="submit-btn">Receipt</button>
                            </a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="11">No payments found.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

</div>

<!-- Edit Modal -->
<div id="editModal" class="modal-overlay" style="display: none;">
    <div class="modal-content">
        <h2>Edit Payment</h2>
        <form id="editForm" action="php/update_payment.php" method="POST">
            <input type="hidden" name="id" id="edit-id">

            <label for="edit-student">Student</label>
            <input type="text" id="edit-student" disabled>

            <label for="edit-fee">Fee</label>
            <input type="text" id="edit-fee" disabled>

            <label for="edit-amount">Amount Paid</label>
            <input type="number" name="amount_paid" id="edit-amount" required>

            <label for="edit-method">Payment Method</label>
            <select name="payment_method" id="edit-method" required>
                <option value="Cash">Cash</option>
                <option value="GCash">GCash</option>
                <option value="Maya">Maya</option>
                <option value="Hello Money">Hello Money</option>
            </select>

            <label for="edit-reference">Reference No.</label>
            <input type="text" name="reference_no" id="edit-reference">

            <label for="edit-semester">Semester</label>
<select name="semester" id="edit-semester" required>
<option value="">-- Select Student --</option>
    <option value="1st Semester">1st Semester</option>
    <option value="2nd Semester">2nd Semester</option>
</select>

            <div class="modal-buttons">
                <button type="submit" class="submit-btn">Update</button>
                <button type="button" class="cancel-btn" onclick="closeEditModal()">Cancel</button>
            </div>
        </form>
    </div>
</div>


<script>
function openEditModal(id, studentName, feeName, amountPaid, method, referenceNo, semester) {
    document.getElementById('edit-id').value = id;
    document.getElementById('edit-student').value = studentName;
    document.getElementById('edit-fee').value = feeName;
    document.getElementById('edit-amount').value = amountPaid;
    document.getElementById('edit-method').value = method;
    document.getElementById('edit-reference').value = referenceNo;
    document.getElementById('edit-semester').value = semester; // Set the semester value

    document.getElementById('editModal').style.display = 'block';
}

function closeEditModal() {
    document.getElementById('editModal').style.display = 'none';
}

document.getElementById('paymentSearch').addEventListener('keyup', function () {
    const filter = this.value.toLowerCase();
    const rows = document.querySelectorAll('tbody tr');

    rows.forEach(row => {
        const studentName = row.children[2].textContent.toLowerCase(); // Adjust column index if needed
        row.style.display = studentName.includes(filter) ? '' : 'none';
    });
});

document.addEventListener("DOMContentLoaded", function () {
    const searchInput = document.getElementById("paymentSearch");
    const filterCourse = document.getElementById("filterCourse");
    const filterYear = document.getElementById("filterYear");
    const tableRows = document.querySelectorAll("tbody tr");

    function filterTable() {
        const search = searchInput.value.toLowerCase();
        const course = filterCourse.value.toLowerCase();
        const year = filterYear.value.toLowerCase();

        tableRows.forEach(row => {
            const name = row.children[2].textContent.toLowerCase();
            const rowCourse = row.children[3].textContent.toLowerCase();
            const rowYear = row.children[4].textContent.toLowerCase();

            const matchesSearch = name.includes(search);
            const matchesCourse = !course || rowCourse === course;
            const matchesYear = !year || rowYear === year;

            row.style.display = (matchesSearch && matchesCourse && matchesYear) ? "" : "none";
        });
    }

    searchInput.addEventListener("input", filterTable);
    filterCourse.addEventListener("change", filterTable);
    filterYear.addEventListener("change", filterTable);
});
</script>
</body>
</html>