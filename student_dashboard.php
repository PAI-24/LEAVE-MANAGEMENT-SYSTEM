<?php
session_start();
if(!isset($_SESSION['student_id'])) {
    header("Location: student_login.php");
    exit();
}
include('config.php');

$student_id = $_SESSION['student_id'];
$student_name = $_SESSION['student_name'];

// Get leave statistics
$stats_query = "SELECT 
                    COUNT(*) as total,
                    SUM(CASE WHEN status = 'approved' THEN 1 ELSE 0 END) as approved,
                    SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending,
                    SUM(CASE WHEN status = 'rejected' THEN 1 ELSE 0 END) as rejected
                FROM leaves WHERE student_id = '$student_id'";
$stats_result = mysqli_query($conn, $stats_query);
$stats = mysqli_fetch_assoc($stats_result);

// Handle leave application submission
$message = "";
$message_type = "";

if(isset($_POST['apply_leave'])) {
    $leave_type = mysqli_real_escape_string($conn, $_POST['leave_type']);
    $start_date = mysqli_real_escape_string($conn, $_POST['start_date']);
    $end_date = mysqli_real_escape_string($conn, $_POST['end_date']);
    $reason = mysqli_real_escape_string($conn, $_POST['reason']);
    
    // Insert with applied_on as current timestamp
    $insert_query = "INSERT INTO leaves (student_id, leave_type, start_date, end_date, reason, status, applied_on) 
                     VALUES ('$student_id', '$leave_type', '$start_date', '$end_date', '$reason', 'pending', NOW())";
    
    if(mysqli_query($conn, $insert_query)) {
        $message = "Leave application submitted successfully!";
        $message_type = "success";
        echo "<meta http-equiv='refresh' content='1'>";
    } else {
        $message = "Failed to submit: " . mysqli_error($conn);
        $message_type = "error";
    }
}

// Get leave history
$history_query = "SELECT * FROM leaves WHERE student_id = '$student_id' ORDER BY id DESC";
$history_result = mysqli_query($conn, $history_query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Dashboard - NIIS College</title>
    <style>
        *{margin:0;padding:0;box-sizing:border-box;}
        body{font-family:Arial;background:#f0f2f5;}
        .header{background:linear-gradient(135deg,#1e3c72,#2a5298);color:white;padding:20px 50px;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;}
        .logo h1{font-size:24px;}
        .logo span{color:#ff9800;}
        .logo p{font-size:12px;opacity:0.8;margin-top:5px;}
        .contact-info{text-align:right;font-size:14px;}
        .contact-info p{margin:5px 0;}
        .nav{background:white;padding:15px 50px;box-shadow:0 2px 5px rgba(0,0,0,0.1);display:flex;justify-content:space-between;flex-wrap:wrap;}
        .nav a{color:#333;text-decoration:none;margin-right:25px;font-weight:bold;}
        .nav a:hover{color:#ff9800;}
        .logout-btn{color:#e74c3c !important;}
        .welcome-section{background:linear-gradient(135deg,#4CAF50,#2E7D32);padding:40px 50px;color:white;}
        .welcome-section h2{font-size:28px;margin-bottom:10px;}
        .dashboard-cards{display:flex;gap:30px;padding:40px 50px;flex-wrap:wrap;}
        .card{flex:1;background:white;border-radius:15px;padding:25px;box-shadow:0 5px 15px rgba(0,0,0,0.1);}
        .card h3{color:#1e3c72;margin-bottom:20px;border-left:4px solid #ff9800;padding-left:15px;}
        .form-group{margin-bottom:15px;}
        label{display:block;margin-bottom:5px;font-weight:bold;color:#555;}
        input,select,textarea{width:100%;padding:10px;border:1px solid #ddd;border-radius:8px;font-size:14px;}
        .submit-btn{background:#4CAF50;color:white;padding:12px;border:none;border-radius:8px;cursor:pointer;width:100%;font-size:16px;font-weight:bold;}
        .submit-btn:hover{background:#2E7D32;}
        .leave-table{width:100%;border-collapse:collapse;margin-top:15px;}
        .leave-table th,.leave-table td{padding:12px;text-align:left;border-bottom:1px solid #ddd;}
        .leave-table th{background:#1e3c72;color:white;}
        .status-pending{background:#ff9800;color:white;padding:5px 10px;border-radius:5px;font-size:12px;display:inline-block;}
        .status-approved{background:#4CAF50;color:white;padding:5px 10px;border-radius:5px;font-size:12px;display:inline-block;}
        .status-rejected{background:#f44336;color:white;padding:5px 10px;border-radius:5px;font-size:12px;display:inline-block;}
        .stats{display:flex;gap:20px;margin-bottom:30px;width:100%;}
        .stat-box{flex:1;background:#f8f9fa;padding:15px;text-align:center;border-radius:10px;}
        .stat-number{font-size:28px;font-weight:bold;color:#4CAF50;}
        .alert-success{background:#d4edda;color:#155724;padding:12px;border-radius:8px;margin:0 50px 20px 50px;text-align:center;}
        .alert-error{background:#f8d7da;color:#721c24;padding:12px;border-radius:8px;margin:0 50px 20px 50px;text-align:center;}
        .footer{background:#1e3c72;color:white;text-align:center;padding:20px;margin-top:30px;}
        .footer p{margin:5px 0;}
    </style>
</head>
<body>
    <div class="header">
        <div class="logo">
            <h1>Online <span>Leave Management</span> System</h1>
            <p>NIIS College, Khurda, Bhubaneswar</p>
        </div>
        <div class="contact-info">
            <p>Phone: 7205551827</p>
            <p>Email: collage9339@gmail.com</p>
        </div>
    </div>
    <div class="nav">
        <div>
            <a href="student_dashboard.php">Dashboard</a>
            <a href="#">Apply Leave</a>
            <a href="#">Leave History</a>
            <a href="#">Profile</a>
        </div>
        <a href="logout.php" class="logout-btn">Logout</a>
    </div>
    <div class="welcome-section">
        <h2>Welcome, <?php echo htmlspecialchars($student_name); ?>!</h2>
        <p>Apply for leave and track your application status from here</p>
    </div>

    <?php if($message) { ?>
        <div class="alert-<?php echo $message_type; ?>"><?php echo $message; ?></div>
    <?php } ?>

    <div class="dashboard-cards">
        <!-- Statistics Section -->
        <div class="stats">
            <div class="stat-box">
                <div class="stat-number"><?php echo $stats['total'] ?? 0; ?></div>
                <p>Total Leaves</p>
            </div>
            <div class="stat-box">
                <div class="stat-number"><?php echo $stats['approved'] ?? 0; ?></div>
                <p>Approved</p>
            </div>
            <div class="stat-box">
                <div class="stat-number"><?php echo $stats['pending'] ?? 0; ?></div>
                <p>Pending</p>
            </div>
            <div class="stat-box">
                <div class="stat-number"><?php echo $stats['rejected'] ?? 0; ?></div>
                <p>Rejected</p>
            </div>
        </div>
    </div>

    <div class="dashboard-cards">
        <!-- Apply Leave Form -->
        <div class="card">
            <h3>Apply for Leave</h3>
            <form method="POST" action="">
                <div class="form-group">
                    <label>Leave Type</label>
                    <select name="leave_type" required>
                        <option value="">Select Leave Type</option>
                        <option value="Sick Leave">Sick Leave</option>
                        <option value="Casual Leave">Casual Leave</option>
                        <option value="Emergency Leave">Emergency Leave</option>
                        <option value="Vacation">Vacation</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>From Date</label>
                    <input type="date" name="start_date" required>
                </div>
                <div class="form-group">
                    <label>To Date</label>
                    <input type="date" name="end_date" required>
                </div>
                <div class="form-group">
                    <label>Reason</label>
                    <textarea name="reason" rows="4" placeholder="Enter reason for leave..." required></textarea>
                </div>
                <button type="submit" name="apply_leave" class="submit-btn">Submit Application</button>
            </form>
        </div>

        <!-- Leave History Table -->
        <div class="card">
            <h3>My Leave History</h3>
            <table class="leave-table">
                <thead>
                    <tr>
                        <th>Applied On</th>
                        <th>Leave Type</th>
                        <th>From Date</th>
                        <th>To Date</th>
                        <th>Duration</th>
                        <th>Reason</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if(mysqli_num_rows($history_result) > 0) {
                        while($row = mysqli_fetch_assoc($history_result)) {
                            // Get applied_on date from database
                            $applied_on = date('d M Y', strtotime($row['applied_on']));
                            
                            $start = $row['start_date'];
                            $end = $row['end_date'];
                            $duration = date_diff(date_create($start), date_create($end))->days + 1;
                            $status = $row['status'];
                            $status_class = ($status == 'pending') ? "status-pending" : (($status == 'approved') ? "status-approved" : "status-rejected");
                            ?>
                            <tr>
                                <td><?php echo $applied_on; ?></td>
                                <td><?php echo htmlspecialchars($row['leave_type']); ?></td>
                                <td><?php echo $start; ?></td>
                                <td><?php echo $end; ?></td>
                                <td><?php echo $duration; ?> day(s)</td>
                                <td><?php echo htmlspecialchars($row['reason']); ?></td>
                                <td><span class="<?php echo $status_class; ?>"><?php echo ucfirst($status); ?></span></td>
                            </tr>
                            <?php
                        }
                    } else {
                        ?>
                        <tr>
                            <td colspan="7" style="text-align: center;">No leave applications found</td>
                        </tr>
                        <?php
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="footer">
        <p>© 2026 Online Leave Management System | NIIS College, Khurda, Bhubaneswar</p>
        <p>Developed by PRISM POWER</p>
    </div>
</body>
</html>