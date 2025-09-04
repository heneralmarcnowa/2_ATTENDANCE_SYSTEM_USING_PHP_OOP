<?php

class Attendance extends Database {

    public function recordAttendance($student_id, $attendance_date, $time_in, $is_late = false, $remarks = '') {
        $sql = "INSERT INTO attendance (student_id, attendance_date, time_in, is_late, remarks) VALUES (?, ?, ?, ?, ?)";
        try {
            $this->executeNonQuery($sql, [$student_id, $attendance_date, $time_in, (int)$is_late, $remarks]);
            return true;
        } catch (\PDOException $e) {
            return false;
        }
    }

    public function hasAttendanceForDate($student_id, $attendance_date) {
        $sql = "SELECT COUNT(*) as count FROM attendance WHERE student_id = ? AND attendance_date = ?";
        $count = $this->executeQuerySingle($sql, [$student_id, $attendance_date]);
        return $count['count'] > 0;
    }

    public function getStudentAttendanceHistory($student_id, $limit = null) {
        $sql = "SELECT a.*, s.first_name, s.last_name, s.student_number, c.course_name, c.course_code 
                FROM attendance a 
                JOIN students s ON a.student_id = s.student_id 
                JOIN courses c ON s.course_id = c.course_id 
                WHERE a.student_id = ? 
                ORDER BY a.attendance_date DESC, a.time_in DESC";
        
        if ($limit) {
            $sql .= " LIMIT " . (int)$limit;
        }
        
        return $this->executeQuery($sql, [$student_id]);
    }

    public function getAttendanceByCourseAndYear($course_id, $year_level, $date_from = null, $date_to = null) {
        $sql = "SELECT a.*, s.first_name, s.last_name, s.student_number, c.course_name, c.course_code 
                FROM attendance a 
                JOIN students s ON a.student_id = s.student_id 
                JOIN courses c ON s.course_id = c.course_id 
                WHERE s.course_id = ? AND s.year_level = ?";
        
        $params = [$course_id, $year_level];
        
        if ($date_from) {
            $sql .= " AND a.attendance_date >= ?";
            $params[] = $date_from;
        }
        
        if ($date_to) {
            $sql .= " AND a.attendance_date <= ?";
            $params[] = $date_to;
        }
        
        $sql .= " ORDER BY a.attendance_date DESC, s.last_name, s.first_name";
        
        return $this->executeQuery($sql, $params);
    }

    public function getStudentAttendanceStats($student_id, $date_from = null, $date_to = null) {
        $sql = "SELECT 
                    COUNT(*) as total_days,
                    COUNT(CASE WHEN is_late = 0 THEN 1 END) as on_time_days,
                    COUNT(CASE WHEN is_late = 1 THEN 1 END) as late_days,
                    MIN(attendance_date) as first_attendance,
                    MAX(attendance_date) as last_attendance
                FROM attendance 
                WHERE student_id = ?";
        
        $params = [$student_id];
        
        if ($date_from) {
            $sql .= " AND attendance_date >= ?";
            $params[] = $date_from;
        }
        
        if ($date_to) {
            $sql .= " AND attendance_date <= ?";
            $params[] = $date_to;
        }
        
        return $this->executeQuerySingle($sql, $params);
    }

    public function getCourseAttendanceStats($course_id, $year_level, $date_from = null, $date_to = null) {
        $sql = "SELECT 
                    COUNT(DISTINCT s.student_id) as total_students,
                    COUNT(a.attendance_id) as total_attendance_records,
                    COUNT(CASE WHEN a.is_late = 0 THEN 1 END) as on_time_records,
                    COUNT(CASE WHEN a.is_late = 1 THEN 1 END) as late_records,
                    AVG(CASE WHEN a.is_late = 0 THEN 1 ELSE 0 END) * 100 as on_time_percentage
                FROM students s 
                LEFT JOIN attendance a ON s.student_id = a.student_id 
                WHERE s.course_id = ? AND s.year_level = ?";
        
        $params = [$course_id, $year_level];
        
        if ($date_from) {
            $sql .= " AND (a.attendance_date IS NULL OR a.attendance_date >= ?)";
            $params[] = $date_from;
        }
        
        if ($date_to) {
            $sql .= " AND (a.attendance_date IS NULL OR a.attendance_date <= ?)";
            $params[] = $date_to;
        }
        
        return $this->executeQuerySingle($sql, $params);
    }

    public function getDailyAttendanceSummary($date) {
        $sql = "SELECT 
                    c.course_name,
                    c.course_code,
                    s.year_level,
                    COUNT(a.attendance_id) as present_count,
                    COUNT(CASE WHEN a.is_late = 1 THEN 1 END) as late_count,
                    (SELECT COUNT(*) FROM students WHERE course_id = c.course_id AND year_level = s.year_level) as total_students
                FROM attendance a 
                JOIN students s ON a.student_id = s.student_id 
                JOIN courses c ON s.course_id = c.course_id 
                WHERE a.attendance_date = ? 
                GROUP BY c.course_id, s.year_level 
                ORDER BY c.course_name, s.year_level";
        
        return $this->executeQuery($sql, [$date]);
    }

    public function updateAttendance($attendance_id, $time_in, $is_late, $remarks = '') {
        $sql = "UPDATE attendance SET time_in = ?, is_late = ?, remarks = ? WHERE attendance_id = ?";
        try {
            $this->executeNonQuery($sql, [$time_in, (int)$is_late, $remarks, $attendance_id]);
            return true;
        } catch (\PDOException $e) {
            return false;
        }
    }

    public function deleteAttendance($attendance_id) {
        $sql = "DELETE FROM attendance WHERE attendance_id = ?";
        try {
            $this->executeNonQuery($sql, [$attendance_id]);
            return true;
        } catch (\PDOException $e) {
            return false;
        }
    }

    public function isLate($time_in, $cutoff_time = '08:00:00') {
        return $time_in > $cutoff_time;
    }
}

?>
