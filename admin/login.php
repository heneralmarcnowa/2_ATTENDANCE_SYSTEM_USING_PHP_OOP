<?php
require_once 'classloader.php';

$user = new User();

// Redirect if already logged in
if ($user->isLoggedIn()) {
    if ($user->isAdmin()) {
        header('Location: index.php');
    } else {
        header('Location: ../student/index.php');
    }
    exit();
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        $error = 'Email and password are required.';
    } else {
        if ($user->loginUser($email, $password)) {
            // Check if user is an admin
            if ($user->isAdmin()) {
                header('Location: index.php');
                exit();
            } else {
                $user->logout();
                $error = 'Access denied. This login is for administrators only.';
            }
        } else {
            $error = 'Invalid email or password.';
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Login</title>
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
        input { 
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
            background: #dc3545; 
            color: white; 
            border: none; 
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            margin-top: 10px;
        }
        button:hover {
            background: #c82333;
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
        <h2>Admin Login</h2>
        
        <?php if ($error): ?>
            <div class="error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <form method="POST">
        <div class="form-group">
            <label>Email:</label><br>
            <input type="email" name="email" value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>" required>
        </div>

        <div class="form-group">
            <label>Password:</label><br>
            <input type="password" name="password" required>
        </div>

        <div class="form-group">
            <button type="submit">Login</button>
        </div>
        </form>

        <div class="links">
            <a href="register.php">Register as Admin</a> |
            <a href="../student/login.php">Student Login</a>
        </div>
    </div>
</body>
</html>
