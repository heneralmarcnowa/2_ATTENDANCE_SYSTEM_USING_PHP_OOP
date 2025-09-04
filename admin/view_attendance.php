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

// Get course ID from URL
$course_id = $_GET['course_id'] ?? '';
if (empty($course_id)) {
    header('Location: index.php');
    exit();
}

// Get course information
$courseInfo = $course->getCourseById($course_id);
if (!$courseInfo) {
    header('Location: index.php');
    exit();
}

// Get filters
$year_level = $_GET['year_level'] ?? '';

// Get students in this course
$students = $student->getAllStudents($course_id, $year_level);

// Get attendance records
$attendanceRecords = [];
if (!empty($year_level)) {
    $attendanceRecords = $attendance->getAttendanceByCourseAndYear($course_id, $year_level);
}

// Get unique year levels for this course
$yearLevels = [];
foreach ($students as $s) {
    if (!in_array($s['year_level'], $yearLevels)) {
        $yearLevels[] = $s['year_level'];
    }
}
sort($yearLevels);
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Attendance - <?php echo htmlspecialchars($courseInfo['course_code']); ?></title>
    <style>
        body { font-family: Arial, sans-serif; margin: 50px; }
        .header { background: #dc3545; color: white; padding: 20px; margin-bottom: 30px; }
        .filter-box { background: #f8f9fa; padding: 20px; margin-bottom: 20px; border: 1px solid #ddd; }
        .form-group { margin: 15px 0; }
        select { width: 200px; padding: 8px; }
        button { padding: 10px 20px; background: #007bff; color: white; border: none; cursor: pointer; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        th { background: #f8f9fa; }
        .late { background: #ffcccc; }
        .ontime { background: #ccffcc; }
        .back-btn { background: #6c757d; color: white; padding: 10px 15px; text-decoration: none; margin-bottom: 20px; display: inline-block; }
    </style>
</head>
<body>
    <a href="index.php" class="back-btn">← Back to Dashboard</a>

    <div class="header">
        <h2><?php echo htmlspecialchars($courseInfo['course_code'] . ' - ' . $courseInfo['course_name']); ?></h2>
        <?php if ($courseInfo['description']): ?>
            <p><?php echo htmlspecialchars($courseInfo['description']); ?></p>
        <?php endif; ?>
    </div>

    <!-- Filter -->
    <div class="filter-box">
        <h3>Filter Attendance Records</h3>
        <form method="GET">
            <input type="hidden" name="course_id" value="<?php echo htmlspecialchars($course_id); ?>">
            <div class="form-group">
                <label>Year Level:</label><br>
                <select name="year_level" required>
                    <option value="">Select Year Level</option>
                    <?php foreach ($yearLevels as $level): ?>
                        <option value="<?php echo $level; ?>" <?php echo ($year_level == $level) ? 'selected' : ''; ?>>
                            <?php echo $level; ?> Year
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <button type="submit">View Attendance</button>
                <a href="?course_id=<?php echo htmlspecialchars($course_id); ?>" style="margin-left: 10px;">Clear Filter</a>
            </div>
        </form>
    </div>

    <?php if (!empty($year_level)): ?>
        <!-- Attendance Records -->
        <h3>Attendance Records - Year <?php echo htmlspecialchars($year_level); ?></h3>
        <?php if (empty($attendanceRecords)): ?>
            <p>No attendance records found for this year level.</p>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>Student Number</th>
                        <th>Student Name</th>
                        <th>Date</th>
                        <th>Time In</th>
                        <th>Status</th>
                        <th>Remarks</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($attendanceRecords as $record): ?>
                        <tr class="<?php echo $record['is_late'] ? 'late' : 'ontime'; ?>">
                            <td><?php echo htmlspecialchars($record['student_number']); ?></td>
                            <td><?php echo htmlspecialchars($record['first_name'] . ' ' . $record['last_name']); ?></td>
                            <td><?php echo date('M j, Y', strtotime($record['attendance_date'])); ?></td>
                            <td><?php echo date('g:i A', strtotime($record['time_in'])); ?></td>
                            <td><?php echo $record['is_late'] ? 'Late' : 'On Time'; ?></td>
                            <td><?php echo htmlspecialchars($record['remarks'] ?: '-'); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>

        <!-- Students List -->
        <h3>All Students - Year <?php echo htmlspecialchars($year_level); ?></h3>
        <?php 
        $studentsInYear = array_filter($students, function($s) use ($year_level) {
            return $s['year_level'] == $year_level;
        });
        ?>
        <table>
            <thead>
                <tr>
                    <th>Student Number</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Total Attendance</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($studentsInYear as $s): ?>
                    <?php
                    $studentAttendanceCount = count(array_filter($attendanceRecords, function($r) use ($s) {
                        return $r['student_number'] == $s['student_number'];
                    }));
                    ?>
                    <tr>
                        <td><?php echo htmlspecialchars($s['student_number']); ?></td>
                        <td><?php echo htmlspecialchars($s['first_name'] . ' ' . $s['last_name']); ?></td>
                        <td><?php echo htmlspecialchars($s['email']); ?></td>
                        <td><?php echo $studentAttendanceCount; ?> records</td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p><strong>Please select a year level to view attendance records.</strong></p>
    <?php endif; ?>
</body>
</html>
