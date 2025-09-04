<?php
require_once 'classloader.php';

$user = new User();
$student = new Student();
$course = new Course();

// Redirect if already logged in
if ($user->isLoggedIn()) {
    if ($user->isStudent()) {
        header('Location: index.php');
    } else {
        header('Location: ../admin/index.php');
    }
    exit();
}

$courses = $course->getAllCourses();
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    $student_number = trim($_POST['student_number'] ?? '');
    $first_name = trim($_POST['first_name'] ?? '');
    $last_name = trim($_POST['last_name'] ?? '');
    $course_id = $_POST['course_id'] ?? '';
    $year_level = $_POST['year_level'] ?? '';

    // Validation
    if (empty($username) || empty($email) || empty($password) || empty($student_number) || 
        empty($first_name) || empty($last_name) || empty($course_id) || empty($year_level)) {
        $error = 'All fields are required.';
    } elseif ($password !== $confirm_password) {
        $error = 'Passwords do not match.';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters long.';
    } elseif ($user->usernameExists($username)) {
        $error = 'Username already exists.';
    } elseif ($user->emailExists($email)) {
        $error = 'Email already exists.';
    } elseif ($student->studentNumberExists($student_number)) {
        $error = 'Student number already exists.';
    } else {
        // Register student
        if ($student->registerStudent($username, $email, $password, $student_number, $first_name, $last_name, $course_id, $year_level)) {
            $success = 'Registration successful! You can now login.';
        } else {
            $error = 'Registration failed. Please try again.';
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Registration</title>
    <style>
        body { 
            font-family: Arial, sans-serif; 
            margin: 0; 
            padding: 50px;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            background-color: #f5f5f5;
        }
        .container {
            background: white;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 400px;
        }
        h2 {
            text-align: center;
            margin-bottom: 30px;
            color: #333;
        }
        .form-group { margin: 15px 0; }
        input, select { 
            width: 100%; 
            padding: 12px; 
            border: 1px solid #ddd;
            border-radius: 5px;
            box-sizing: border-box;
            font-size: 14px;
        }
        button { 
            width: 100%;
            padding: 12px 20px; 
            background: #28a745; 
            color: white; 
            border: none; 
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            margin-top: 10px;
        }
        button:hover {
            background: #218838;
        }
        .error { 
            color: red; 
            margin: 10px 0; 
            text-align: center;
            padding: 10px;
            background: #f8d7da;
            border: 1px solid #f5c6cb;
            border-radius: 5px;
        }
        .success { 
            color: green; 
            margin: 10px 0; 
            text-align: center;
            padding: 10px;
            background: #d4edda;
            border: 1px solid #c3e6cb;
            border-radius: 5px;
        }
        .links { 
            margin-top: 20px; 
            text-align: center;
        }
        .links a { 
            margin: 0 10px; 
            text-decoration: none; 
            color: #007bff;
        }
        .links a:hover {
            text-decoration: underline;
        }
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
            color: #555;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Student Registration</h2>
        
        <?php if ($error): ?>
            <div class="error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        
        <?php if ($success): ?>
            <div class="success"><?php echo htmlspecialchars($success); ?></div>
        <?php endif; ?>

        <form method="POST">
        <div class="form-group">
            <label>First Name:</label><br>
            <input type="text" name="first_name" value="<?php echo htmlspecialchars($_POST['first_name'] ?? ''); ?>" required>
        </div>

        <div class="form-group">
            <label>Last Name:</label><br>
            <input type="text" name="last_name" value="<?php echo htmlspecialchars($_POST['last_name'] ?? ''); ?>" required>
        </div>

        <div class="form-group">
            <label>Student Number:</label><br>
            <input type="text" name="student_number" value="<?php echo htmlspecialchars($_POST['student_number'] ?? ''); ?>" required>
        </div>

        <div class="form-group">
            <label>Username:</label><br>
            <input type="text" name="username" value="<?php echo htmlspecialchars($_POST['username'] ?? ''); ?>" required>
        </div>

        <div class="form-group">
            <label>Email:</label><br>
            <input type="email" name="email" value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>" required>
        </div>

        <div class="form-group">
            <label>Course:</label><br>
            <select name="course_id" required>
                <option value="">Select Course</option>
                <?php foreach ($courses as $c): ?>
                    <option value="<?php echo $c['course_id']; ?>" 
                            <?php echo (($_POST['course_id'] ?? '') == $c['course_id']) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($c['course_code'] . ' - ' . $c['course_name']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label>Year Level:</label><br>
            <select name="year_level" required>
                <option value="">Select Year</option>
                <option value="1" <?php echo (($_POST['year_level'] ?? '') == '1') ? 'selected' : ''; ?>>1st Year</option>
                <option value="2" <?php echo (($_POST['year_level'] ?? '') == '2') ? 'selected' : ''; ?>>2nd Year</option>
                <option value="3" <?php echo (($_POST['year_level'] ?? '') == '3') ? 'selected' : ''; ?>>3rd Year</option>
                <option value="4" <?php echo (($_POST['year_level'] ?? '') == '4') ? 'selected' : ''; ?>>4th Year</option>
            </select>
        </div>

        <div class="form-group">
            <label>Password:</label><br>
            <input type="password" name="password" required>
        </div>

        <div class="form-group">
            <label>Confirm Password:</label><br>
            <input type="password" name="confirm_password" required>
        </div>

        <div class="form-group">
            <button type="submit">Register</button>
        </div>
        </form>

        <div class="links">
            <a href="login.php">Login</a> |
            <a href="../admin/register.php">Register as Admin</a>
        </div>
    </div>
</body>
</html>
