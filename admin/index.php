<?php
date_default_timezone_set('Asia/Manila');

require_once 'classloader.php';

$user = new User();
$course = new Course();
$student = new Student();
$attendance = new Attendance();

// Check if user is logged in and is admin
if (!$user->isLoggedIn() || !$user->isAdmin()) {
    header('Location: login.php');
    exit();
}

// Handle course operations
$message = '';
$error = '';
$edit_course = null;

// Check if editing a course
if (isset($_GET['edit']) && is_numeric($_GET['edit'])) {
    $edit_course = $course->getCourseById($_GET['edit']);
    if (!$edit_course) {
        $error = 'Course not found.';
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'add_course':
                $course_code = trim($_POST['course_code'] ?? '');
                $course_name = trim($_POST['course_name'] ?? '');
                $description = trim($_POST['description'] ?? '');
                
                if (empty($course_code) || empty($course_name)) {
                    $error = 'Course code and name are required.';
                } elseif ($course->courseCodeExists($course_code)) {
                    $error = 'Course code already exists.';
                } else {
                    if ($course->createCourse($course_code, $course_name, $description)) {
                        $message = 'Course added successfully!';
                    } else {
                        $error = 'Failed to add course.';
                    }
                }
                break;
                
            case 'edit_course':
                $course_id = intval($_POST['course_id'] ?? 0);
                $course_code = trim($_POST['course_code'] ?? '');
                $course_name = trim($_POST['course_name'] ?? '');
                $description = trim($_POST['description'] ?? '');
                
                if (empty($course_code) || empty($course_name)) {
                    $error = 'Course code and name are required.';
                } else {
                    // Check if course code exists for other courses
                    $existing_course = $course->getCourseByCode($course_code);
                    if ($existing_course && $existing_course['course_id'] != $course_id) {
                        $error = 'Course code already exists for another course.';
                    } else {
                        if ($course->updateCourse($course_id, $course_code, $course_name, $description)) {
                            $message = 'Course updated successfully!';
                            $edit_course = null; // Clear edit mode
                        } else {
                            $error = 'Failed to update course.';
                        }
                    }
                }
                break;
        }
    }
}

// Get courses with student counts
$courses = $course->getCoursesWithStudentCounts();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 50px; }
        .header { background: #dc3545; color: white; padding: 20px; margin-bottom: 30px; }
        .form-box { background: #f8f9fa; padding: 20px; margin-bottom: 20px; border: 1px solid #ddd; }
        .form-group { margin: 15px 0; }
        input, textarea { width: 300px; padding: 8px; }
        button { padding: 10px 20px; background: #28a745; color: white; border: none; cursor: pointer; }
        .error { color: red; margin: 10px 0; }
        .success { color: green; margin: 10px 0; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        th { background: #f8f9fa; }
        .logout { float: right; }
        .logout a { color: white; text-decoration: none; }
        .view-btn { background: #007bff; color: white; padding: 5px 10px; text-decoration: none; margin-right: 5px; }
        .edit-btn { background: #ffc107; color: #212529; padding: 5px 10px; text-decoration: none; margin-right: 5px; }
        .btn { display: inline-block; margin-right: 5px; }
    </style>
</head>
<body>
    <div class="header">
        <h2>Admin Dashboard</h2>
        <div class="logout"><a href="logout.php">Logout</a></div>
        <p>Welcome, Administrator</p>
    </div>

    <?php if ($message): ?>
        <div class="success"><?php echo htmlspecialchars($message); ?></div>
    <?php endif; ?>
    
    <?php if ($error): ?>
        <div class="error"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <!-- Add/Edit Course -->
    <div class="form-box">
        <h3><?php echo $edit_course ? 'Edit Course' : 'Add New Course'; ?></h3>
        <form method="POST">
            <input type="hidden" name="action" value="<?php echo $edit_course ? 'edit_course' : 'add_course'; ?>">
            <?php if ($edit_course): ?>
                <input type="hidden" name="course_id" value="<?php echo $edit_course['course_id']; ?>">
            <?php endif; ?>
            <div class="form-group">
                <label>Course Code:</label><br>
                <input type="text" name="course_code" value="<?php echo $edit_course ? htmlspecialchars($edit_course['course_code']) : ''; ?>" required>
            </div>
            <div class="form-group">
                <label>Course Name:</label><br>
                <input type="text" name="course_name" value="<?php echo $edit_course ? htmlspecialchars($edit_course['course_name']) : ''; ?>" required>
            </div>
            <div class="form-group">
                <label>Description:</label><br>
                <textarea name="description" rows="3"><?php echo $edit_course ? htmlspecialchars($edit_course['description']) : ''; ?></textarea>
            </div>
            <div class="form-group">
                <button type="submit"><?php echo $edit_course ? 'Update Course' : 'Add Course'; ?></button>
                <?php if ($edit_course): ?>
                    <a href="index.php" style="margin-left: 10px; padding: 10px 20px; background: #6c757d; color: white; text-decoration: none;">Cancel</a>
                <?php endif; ?>
            </div>
        </form>
    </div>

    <!-- Courses List -->
    <h3>All Courses</h3>
    <?php if (empty($courses)): ?>
        <p>No courses found.</p>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>Course Code</th>
                    <th>Course Name</th>
                    <th>Total Students</th>
                    <th>Year Levels</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($courses as $c): ?>
                    <tr>
                        <td><strong><?php echo htmlspecialchars($c['course_code']); ?></strong></td>
                        <td><?php echo htmlspecialchars($c['course_name']); ?></td>
                        <td><?php echo $c['total_students']; ?> students</td>
                        <td>
                            1st: <?php echo $c['year1_count']; ?> |
                            2nd: <?php echo $c['year2_count']; ?> |
                            3rd: <?php echo $c['year3_count']; ?> |
                            4th: <?php echo $c['year4_count']; ?>
                        </td>
                        <td>
                            <a href="index.php?edit=<?php echo $c['course_id']; ?>" class="edit-btn">Edit</a>
                            <a href="view_attendance.php?course_id=<?php echo $c['course_id']; ?>" class="view-btn">View Attendance</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</body>
</html>
