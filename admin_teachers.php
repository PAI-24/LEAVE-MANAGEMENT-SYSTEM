<?php
session_start();
if(!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}
include('config.php');

if(isset($_GET['delete'])) {
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM teachers WHERE id = $id");
    header("Location: admin_teachers.php");
    exit();
}

$result = mysqli_query($conn, "SELECT * FROM teachers ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Teachers - Admin</title>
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
        .footer{background:#1e3c72;color:white;text-align:center;padding:15px;margin-top:30px;}
        .footer p{margin:3px 0;}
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
            <h2>Manage Teachers</h2>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Teacher ID</th>
                        <th>Full Name</th>
                        <th>Email</th>
                        <th>Department</th>
                        <th>Position</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = mysqli_fetch_assoc($result)) { ?>
                        <tr>
                            <td><?php echo $row['id']; ?></td>
                            <td><?php echo $row['teacher_id']; ?></td>
                            <td><?php echo $row['fullname']; ?></td>
                            <td><?php echo $row['email']; ?></td>
                            <td><?php echo $row['department']; ?></td>
                            <td><?php echo $row['position']; ?></td>
                            <td>
                                <button class="edit-btn" onclick="alert('Edit functionality coming soon')">Edit</button>
                                <a href="admin_teachers.php?delete=<?php echo $row['id']; ?>" class="delete-btn" onclick="return confirm('Delete this teacher?')">Delete</a>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
    <div class="footer"><p>© 2026 Online Leave Management System | NIIS College</p><p>Developed by PRISM POWER</p></div>
</body>
</html>