<?php
date_default_timezone_set('Asia/Manila');

require_once 'classloader.php';

$user = new User();
$student = new Student();
$attendance = new Attendance();

// Check if user is logged in and is student
if (!$user->isLoggedIn() || !$user->isStudent()) {
    header('Location: login.php');
    exit();
}

// Get current student information
$currentUserId = $user->getCurrentUserId();
$studentInfo = $student->getStudentByUserId($currentUserId);

if (!$studentInfo) {
    $user->logout();
    header('Location: login.php');
    exit();
}

$message = '';
$error = '';

// Handle attendance filing
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'file_attendance') {
    $today = date('Y-m-d');
    $currentTime = date('H:i:s');
    
    // Check if already filed attendance today
    if ($attendance->hasAttendanceForDate($studentInfo['student_id'], $today)) {
        $error = 'You have already filed your attendance for today.';
    } else {
        // Determine if late (after 8:00 AM)
        $isLate = $attendance->isLate($currentTime, '08:00:00');
        $remarks = $_POST['remarks'] ?? '';
        
        if ($attendance->recordAttendance($studentInfo['student_id'], $today, $currentTime, $isLate, $remarks)) {
            $message = 'Attendance filed successfully! ' . ($isLate ? 'Marked as late.' : 'On time.');
        } else {
            $error = 'Failed to file attendance. Please try again.';
        }
    }
}

// Get attendance history
$attendanceHistory = $attendance->getStudentAttendanceHistory($studentInfo['student_id'], 10);

// Check if already filed today
$today = date('Y-m-d');
$alreadyFiledToday = $attendance->hasAttendanceForDate($studentInfo['student_id'], $today);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Dashboard</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 50px; }
        .header { background: #007bff; color: white; padding: 20px; margin-bottom: 30px; }
        .info-box { background: #f8f9fa; padding: 20px; margin-bottom: 20px; border: 1px solid #ddd; }
        .attendance-box { background: #d4edda; padding: 20px; margin-bottom: 20px; border: 1px solid #c3e6cb; }
        .form-group { margin: 15px 0; }
        input, textarea { width: 300px; padding: 8px; }
        button { padding: 10px 20px; background: #28a745; color: white; border: none; cursor: pointer; }
        .error { color: red; margin: 10px 0; }
        .success { color: green; margin: 10px 0; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        th { background: #f8f9fa; }
        .late { background: #ffcccc; }
        .ontime { background: #ccffcc; }
        .logout { float: right; }
        .logout a { color: white; text-decoration: none; }
    </style>
</head>
<body>
    <div class="header">
        <h2>Student Dashboard</h2>
        <div class="logout"><a href="logout.php">Logout</a></div>
        <p>Welcome, <?php echo htmlspecialchars($studentInfo['first_name'] . ' ' . $studentInfo['last_name']); ?></p>
    </div>

    <?php if ($message): ?>
        <div class="success"><?php echo htmlspecialchars($message); ?></div>
    <?php endif; ?>
    
    <?php if ($error): ?>
        <div class="error"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <!-- Student Information -->
    <div class="info-box">
        <h3>Student Information</h3>
        <p><strong>Student Number:</strong> <?php echo htmlspecialchars($studentInfo['student_number']); ?></p>
        <p><strong>Name:</strong> <?php echo htmlspecialchars($studentInfo['first_name'] . ' ' . $studentInfo['last_name']); ?></p>
        <p><strong>Course:</strong> <?php echo htmlspecialchars($studentInfo['course_code'] . ' - ' . $studentInfo['course_name']); ?></p>
        <p><strong>Year Level:</strong> <?php echo htmlspecialchars($studentInfo['year_level']); ?> Year</p>
    </div>

    <!-- File Attendance -->
    <div class="attendance-box">
        <h3>File Attendance</h3>
        <p><strong>Today:</strong> <?php echo date('F j, Y'); ?></p>
        <p><strong>Current Time:</strong> <?php echo date('H:i:s'); ?></p>
        
        <?php if ($alreadyFiledToday): ?>
            <p style="color: blue;"><strong>You have already filed your attendance for today.</strong></p>
        <?php else: ?>
            <form method="POST">
                <input type="hidden" name="action" value="file_attendance">
                <div class="form-group">
                    <label>Remarks (Optional):</label><br>
                    <textarea name="remarks" rows="3" placeholder="Any additional notes..."></textarea>
                </div>
                <div class="form-group">
                    <button type="submit">File Attendance Now</button>
                </div>
            </form>
            
            <?php if ((int)date('H') >= 8): ?>
                <p style="color: orange;"><strong>Note:</strong> Filing after 8:00 AM will be marked as late.</p>
            <?php endif; ?>
        <?php endif; ?>
    </div>

    <!-- Attendance History -->
    <h3>Recent Attendance History</h3>
    <?php if (empty($attendanceHistory)): ?>
        <p>No attendance records found.</p>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Time In</th>
                    <th>Status</th>
                    <th>Remarks</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($attendanceHistory as $record): ?>
                    <tr class="<?php echo $record['is_late'] ? 'late' : 'ontime'; ?>">
                        <td><?php echo date('M j, Y', strtotime($record['attendance_date'])); ?></td>
                        <td><?php echo date('g:i A', strtotime($record['time_in'])); ?></td>
                        <td><?php echo $record['is_late'] ? 'Late' : 'On Time'; ?></td>
                        <td><?php echo htmlspecialchars($record['remarks'] ?: '-'); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</body>
</html>
