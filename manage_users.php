<?php
include('php/db_connection.php');

// Fetch users
$sql = "SELECT * FROM users";
$result = $conn->query($sql);

// Success message
$message = '';
if (isset($_GET['message'])) {
    $message = $_GET['message'];
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Users</title>
    <link rel="stylesheet" href="css/dashboard.css">
    <style>
        <?php include 'css/payments.css'; ?>

        .form-box, .table-box {
            background: #fff;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            margin-bottom: 30px;
            max-width: 700px;
        }

        .form-box label {
            font-weight: 600;
            display: block;
            margin-top: 12px;
        }

        .form-box input, .form-box select {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            border: 1px solid #ccc;
            border-radius: 8px;
        }

        .form-box button, .table-box button {
            margin-top: 15px;
            padding: 8px 16px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }

        .green-btn {
            background-color: #28a745;
            color: white;
        }

        .edit-btn {
            background-color: #007bff;
            color: white;
        }

        .delete-btn {
            background-color: #dc3545;
            color: white;
        }

        .gray-btn {
    background-color: #6c757d;
    color: white;
}

        .success-message {
            background-color: #d4edda;
            color: #155724;
            padding: 10px 20px;
            border: 1px solid #c3e6cb;
            border-radius: 8px;
            margin-bottom: 20px;
            max-width: 700px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        table, th, td {
            border: 1px solid #ddd;
        }

        th, td {
            padding: 10px;
            text-align: left;
        }

        th {
            background-color: #f2f2f2;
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

<!-- Main -->
<div class="main-content">
    <h1>Manage Users</h1>

    <?php if ($message): ?>
    <div class="success-message">
        <?php
        if ($message === 'added') {
            echo 'User Added Successfully';
        } elseif ($message === 'updated') {
            echo 'User Updated Successfully';
        } elseif ($message === 'deleted') {
            echo 'User Deleted Successfully';
        } elseif ($message === 'admin_limit') {
            echo 'Admin user limit reached. You can only have 5 admins.';
        } elseif ($message === 'staff_limit') {
            echo 'Staff user limit reached. You can only have 10 staff members.';
        }
        ?>
    </div>
<?php endif; ?>


    <!-- Add User Form -->
    <div class="form-box">
        <h3>Add New User</h3>
        <form action="php/add_user.php" method="POST">
            <label>Username</label>
            <input type="text" name="username" required>

            <label>Password</label>
            <div style="position: relative;">
    <input type="password" name="password" id="add-password" required>
    <span onclick="togglePassword('add-password', this)" style="position: absolute; right: 10px; top: 50%; transform: translateY(-50%); cursor: pointer;">👁️</span>
</div>

            <label>Role</label>
            <select name="role" required>
                <option value="Admin">Admin</option>
                <option value="Staff">Staff</option>
            </select>

            <button type="submit" class="green-btn">Add User</button>
        </form>
    </div>

    <!-- User Table -->
    <div class="table-box">
    <div class="header-bar" style="display: flex; justify-content: space-between; align-items: center; width: 100%; margin-bottom: 15px;">
    <h3 style="margin: 0 0 15px 0;">User List</h3>
        <input type="text" id="userSearch" placeholder="Search user..." style="padding: 6px 12px; border: 1px solid #ccc; border-radius: 6px; width: 200px;">
    </div>
        <table>
            <thead>
                <tr>
                    <th>Username</th>
                    <th>Role</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['username']) ?></td>
                        <td><?= htmlspecialchars($row['role']) ?></td>
                        <td>
                            <button class="edit-btn" onclick="openEditForm(<?= $row['id'] ?>, '<?= $row['username'] ?>', '<?= $row['role'] ?>')">Edit</button>
                            <button class="delete-btn" onclick="confirmDelete(<?= $row['id'] ?>)">Delete</button>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>

    <!-- Edit Form -->
    <div id="edit-form-container" class="form-box" style="display: none;">
        <h3>Edit User</h3>
        <form action="php/update_user.php" method="POST">
            <input type="hidden" name="id" id="edit-id">
            <label>Username</label>
            <input type="text" name="username" id="edit-username" required>

            <label>New Password</label>
            <div style="position: relative;">
    <input type="password" name="password" id="edit-password" required>
    <span onclick="togglePassword('edit-password', this)" style="position: absolute; right: 10px; top: 50%; transform: translateY(-50%); cursor: pointer;">👁️</span>
</div>

            <label>Role</label>
            <select name="role" id="edit-role" required>
                <option value="Admin">Admin</option>
                <option value="Staff">Staff</option>
            </select>

            <button type="submit" class="green-btn">Update User</button>
            <button type="button" onclick="closeEditForm()" class="gray-btn" style="margin-top: 10px;">Cancel</button>
        </form>
    </div>
</div>

<script>
    function openEditForm(id, username, role) {
        document.getElementById('edit-id').value = id;
        document.getElementById('edit-username').value = username;
        document.getElementById('edit-role').value = role;
        document.getElementById('edit-form-container').style.display = 'block';

        window.scrollTo({
            top: document.getElementById('edit-form-container').offsetTop,
            behavior: 'smooth'
        });
    }

    function closeEditForm() {
        document.getElementById('edit-form-container').style.display = 'none';
    }

    function confirmDelete(id) {
        if (confirm("Are you sure you want to delete this user?")) {
            window.location.href = 'php/delete_user.php?id=' + id;
        }
    }

    function togglePassword(inputId, icon) {
    const input = document.getElementById(inputId);
    if (input.type === "password") {
        input.type = "text";
        icon.textContent = '🙈'; // Change icon when visible
    } else {
        input.type = "password";
        icon.textContent = '👁️'; // Change icon back
    }
}

document.getElementById('userSearch').addEventListener('keyup', function () {
    const filter = this.value.toLowerCase();
    const rows = document.querySelectorAll('tbody tr');

    rows.forEach(row => {
        const username = row.children[0].textContent.toLowerCase();
        const role = row.children[1].textContent.toLowerCase();
        row.style.display = (username.includes(filter) || role.includes(filter)) ? '' : 'none';
    });
});


</script>

</body>
</html>
