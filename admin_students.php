<?php
session_start();
if(!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}
include('config.php');

// Delete student
if(isset($_GET['delete'])) {
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM students WHERE id = $id");
    header("Location: admin_students.php");
    exit();
}

// Edit student - update
if(isset($_POST['update'])) {
    $id = $_POST['id'];
    $fullname = $_POST['fullname'];
    $enrollment_no = $_POST['enrollment_no'];
    $email = $_POST['email'];
    $course = $_POST['course'];
    $branch = $_POST['branch'];
    $semester = $_POST['semester'];
    
    $update_query = "UPDATE students SET 
                     fullname='$fullname', 
                     enrollment_no='$enrollment_no', 
                     email='$email', 
                     course='$course', 
                     branch='$branch',
                     semester='$semester'
                     WHERE id=$id";
    mysqli_query($conn, $update_query);
    header("Location: admin_students.php");
    exit();
}

$result = mysqli_query($conn, "SELECT * FROM students ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Students - Admin</title>
    <style>
        *{margin:0;padding:0;box-sizing:border-box;}
        body{font-family:Arial;background:#f0f2f5;}
        .header{background:linear-gradient(135deg,#1e3c72,#2a5298);color:white;padding:15px 50px;display:flex;justify-content:space-between;align-items:center;}
        .logo h1{font-size:22px;}
        .logo span{color:#ff9800;}
        .contact-info{text-align:right;font-size:14px;}
        .nav{background:white;padding:12px 50px;display:flex;justify-content:space-between;box-shadow:0 2px 5px rgba(0,0,0,0.1);}
        .nav a{color:#333;text-decoration:none;padding:8px 12px;border-radius:5px;transition:0.3s;}
        .nav a:hover{background:#f0f0f0;color:#ff9800;}
        .logout-btn{background:#e74c3c;color:white !important;padding:8px 16px;border-radius:5px;}
        .logout-btn:hover{background:#c0392b;}
        .container{padding:30px 50px;}
        .card{background:white;border-radius:15px;padding:25px;box-shadow:0 5px 15px rgba(0,0,0,0.1);}
        .card h2{margin-bottom:20px;color:#1e3c72;border-left:4px solid #ff9800;padding-left:15px;}
        table{width:100%;border-collapse:collapse;}
        th,td{padding:12px;text-align:left;border-bottom:1px solid #ddd;}
        th{background:#1e3c72;color:white;}
        .edit-btn{background:#ff9800;color:white;padding:5px 12px;border:none;border-radius:5px;cursor:pointer;}
        .delete-btn{background:#f44336;color:white;padding:5px 12px;border:none;border-radius:5px;cursor:pointer;text-decoration:none;}
        .btn{background:#4CAF50;color:white;padding:10px 20px;border:none;border-radius:5px;cursor:pointer;text-decoration:none;display:inline-block;}
        .btn:hover{opacity:0.8;}
        .footer{background:#1e3c72;color:white;text-align:center;padding:15px;margin-top:30px;}
        .footer p{margin:3px 0;}
        /* Modal styles */
        .modal{display:none;position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,0.5);justify-content:center;align-items:center;}
        .modal-content{background:white;padding:30px;border-radius:15px;width:500px;}
        .modal-content input, .modal-content select{width:100%;padding:10px;margin-bottom:10px;border:1px solid #ddd;border-radius:5px;}
        .modal-content button{padding:10px 20px;border:none;border-radius:5px;cursor:pointer;}
        .close-btn{background:#999;color:white;}
        .save-btn{background:#4CAF50;color:white;}
    </style>
</head>
<body>
    <div class="header">
        <div class="logo"><h1>Online <span>Leave Management</span> System</h1><p>NIIS College</p></div>
        <div class="contact-info"><p>Phone: 7205551827 | Email: collage9339@gmail.com</p></div>
    </div>
    <div class="nav">
        <div style="display:flex; gap:25px; align-items:center;">
            <a href="admin_dashboard.php">Home</a>
            <a href="admin_students.php">Manage Students</a>
            <a href="admin_teachers.php">Manage Teachers</a>
            <a href="admin_leaves.php">All Leaves</a>
        </div>
        <a href="logout.php" class="logout-btn">Logout</a>
    </div>
    <div class="container">
        <div class="card">
            <h2>Manage Students</h2>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Full Name</th>
                        <th>Enrollment No</th>
                        <th>Email</th>
                        <th>Course</th>
                        <th>Branch</th>
                        <th>Semester</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = mysqli_fetch_assoc($result)) { ?>
                        <tr>
                            <td><?php echo $row['id']; ?></td>
                            <td><?php echo $row['fullname']; ?></td>
                            <td><?php echo $row['enrollment_no']; ?></td>
                            <td><?php echo $row['email']; ?></td>
                            <td><?php echo $row['course']; ?></td>
                            <td><?php echo $row['branch']; ?></td>
                            <td><?php echo $row['semester']; ?></td>
                            <td>
                                <button class="edit-btn" onclick="editStudent(<?php echo $row['id']; ?>)">Edit</button>
                                <a href="admin_students.php?delete=<?php echo $row['id']; ?>" class="delete-btn" onclick="return confirm('Delete this student?')">Delete</a>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Edit Modal -->
    <div id="editModal" class="modal">
        <div class="modal-content">
            <h3>Edit Student</h3>
            <form method="POST">
                <input type="hidden" name="id" id="edit_id">
                <input type="text" name="fullname" id="edit_fullname" placeholder="Full Name" required>
                <input type="text" name="enrollment_no" id="edit_enrollment" placeholder="Enrollment No" required>
                <input type="email" name="email" id="edit_email" placeholder="Email" required>
                <input type="text" name="course" id="edit_course" placeholder="Course" required>
                <input type="text" name="branch" id="edit_branch" placeholder="Branch" required>
                <input type="text" name="semester" id="edit_semester" placeholder="Semester" required>
                <button type="submit" name="update" class="save-btn">Save Changes</button>
                <button type="button" onclick="closeModal()" class="close-btn">Cancel</button>
            </form>
        </div>
    </div>

    <script>
        function editStudent(id) {
            // Fetch student data via AJAX or pre-fill with PHP? We'll use a simple method: redirect to edit page or use inline? 
            // For simplicity, we'll use a separate edit page or just pre-fill using PHP variable. But here we'll do a quick approach: 
            // We'll redirect to a edit page or use a modal with data from the row. For now, we'll show a alert.
            // Better: we can use JavaScript to populate modal using data from table row.
            // Let's implement a simpler method: we'll just pass the student ID to a separate edit page (admin_edit_student.php) – but to keep it clean, we'll implement a small inline edit.
            // For this demo, we'll redirect to a page with ID: 
            window.location.href = "admin_edit_student.php?id=" + id;
        }
        function closeModal() {
            document.getElementById('editModal').style.display = 'none';
        }
    </script>
    <div class="footer"><p>© 2026 Online Leave Management System | NIIS College</p><p>Developed by PRISM POWER</p></div>
</body>
</html>