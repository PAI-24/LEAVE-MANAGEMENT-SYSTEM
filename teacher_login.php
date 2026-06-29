<?php
session_start();
include('config.php');

$error = "";

if(isset($_POST['login'])) {
    
    $teacher_id = mysqli_real_escape_string($conn, $_POST['teacher_id']);
    $password = $_POST['password'];
    
    // DEBUG: Check if teacher exists
    $query = "SELECT * FROM teachers WHERE teacher_id = '$teacher_id'";
    $result = mysqli_query($conn, $query);
    
    // Check if any row found
    if(mysqli_num_rows($result) == 1) {
        $teacher = mysqli_fetch_assoc($result);
        
        // DEBUG: Check password verification
        if(password_verify($password, $teacher['password'])) {
            $_SESSION['teacher_id'] = $teacher['id'];
            $_SESSION['teacher_name'] = $teacher['fullname'];
            header("Location: teacher_dashboard.php");
            exit();
        } else {
            $error = "Invalid password!";
        }
    } else {
        $error = "Teacher ID not found! Please register first.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Teacher Login - NIIS College</title>
    <style>
        *{margin:0;padding:0;box-sizing:border-box;}
        body{font-family:Arial;background:linear-gradient(135deg,#1e3c72,#2a5298);min-height:100vh;display:flex;justify-content:center;align-items:center;}
        .login-container{background:white;border-radius:20px;padding:40px;width:400px;box-shadow:0 20px 40px rgba(0,0,0,0.2);}
        h2{text-align:center;color:#2196F3;margin-bottom:10px;}
        .subtitle{text-align:center;color:#666;margin-bottom:30px;font-size:14px;}
        .form-group{margin-bottom:20px;}
        label{display:block;margin-bottom:8px;font-weight:bold;color:#333;}
        input{width:100%;padding:12px;border:1px solid #ddd;border-radius:8px;font-size:16px;}
        input:focus{outline:none;border-color:#2196F3;}
        button{width:100%;padding:12px;background:#2196F3;color:white;border:none;border-radius:8px;font-size:16px;cursor:pointer;margin-top:10px;}
        button:hover{background:#0b7dda;}
        .error{background:#f8d7da;color:#721c24;padding:12px;border-radius:8px;margin-bottom:20px;text-align:center;}
        .back-link{text-align:center;margin-top:20px;}
        .back-link a{color:#2196F3;text-decoration:none;}
        .footer{text-align:center;margin-top:30px;padding-top:20px;border-top:1px solid #eee;color:#999;font-size:12px;}
    </style>
</head>
<body>
<div class="login-container">
    <h2>Teacher Login</h2>
    <p class="subtitle">Login to view and approve leave requests</p>
    
    <?php if($error) { ?>
        <div class="error"><?php echo $error; ?></div>
    <?php } ?>
    
    <form method="POST" action="">
        <div class="form-group">
            <label>Teacher ID</label>
            <input type="text" name="teacher_id" placeholder="Enter your teacher ID" required>
        </div>
        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" placeholder="Enter your password" required>
        </div>
        <button type="submit" name="login">Login</button>
    </form>
    
    <div class="back-link">
        <a href="index.html">← Back to Homepage</a>
    </div>
    
    <div class="footer">
        <p>NIIS College, Khurda, Bhubaneswar | Developed by PRISM POWER</p>
    </div>
</div>
</body>
</html>