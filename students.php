<?php
include('php/db_connection.php');

// Fetch students
$students_sql = "
SELECT 
    s.*,
    IFNULL(f.total_fees, 0) - IFNULL(p.total_paid, 0) AS balance
FROM students s
LEFT JOIN (
    SELECT course, year_level, SUM(amount) AS total_fees
    FROM fees
    GROUP BY course, year_level
) f ON s.course = f.course AND s.year_level = f.year_level
LEFT JOIN (
    SELECT student_id, SUM(amount_paid) AS total_paid
    FROM payments
    GROUP BY student_id
) p ON s.student_id = p.student_id
";
$students_result = $conn->query($students_sql);

// Fetch courses
$courses_sql = "SELECT * FROM courses";
$courses_result = $conn->query($courses_sql);

// Year levels
$year_levels = ["1st Year", "2nd Year", "3rd Year", "4th Year"];

$edit_id = $_GET['edit'] ?? null;
$edit_data = null;

if ($edit_id) {
    $edit_query = "SELECT * FROM students WHERE student_id = ?";
    $stmt = $conn->prepare($edit_query);
    $stmt->bind_param("i", $edit_id);
    $stmt->execute();
    $edit_result = $stmt->get_result();
    if ($edit_result->num_rows > 0) {
        $edit_data = $edit_result->fetch_assoc();
    }
}

// Message
$message = $_GET['message'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Students - Admin Dashboard</title>
    <link rel="stylesheet" href="css/dashboard.css">
    <style>
        /* Same styling from your original code */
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
            margin-right: 10px;
            border: none;
            border-radius: 4px;
            font-size: 16px;
        }

        .form-container .submit-btn {
            background-color: #28a745;
            color: white;
        }

        .form-container .submit-btn:hover {
            background-color: #218838;
        }

        .form-container .cancel-btn {
            background-color: #6c757d;
            color: white;
        }

        .form-container .cancel-btn:hover {
            background-color: #5a6268;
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
            text-align: center;
            vertical-align: middle;
        }

        table th {
            background-color: #f1f1f1;
        }

        .actions {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 8px; /* spacing between buttons */
        }

        .actions button {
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

        .edit-btn:hover {
            background-color: #0056b3;
        }

        .delete-btn {
            background-color: #dc3545;
        }

        .delete-btn:hover {
            background-color: #c82333;
        }
    </style>
</head>
<body class="dashboard-body">

<div class="sidebar">
    <h2>Admin Panel</h2>
    <ul>
        <li><a href="dashboard.php">Dashboard</a></li>
        <li><a href="manage_fees.php">Manage Fees</a></li>
        <li><a href="students.php" class="active">Students</a></li>
        <li><a href="payments.php">Payments</a></li>
        <li><a href="manage_users.php">Manage Users</a></li>
        <li><a href="index.html">Log Out</a></li>
    </ul>
</div>

<div class="main-content">
    <h1>Students</h1>

    <?php if ($message): ?>
        <p class="message"><?= htmlspecialchars($message) ?></p>
    <?php endif; ?>

    <!-- Student Form -->
    <div class="form-container">
        <h3 id="formTitle"><?= $edit_data ? 'Edit Student' : 'Add New Student' ?></h3>
        <form action="php/<?= $edit_data ? 'update_student.php' : 'add_student.php' ?>" method="POST" id="studentForm">
            <input type="hidden" name="student_db_id" id="student_db_id" value="<?= $edit_data['id'] ?? '' ?>">

            <label for="student_id">Student ID</label>
            <input type="text" name="student_id" id="student_id" required readonly 
                value="<?= htmlspecialchars($edit_data['student_id'] ?? '') ?>"
                placeholder="Auto-generated Student ID">

            <label for="student_name">Student Name</label>
            <input type="text" name="student_name" id="student_name" required value="<?= htmlspecialchars($edit_data['student_name'] ?? '') ?>">

            <label for="course">Course</label>
            <select name="course" id="course" required>
                <option value="">-- Select Course --</option>
                <?php
                $courses_result = $conn->query($courses_sql);
                while($course = $courses_result->fetch_assoc()):
                    $selected = ($edit_data && $edit_data['course'] === $course['course_name']) ? 'selected' : '';
                ?>
                    <option value="<?= htmlspecialchars($course['course_name']) ?>" <?= $selected ?>>
                        <?= htmlspecialchars($course['course_name']) ?>
                    </option>
                <?php endwhile; ?>
            </select>

            <label for="year_level">Year Level</label>
            <select name="year_level" id="year_level" required>
                <option value="">-- Select Year Level --</option>
                <?php foreach ($year_levels as $level): ?>
                    <option value="<?= $level ?>" <?= ($edit_data && $edit_data['year_level'] === $level) ? 'selected' : '' ?>>
                        <?= $level ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <label for="section">Section</label>
            <input type="number" name="section" id="section" required value="<?= htmlspecialchars($edit_data['section'] ?? '') ?>">

            <label for="contact_no">Contact No.</label>
            <input type="number" name="contact_no" id="contact_no" value="<?= htmlspecialchars($edit_data['contact_no'] ?? '') ?>">

            <label for="address">Address</label>
            <input type="text" name="address" id="address" value="<?= htmlspecialchars($edit_data['address'] ?? '') ?>">

            <label for="parent_name">Parent/Guardian</label>
            <input type="text" name="parent_name" id="parent_name" value="<?= htmlspecialchars($edit_data['parent_name'] ?? '') ?>">

            <label for="parent_contact">Parent Contact No.</label>
            <input type="number" name="parent_contact" id="parent_contact" value="<?= htmlspecialchars($edit_data['parent_contact'] ?? '') ?>">

            <button type="submit" class="submit-btn" id="formSubmitBtn"><?= $edit_data ? 'Update Student' : 'Add Student' ?></button>
            <a href="students.php"><button type="button" class="cancel-btn">Cancel</button></a>
        </form>
    </div>

    <!-- Student Table -->
    <div class="table-container">
        <div class="header-bar" style="display: flex; justify-content: space-between; align-items: center; width: 100%; margin-bottom: 15px;">
    <h3 style="margin: 0;">Student Records</h3>
    
    <!-- Filters and Search aligned right -->
    <div style="display: flex; gap: 10px; align-items: center; margin-left: auto;">
        <select id="filterCourse" style="padding: 6px 12px; border: 1px solid #ccc; border-radius: 6px;">
            <option value="">All Courses</option>
            <?php
            $courses_result->data_seek(0);
            while ($course = $courses_result->fetch_assoc()):
            ?>
                <option value="<?= htmlspecialchars($course['course_name']) ?>"><?= htmlspecialchars($course['course_name']) ?></option>
            <?php endwhile; ?>
        </select>

        <select id="filterYear" style="padding: 6px 12px; border: 1px solid #ccc; border-radius: 6px;">
            <option value="">All Years</option>
            <?php foreach ($year_levels as $level): ?>
                <option value="<?= $level ?>"><?= $level ?></option>
            <?php endforeach; ?>
        </select>

        <input type="text" id="paymentSearch" placeholder="Search student..." 
            style="padding: 6px 12px; border: 1px solid #ccc; border-radius: 6px; width: 200px;">
    </div>
</div>
        <table>
            <thead>
                <tr>
                    <th>Student ID</th>
                    <th>Name</th>
                    <th>Course</th>
                    <th>Year</th>
                    <th>Section</th>
                    <th>Balance</th>
                    <th>Contact</th>
                    <th>Address</th>
                    <th>Parent</th>
                    <th>Parent Contact</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($students_result->num_rows > 0): ?>
                    <?php while($student = $students_result->fetch_assoc()): ?>
                        <tr>
                            <td><?= htmlspecialchars($student['student_id']) ?></td>
                            <td><?= htmlspecialchars($student['student_name']) ?></td>
                            <td><?= htmlspecialchars($student['course']) ?></td>
                            <td><?= htmlspecialchars($student['year_level']) ?></td>
                            <td><?= htmlspecialchars($student['section']) ?></td>
                            <td>₱<?= number_format($student['balance'], 2) ?></td>
                            <td><?= htmlspecialchars($student['contact_no']) ?></td>
                            <td><?= htmlspecialchars($student['address']) ?></td>
                            <td><?= htmlspecialchars($student['parent_name']) ?></td>
                            <td><?= htmlspecialchars($student['parent_contact']) ?></td>
                            <td class="actions">
                                <button class="edit-btn" onclick="editStudent(<?= $student['student_id'] ?>)">Edit</button>
                                <a href="php/delete_student.php?id=<?= $student['student_id'] ?>" onclick="return confirm('Are you sure you want to delete this student?');">
                                    <button class="delete-btn">Delete</button>
                                </a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="11">No students found.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
    document.getElementById('paymentSearch').addEventListener('keyup', function () {
        const filter = this.value.toLowerCase();
        const rows = document.querySelectorAll('tbody tr');

        rows.forEach(row => {
            const studentName = row.children[1].textContent.toLowerCase(); // Adjusted column index to 1 for Name
            row.style.display = studentName.includes(filter) ? '' : 'none';
        });
    });

    function editStudent(id) {
        window.location.href = "students.php?edit=" + id;
    }

    const searchInput = document.getElementById('paymentSearch');
    const courseFilter = document.getElementById('filterCourse');
    const yearFilter = document.getElementById('filterYear');

    function filterStudents() {
        const searchTerm = searchInput.value.toLowerCase();
        const selectedCourse = courseFilter.value;
        const selectedYear = yearFilter.value;
        const rows = document.querySelectorAll('tbody tr');

        rows.forEach(row => {
            const name = row.children[1].textContent.toLowerCase();
            const course = row.children[2].textContent;
            const year = row.children[3].textContent;

            const matchesSearch = name.includes(searchTerm);
            const matchesCourse = !selectedCourse || course === selectedCourse;
            const matchesYear = !selectedYear || year === selectedYear;

            row.style.display = (matchesSearch && matchesCourse && matchesYear) ? '' : 'none';
        });
    }

    searchInput.addEventListener('keyup', filterStudents);
    courseFilter.addEventListener('change', filterStudents);
    yearFilter.addEventListener('change', filterStudents);

</script>

</body>
</html>
