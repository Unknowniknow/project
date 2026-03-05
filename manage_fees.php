<?php
include('php/db_connection.php');

// Fetch fees
$fees_sql = "SELECT * FROM fees";
$fees_result = $conn->query($fees_sql);

$courses_sql = "SELECT * FROM courses";
$courses_result = $conn->query($courses_sql);

// Success message
$message = '';
if (isset($_GET['message'])) {
    $message = $_GET['message'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Fees - Admin Dashboard</title>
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
            width: 100%;
            padding: 10px;
            background-color: #28a745; /* green button */
            color: white;
            border: none;
            border-radius: 4px;
            font-size: 16px;
        }

        .form-container button:hover {
            background-color: #218838;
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

        .table-container .actions {
    display: flex;
    gap: 6px;
    justify-content: center;
    align-items: center;
}

.table-container .actions button {
    padding: 6px 12px;
    border: none;
    border-radius: 4px;
    color: white;
    cursor: pointer;
    font-size: 14px;
    min-width: 70px;
    text-align: center;
}


        .edit-btn {
            background-color: #007bff;
        }

        .delete-btn {
            background-color: #dc3545;
        }

        .edit-btn:hover {
            background-color: #0056b3;
        }

        .delete-btn:hover {
            background-color: #c82333;
        }

        .edit-form-container {
            margin-top: 20px;
            padding: 20px;
            background-color: #f8f9fa;
            border-radius: 8px;
            display: none;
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
        <h1>Manage Fees</h1>

        <?php if ($message): ?>
            <p class="message">
                <?= htmlspecialchars($message) ?>
            </p>
        <?php endif; ?>

        <!-- Add Fee Form -->
        <div class="form-container">
            <h3>Add New Fee</h3>
            <form action="php/add_fee.php" method="POST">
                <label for="fee_name">Fee Name</label>
                <select name="fee_name" id="fee_name" required>
                    <option value="">-- Select Fee --</option>
                    <option value="Miscellaneous">Miscellaneous</option>
                    <option value="Books">Books</option>
                    <option value="Tuition">Tuition</option>
                    <option value="Laboratory">Laboratory</option>
                    <option value="Other">Other</option>
                </select>

                <label for="amount">Amount</label>
                <input type="number" step="0.01" name="amount" id="amount" required>

                <label for="course">Course</label>
                <select name="course" id="course" required>
                <?php if ($courses_result->num_rows > 0): ?>
    <?php while($course = $courses_result->fetch_assoc()): ?>
        <option value="<?= htmlspecialchars($course['course_name']); ?>">
            <?= htmlspecialchars($course['course_name']); ?>
        </option>
    <?php endwhile; ?>
<?php else: ?>
    <option value="">No courses found</option>
<?php endif; ?>
                </select>

                <label for="year_level">Year Level</label>
                <select name="year_level" id="year_level" required>
                    <option value="">-- Select Year --</option>
                    <option value="1st Year">1st Year</option>
                    <option value="2nd Year">2nd Year</option>
                    <option value="3rd Year">3rd Year</option>
                    <option value="4th Year">4th Year</option>
                </select>

                <button type="submit">Add Fee</button>
            </form>
        </div>

        <!-- Fees Table -->
        <div class="table-container">
        <div class="header-bar" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; width: 100%; margin-bottom: 15px; gap: 10px;">
    <h3 style="margin: 0;">Fee Records</h3>
    <div style="display: flex; gap: 10px; align-items: center;">
        <select id="filterCourse" style="padding: 6px 12px; border: 1px solid #ccc; border-radius: 6px;">
            <option value="">All Courses</option>
            <?php
            $course_query = $conn->query("SELECT DISTINCT course FROM fees ORDER BY course ASC");
            while ($course = $course_query->fetch_assoc()) {
                echo "<option value='" . htmlspecialchars($course['course']) . "'>" . htmlspecialchars($course['course']) . "</option>";
            }
            ?>
        </select>

        <select id="filterYear" style="padding: 6px 12px; border: 1px solid #ccc; border-radius: 6px;">
            <option value="">All Years</option>
            <?php
            $year_query = $conn->query("SELECT DISTINCT year_level FROM fees ORDER BY year_level ASC");
            while ($year = $year_query->fetch_assoc()) {
                echo "<option value='" . htmlspecialchars($year['year_level']) . "'>" . htmlspecialchars($year['year_level']) . "</option>";
            }
            ?>
        </select>

        <input type="text" id="feeSearch" placeholder="Search fee..." style="padding: 6px 12px; border: 1px solid #ccc; border-radius: 6px; width: 200px;">
    </div>
</div>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Fee Name</th>
                        <th>Amount</th>
                        <th>Course</th>
                        <th>Year Level</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($fees_result->num_rows > 0): ?>
                        <?php while($fee = $fees_result->fetch_assoc()): ?>
                            <tr id="fee_<?= $fee['id']; ?>">
                                <td><?= $fee['id']; ?></td>
                                <td><?= htmlspecialchars($fee['fee_name']); ?></td>
                                <td>₱<?= number_format($fee['amount'], 2); ?></td>
                                <td><?= htmlspecialchars($fee['course']); ?></td>
                                <td><?= htmlspecialchars($fee['year_level']); ?></td>
                                <td class="actions">
                                    <button class="edit-btn" onclick="editFee(<?= $fee['id']; ?>)">Edit</button>
                                    <button class="delete-btn" onclick="deleteFee(<?= $fee['id']; ?>)">Delete</button>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="6">No fees found.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Edit Fee Form (hidden by default) -->
<div class="form-container" id="editFeeForm" style="display: none;">
    <h3>Edit Fee</h3>
    <form action="php/update_fee.php" method="POST" id="editForm">
        <input type="hidden" name="fee_id" id="fee_id">

        <label for="edit_fee_name">Fee Name</label>
        <select name="fee_name" id="edit_fee_name" required>
            <option value="">-- Select Fee --</option>
            <option value="Miscellaneous">Miscellaneous</option>
            <option value="Books">Books</option>
            <option value="Tuition">Tuition</option>
            <option value="Laboratory">Laboratory</option>
            <option value="Other">Other</option>
        </select>

        <label for="edit_amount">Amount</label>
        <input type="number" step="0.01" name="amount" id="edit_amount" required>

        <label for="edit_course">Course</label>
<select name="course" id="edit_course" required>
    <option value="">-- Select Course --</option>
    <?php
    // Reset the course result pointer and fetch again for the edit form
    $courses_result->data_seek(0); // move pointer back to the start
    while ($course = $courses_result->fetch_assoc()):
    ?>
        <option value="<?= htmlspecialchars($course['course_name']); ?>">
            <?= htmlspecialchars($course['course_name']); ?>
        </option>
    <?php endwhile; ?>
</select>


        <label for="edit_year_level">Year Level</label>
        <select name="year_level" id="edit_year_level" required>
            <option value="">-- Select Year --</option>
            <option value="1st Year">1st Year</option>
            <option value="2nd Year">2nd Year</option>
            <option value="3rd Year">3rd Year</option>
            <option value="4th Year">4th Year</option>
        </select>

        <button type="submit">Update Fee</button>
        <button type="button" onclick="cancelEdit()" style="background-color: #6c757d; margin-top: 10px;">Cancel Edit</button>
    </form>
</div>

    </div>

    <script>
        // Function to show the edit form
        function editFee(feeId) {
    const form = document.getElementById('editFeeForm');
    form.style.display = 'block';

    window.scrollTo({
        top: form.offsetTop,
        behavior: 'smooth'
    });

    const feeRow = document.getElementById('fee_' + feeId);
    const feeName = feeRow.cells[1].innerText;
    const amount = feeRow.cells[2].innerText.replace(/[₱,]/g, '').trim();
    const course = feeRow.cells[3].innerText;
    const yearLevel = feeRow.cells[4].innerText;

    document.getElementById('fee_id').value = feeId;
    document.getElementById('edit_fee_name').value = feeName;
    document.getElementById('edit_amount').value = amount;
    document.getElementById('edit_course').value = course;
    document.getElementById('edit_year_level').value = yearLevel;
}


        // Function for delete confirmation
        function deleteFee(feeId) {
            if (confirm("Are you sure you want to delete this fee?")) {
                // Redirect to delete the fee
                window.location.href = "php/delete_fee.php?fee_id=" + feeId;
            }
        }

        function cancelEdit() {
    const form = document.getElementById('editFeeForm');
    form.style.display = 'none';
    document.getElementById('editForm').reset();
}

document.getElementById('feeSearch').addEventListener('keyup', function () {
    const searchValue = this.value.toLowerCase();
    filterFees(searchValue);
});

document.getElementById('filterCourse').addEventListener('change', function () {
    filterFees();
});

document.getElementById('filterYear').addEventListener('change', function () {
    filterFees();
});

function filterFees(search = '') {
    const courseFilter = document.getElementById('filterCourse').value.toLowerCase();
    const yearFilter = document.getElementById('filterYear').value.toLowerCase();

    const rows = document.querySelectorAll('tbody tr');

    rows.forEach(row => {
        const feeName = row.cells[1].innerText.toLowerCase();
        const course = row.cells[3].innerText.toLowerCase();
        const year = row.cells[4].innerText.toLowerCase();

        const matchesSearch = feeName.includes(search);
        const matchesCourse = !courseFilter || course === courseFilter;
        const matchesYear = !yearFilter || year === yearFilter;

        if (matchesSearch && matchesCourse && matchesYear) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    });
}

    </script>
</body>
</html>