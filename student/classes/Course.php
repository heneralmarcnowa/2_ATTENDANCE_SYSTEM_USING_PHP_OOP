<?php

class Course extends Database {

    public function createCourse($course_code, $course_name, $description = '') {
        $sql = "INSERT INTO courses (course_code, course_name, description) VALUES (?, ?, ?)";
        try {
            $this->executeNonQuery($sql, [$course_code, $course_name, $description]);
            return true;
        } catch (\PDOException $e) {
            return false;
        }
    }

    public function courseCodeExists($course_code) {
        $sql = "SELECT COUNT(*) as count FROM courses WHERE course_code = ?";
        $count = $this->executeQuerySingle($sql, [$course_code]);
        return $count['count'] > 0;
    }

    public function getAllCourses() {
        $sql = "SELECT * FROM courses ORDER BY course_name";
        return $this->executeQuery($sql);
    }

    public function getCourseById($course_id) {
        $sql = "SELECT * FROM courses WHERE course_id = ?";
        return $this->executeQuerySingle($sql, [$course_id]);
    }

    public function getCourseByCode($course_code) {
        $sql = "SELECT * FROM courses WHERE course_code = ?";
        return $this->executeQuerySingle($sql, [$course_code]);
    }

    public function updateCourse($course_id, $course_code, $course_name, $description = '') {
        $sql = "UPDATE courses SET course_code = ?, course_name = ?, description = ? WHERE course_id = ?";
        try {
            $this->executeNonQuery($sql, [$course_code, $course_name, $description, $course_id]);
            return true;
        } catch (\PDOException $e) {
            return false;
        }
    }

    public function deleteCourse($course_id) {
        if ($this->courseHasStudents($course_id)) {
            return false;
        }
        
        $sql = "DELETE FROM courses WHERE course_id = ?";
        try {
            $this->executeNonQuery($sql, [$course_id]);
            return true;
        } catch (\PDOException $e) {
            return false;
        }
    }

    public function courseHasStudents($course_id) {
        $sql = "SELECT COUNT(*) as count FROM students WHERE course_id = ?";
        $count = $this->executeQuerySingle($sql, [$course_id]);
        return $count['count'] > 0;
    }

    public function getStudentCount($course_id, $year_level = null) {
        if ($year_level) {
            $sql = "SELECT COUNT(*) as count FROM students WHERE course_id = ? AND year_level = ?";
            $count = $this->executeQuerySingle($sql, [$course_id, $year_level]);
        } else {
            $sql = "SELECT COUNT(*) as count FROM students WHERE course_id = ?";
            $count = $this->executeQuerySingle($sql, [$course_id]);
        }
        return $count['count'];
    }

    public function getCoursesWithStudentCounts() {
        $sql = "SELECT c.*, 
                       COUNT(s.student_id) as total_students,
                       COUNT(CASE WHEN s.year_level = '1' THEN 1 END) as year1_count,
                       COUNT(CASE WHEN s.year_level = '2' THEN 1 END) as year2_count,
                       COUNT(CASE WHEN s.year_level = '3' THEN 1 END) as year3_count,
                       COUNT(CASE WHEN s.year_level = '4' THEN 1 END) as year4_count
                FROM courses c 
                LEFT JOIN students s ON c.course_id = s.course_id 
                GROUP BY c.course_id 
                ORDER BY c.course_name";
        return $this->executeQuery($sql);
    }
}

?>
