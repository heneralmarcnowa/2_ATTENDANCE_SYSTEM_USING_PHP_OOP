<!DOCTYPE html>
<html>
<head>
    <title>Attendance System</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 50px; text-align: center; }
        .header { margin-bottom: 50px; }
        .section { display: inline-block; margin: 30px; padding: 30px; border: 2px solid #ddd; width: 300px; vertical-align: top; }
        .student-section { border-color: #007bff; }
        .admin-section { border-color: #dc3545; }
        .btn { padding: 10px 20px; margin: 10px; text-decoration: none; color: white; display: inline-block; }
        .btn-student { background: #007bff; }
        .btn-admin { background: #dc3545; }
        .btn-outline { background: white; color: #333; border: 1px solid #ddd; }
        .features { margin-top: 50px; }
        .feature { display: inline-block; margin: 20px; width: 200px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Attendance System</h1>
    </div>

    <div class="section student-section">
        <h3>For Students</h3>
        <a href="student/login.php" class="btn btn-student">Student Login</a><br>
        <a href="student/register.php" class="btn btn-outline">Register as Student</a>
    </div>

    <div class="section admin-section">
        <h3>For Administrators</h3>
        <a href="admin/login.php" class="btn btn-admin">Admin Login</a><br>
        <a href="admin/register.php" class="btn btn-outline">Register as Admin</a>
</div>
    </div>
</body>
</html>
