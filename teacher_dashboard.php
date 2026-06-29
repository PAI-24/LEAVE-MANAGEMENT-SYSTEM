<?php
session_start();
if(!isset($_SESSION['teacher_id'])) {
    header("Location: teacher_login.php");
    exit();
}
include('config.php');

$teacher_name = $_SESSION['teacher_name'];

$pending_query = "SELECT l.*, s.fullname, s.enrollment_no 
                  FROM leaves l 
                  JOIN students s ON l.student_id = s.id 
                  WHERE l.status = 'pending' 
                  ORDER BY l.id DESC";
$pending_result = mysqli_query($conn, $pending_query);

if(isset($_POST['action']) && isset($_POST['leave_id'])) {
    $leave_id = $_POST['leave_id'];
    $action = $_POST['action'];
    $new_status = ($action == 'approve') ? 'approved' : 'rejected';
    
    $update_query = "UPDATE leaves SET status = '$new_status' WHERE id = '$leave_id'";
    mysqli_query($conn, $update_query);
    header("Location: teacher_dashboard.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Teacher Dashboard - NIIS College</title>
    <style>
        *{margin:0;padding:0;box-sizing:border-box;}
        body{font-family:Arial;background:#f0f2f5;}
        .header{background:linear-gradient(135deg,#1e3c72,#2a5298);color:white;padding:20px 50px;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;}
        .logo h1{font-size:24px;}
        .logo span{color:#ff9800;}
        .logo p{font-size:12px;opacity:0.8;margin-top:5px;}
        .contact-info{text-align:right;font-size:14px;}
        .nav{background:white;padding:15px 50px;box-shadow:0 2px 5px rgba(0,0,0,0.1);display:flex;justify-content:space-between;}
        .nav a{color:#333;text-decoration:none;margin-right:25px;font-weight:bold;}
        .logout-btn{color:#e74c3c !important;}
        .welcome-section{background:linear-gradient(135deg,#2196F3,#0b7dda);padding:40px 50px;color:white;}
        .welcome-section h2{font-size:28px;margin-bottom:10px;}
        .dashboard-cards{padding:40px 50px;}
        .card{background:white;border-radius:15px;padding:25px;box-shadow:0 5px 15px rgba(0,0,0,0.1);}
        .card h3{color:#1e3c72;margin-bottom:20px;border-left:4px solid #ff9800;padding-left:15px;}
        .leave-table{width:100%;border-collapse:collapse;}
        .leave-table th,.leave-table td{padding:12px;text-align:left;border-bottom:1px solid #ddd;}
        .leave-table th{background:#1e3c72;color:white;}
        .approve-btn{background:#4CAF50;color:white;border:none;padding:5px 15px;border-radius:5px;cursor:pointer;}
        .reject-btn{background:#f44336;color:white;border:none;padding:5px 15px;border-radius:5px;cursor:pointer;}
        .footer{background:#1e3c72;color:white;text-align:center;padding:20px;margin-top:30px;}
        .footer p{margin:5px 0;}
    </style>
</head>
<body>
    <div class="header">
        <div class="logo"><h1>Online <span>Leave Management</span> System</h1><p>NIIS College, Khurda, Bhubaneswar</p></div>
        <div class="contact-info"><p>Phone: 7205551827 | Email: collage9339@gmail.com</p></div>
    </div>
    <div class="nav">
        <div><a href="teacher_dashboard.php">Dashboard</a><a href="#">Pending Leaves</a><a href="#">Approved Leaves</a></div>
        <a href="logout.php" class="logout-btn">Logout</a>
    </div>
    <div class="welcome-section"><h2>Welcome, <?php echo $teacher_name; ?>!</h2><p>Manage and review student leave applications</p></div>
    <div class="dashboard-cards">
        <div class="card">
            <h3>Pending Leave Requests</h3>
            <table class="leave-table">
                <thead><tr><th>Student Name</th><th>Enrollment No</th><th>Leave Type</th><th>From Date</th><th>To Date</th><th>Reason</th><th>Action</th></tr></thead>
                <tbody>
                    <?php
                    if(mysqli_num_rows($pending_result) > 0) {
                        while($row = mysqli_fetch_assoc($pending_result)) {
                            echo "<tr>
                                <td>{$row['fullname']}</td>
                                <td>{$row['enrollment_no']}</td>
                                <td>{$row['leave_type']}</td>
                                <td>{$row['start_date']}</td>
                                <td>{$row['end_date']}</td>
                                <td>{$row['reason']}</td>
                                <td>
                                    <form method='POST' style='display:inline-block;'>
                                        <input type='hidden' name='leave_id' value='{$row['id']}'>
                                        <button type='submit' name='action' value='approve' class='approve-btn'>Approve</button>
                                    </form>
                                    <form method='POST' style='display:inline-block;'>
                                        <input type='hidden' name='leave_id' value='{$row['id']}'>
                                        <button type='submit' name='action' value='reject' class='reject-btn'>Reject</button>
                                    </form>
                                </td>
                            </tr>";
                        }
                    } else {
                        echo "<tr><td colspan='7' style='text-align:center;'>No pending leave requests</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
    <div class="footer"><p>© 2026 Online Leave Management System | NIIS College, Khurda, Bhubaneswar</p><p>Developed by PRISM POWER</p></div>
</body>
</html>