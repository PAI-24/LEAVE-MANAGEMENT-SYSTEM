<?php
/*=========================================
  TEACHER REGISTRATION PAGE
  =========================================*/

include('config.php');

$success = "";
$error = "";

if(isset($_POST['register'])) {
    
    $fullname = $_POST['fullname'];
    $teacher_id = $_POST['teacher_id'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $department = $_POST['department'];
    $position = $_POST['position'];
    
    // Check if teacher_id or email already exists
    $check = mysqli_query($conn, "SELECT * FROM teachers WHERE teacher_id='$teacher_id' OR email='$email'");
    
    if(mysqli_num_rows($check) > 0) {
        $error = "Teacher ID or Email already exists!";
    } else {
        // Encrypt password
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        
        // Insert into database
        $sql = "INSERT INTO teachers (fullname, teacher_id, email, password, department, position) 
                VALUES ('$fullname', '$teacher_id', '$email', '$hashed_password', '$department', '$position')";
        
        if(mysqli_query($conn, $sql)) {
            $success = "Registration Successful! Please login.";
        } else {
            $error = "Registration failed: " . mysqli_error($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Teacher Registration - NIIS College</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #1e3c72, #2a5298);
            min-height: 100vh;
            padding: 40px 20px;
        }
        .container {
            background: white;
            border-radius: 20px;
            padding: 40px;
            max-width: 550px;
            margin: 0 auto;
            box-shadow: 0 20px 40px rgba(0,0,0,0.2);
        }
        h2 {
            text-align: center;
            color: #2196F3;
            margin-bottom: 10px;
        }
        .subtitle {
            text-align: center;
            color: #666;
            margin-bottom: 30px;
        }
        .form-group {
            margin-bottom: 20px;
        }
        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
        }
        input, select {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 5px;
        }
        button {
            width: 100%;
            padding: 12px;
            background: #2196F3;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
            margin-top: 10px;
        }
        button:hover {
            background: #0b7dda;
        }
        .success {
            background: #d4edda;
            color: #155724;
            padding: 12px;
            border-radius: 5px;
            margin-bottom: 20px;
            text-align: center;
        }
        .error {
            background: #f8d7da;
            color: #721c24;
            padding: 12px;
            border-radius: 5px;
            margin-bottom: 20px;
            text-align: center;
        }
        .back-link {
            text-align: center;
            margin-top: 20px;
        }
        .back-link a {
            color: #2196F3;
            text-decoration: none;
        }
        .footer {
            text-align: center;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #eee;
            color: #999;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Teacher Registration</h2>
    <p class="subtitle">Create your account to manage leave requests</p>
    <?php if($success) { ?>
        <div class="success"><?php echo $success; ?></div>
    <?php } ?>
    
    <?php if($error) { ?>
        <div class="error"><?php echo $error; ?></div>
    <?php } ?>
    
    <form method="POST" action="">
        <div class="form-group">
            <label>Full Name</label>
            <input type="text" name="fullname" required>
        </div>
        
        <div class="form-group">
            <label>Teacher ID</label>
            <input type="text" name="teacher_id" placeholder="e.g., TCH001" required>
        </div>
        
        <div class="form-group">
            <label>Email Address</label>
            <input type="email" name="email" required>
        </div>
        
        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" required>
        </div>
        
        <div class="form-group">
            <label>Department</label>
            <select name="department" required>
                <option value="">Select Department</option>
                <option>Computer Science</option>
                <option>Information Technology</option>
                <option>Electronics</option>
                <option>Mechanical</option>
                <option>Civil</option>
                <option>Mathematics</option>
                <option>Physics</option>
                <option>Chemistry</option>
                <option>English</option>
            </select>
        </div>
        
        <div class="form-group">
            <label>Position</label>
            <select name="position" required>
                <option value="">Select Position</option>
                <option>Professor</option>
                <option>Associate Professor</option>
                <option>Assistant Professor</option>
                <option>Senior Lecturer</option>
                <option>Lecturer</option>
                <option>HOD</option>
            </select>
        </div>
        
        <button type="submit" name="register">Register Now</button>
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