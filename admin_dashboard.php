<?php
session_start();
if(!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}
include('config.php');

$student_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM students"))['total'];
$teacher_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM teachers"))['total'];
$pending_leaves = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM leaves WHERE status='pending'"))['total'];
$total_leaves = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM leaves"))['total'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard - NIIS College</title>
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
        .welcome-section{background:linear-gradient(135deg,#ff9800,#e68900);padding:30px 50px;color:white;}
        .welcome-section h2{font-size:24px;margin-bottom:5px;}
        .stats{display:flex;gap:30px;padding:30px 50px;flex-wrap:wrap;}
        .stat-card{flex:1;background:white;padding:25px;text-align:center;border-radius:15px;box-shadow:0 5px 15px rgba(0,0,0,0.1);}
        .stat-number{font-size:36px;font-weight:bold;color:#ff9800;}
        .stat-label{color:#666;margin-top:10px;}
        .footer{background:#1e3c72;color:white;text-align:center;padding:15px;margin-top:30px;}
        .footer p{margin:3px 0;}
    </style>
</head>
<body>
    <div class="header">
        <div class="logo"><h1>Online <span>Leave Management</span> System</h1><p>NIIS College, Khurda, Bhubaneswar</p></div>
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
    <div class="welcome-section"><h2>Welcome, Administrator!</h2><p>Manage students, teachers, and leave applications</p></div>
    <div class="stats">
        <div class="stat-card"><div class="stat-number"><?php echo $student_count; ?></div><div class="stat-label">Total Students</div></div>
        <div class="stat-card"><div class="stat-number"><?php echo $teacher_count; ?></div><div class="stat-label">Total Teachers</div></div>
        <div class="stat-card"><div class="stat-number"><?php echo $pending_leaves; ?></div><div class="stat-label">Pending Leaves</div></div>
        <div class="stat-card"><div class="stat-number"><?php echo $total_leaves; ?></div><div class="stat-label">Total Leaves</div></div>
    </div>
    <div class="footer"><p>© 2026 Online Leave Management System | NIIS College, Khurda, Bhubaneswar</p><p>Developed by PRISM POWER</p></div>
</body>
</html>