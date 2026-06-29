<?php
/*=========================================
  STUDENT REGISTRATION PAGE
  Saves student data to database
  =========================================*/

// Include database connection
include('config.php');

$success = "";
$error = "";

// Check if form was submitted
if(isset($_POST['register'])) {
    
    // Get form data
    $fullname = $_POST['fullname'];
    $enrollment_no = $_POST['enrollment_no'];
    $registration_no = $_POST['registration_no'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $course = $_POST['course'];
    $branch = $_POST['branch'];
    $batch_year = $_POST['batch_year'];
    $semester = $_POST['semester'];
    
    // Check if email or enrollment already exists
    $check = mysqli_query($conn, "SELECT * FROM students WHERE email='$email' OR enrollment_no='$enrollment_no'");
    
    if(mysqli_num_rows($check) > 0) {
        $error = "Email or Enrollment Number already exists!";
    } else {
        // Encrypt password
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        
        // Insert into database
        $sql = "INSERT INTO students (fullname, enrollment_no, registration_no, email, password, course, branch, batch_year, semester) 
                VALUES ('$fullname', '$enrollment_no', '$registration_no', '$email', '$hashed_password', '$course', '$branch', '$batch_year', '$semester')";
        
        if(mysqli_query($conn, $sql)) {
            $success = "Registration Successful! You can now login.";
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
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Registration - NIIS College</title>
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
            max-width: 700px;
            margin: 0 auto;
            box-shadow: 0 20px 40px rgba(0,0,0,0.2);
        }
        h2 {
            text-align: center;
            color: #4CAF50;
            margin-bottom: 10px;
        }
        .subtitle {
            text-align: center;
            color: #666;
            margin-bottom: 30px;
        }
        .form-group {
            margin-bottom: 15px;
        }
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        input, select {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
        }
        .row {
            display: flex;
            gap: 15px;
            margin-bottom: 15px;
        }
        .row .form-group {
            flex: 1;
            margin-bottom: 0;
        }
        button {
            width: 100%;
            padding: 12px;
            background: #4CAF50;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
            margin-top: 10px;
        }
        button:hover {
            background: #2E7D32;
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
            color: #4CAF50;
            text-decoration: none;
        }
        .footer {
            text-align: center;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #eee;
            color: #999;
            font-size: 12px;
        }
    </style>
    <script>
        // Dynamic branches based on course selection
        function updateBranches() {
            var course = document.getElementById('course').value;
            var branchSelect = document.getElementById('branch');
            
            // Clear existing options
            branchSelect.innerHTML = '<option value="">Select Branch</option>';
            
            // Define branches for each course
            var branches = {
                'B.Tech': ['Computer Science', 'Information Technology', 'Electronics', 'Mechanical', 'Civil', 'Electrical'],
                'M.Tech': ['Computer Science', 'VLSI Design', 'Structural Engineering', 'Thermal Engineering'],
                'BCA': ['Computer Application', 'Cloud Computing', 'Data Science'],
                'MCA': ['Computer Application', 'Artificial Intelligence', 'Cyber Security'],
                'MBA': ['Finance', 'Marketing', 'Human Resources', 'Business Analytics'],
                'BBA': ['General Management', 'Marketing', 'Finance'],
                'B.Com': ['Accounting', 'Taxation', 'Banking', 'Economics'],
                'M.Com': ['Advanced Accounting', 'Finance', 'International Business'],
                'BA': ['Economics', 'English', 'History', 'Political Science', 'Sociology'],
                'MA': ['Economics', 'English', 'History', 'Political Science'],
                'B.Sc': ['Physics', 'Chemistry', 'Mathematics', 'Biology', 'Computer Science'],
                'M.Sc': ['Physics', 'Chemistry', 'Mathematics', 'Computer Science'],
                'Ph.D': ['Computer Science', 'Mathematics', 'Physics', 'Chemistry', 'Management']
            };
            
            if(branches[course]) {
                for(var i = 0; i < branches[course].length; i++) {
                    var option = document.createElement('option');
                    option.value = branches[course][i];
                    option.text = branches[course][i];
                    branchSelect.appendChild(option);
                }
            }
        }
    </script>
</head>
<body>

<div class="container">
    <h2>Student Registration</h2>
    <p class="subtitle">Create your account to apply for leave</p>
    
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
        
        <div class="row">
            <div class="form-group">
                <label>Enrollment Number</label>
                <input type="text" name="enrollment_no" required>
            </div>
            <div class="form-group">
                <label>Registration Number</label>
                <input type="text" name="registration_no" required>
            </div>
        </div>
        
        <div class="row">
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" required>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" required>
                </div>
        </div>
        
        <div class="row">
            <div class="form-group">
                <label>Course</label>
                <select id="course" name="course" onchange="updateBranches()" required>
                    <option value="">Select Course</option>
                    <option value="B.Tech">B.Tech (Bachelor of Technology)</option>
                    <option value="M.Tech">M.Tech (Master of Technology)</option>
                    <option value="BCA">BCA (Bachelor of Computer Applications)</option>
                    <option value="MCA">MCA (Master of Computer Applications)</option>
                    <option value="MBA">MBA (Master of Business Administration)</option>
                    <option value="BBA">BBA (Bachelor of Business Administration)</option>
                    <option value="B.Com">B.Com (Bachelor of Commerce)</option>
                    <option value="M.Com">M.Com (Master of Commerce)</option>
                    <option value="BA">BA (Bachelor of Arts)</option>
                    <option value="MA">MA (Master of Arts)</option>
                    <option value="B.Sc">B.Sc (Bachelor of Science)</option>
                    <option value="M.Sc">M.Sc (Master of Science)</option>
                    <option value="Ph.D">Ph.D (Doctorate)</option>
                </select>
            </div>
            <div class="form-group">
                <label>Branch/Specialization</label>
                <select id="branch" name="branch" required>
                    <option value="">Select Course First</option>
                </select>
            </div>
        </div>
        
        <div class="row">
            <div class="form-group">
                <label>Batch Year</label>
                <input type="text" name="batch_year" placeholder="e.g., 2024-2028" required>
            </div>
            <div class="form-group">
                <label>Semester</label>
                <select name="semester" required>
                    <option value="">Select Semester</option>
                    <option>1st Semester</option>
                    <option>2nd Semester</option>
                    <option>3rd Semester</option>
                    <option>4th Semester</option>
                    <option>5th Semester</option>
                    <option>6th Semester</option>
                    <option>7th Semester</option>
                    <option>8th Semester</option>
                </select>
            </div>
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