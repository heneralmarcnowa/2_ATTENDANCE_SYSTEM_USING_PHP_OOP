<?php

class Student extends User {

    public function registerStudent($username, $email, $password, $student_number, $first_name, $last_name, $course_id, $year_level) {
        try {
            if ($this->registerUser($username, $email, $password, 'student')) {
                $user_id = $this->lastInsertId();
                
                $sql = "INSERT INTO students (user_id, student_number, first_name, last_name, course_id, year_level) VALUES (?, ?, ?, ?, ?, ?)";
                $this->executeNonQuery($sql, [$user_id, $student_number, $first_name, $last_name, $course_id, $year_level]);
                return true;
            }
            return false;
        } catch (\PDOException $e) {
            return false;
        }
    }

    public function studentNumberExists($student_number) {
        $sql = "SELECT COUNT(*) as count FROM students WHERE student_number = ?";
        $count = $this->executeQuerySingle($sql, [$student_number]);
        return $count['count'] > 0;
    }

    public function getStudentByUserId($user_id) {
        $sql = "SELECT s.*, u.username, u.email, c.course_name, c.course_code 
                FROM students s 
                JOIN users u ON s.user_id = u.user_id 
                JOIN courses c ON s.course_id = c.course_id 
                WHERE s.user_id = ?";
        return $this->executeQuerySingle($sql, [$user_id]);
    }

    public function getStudentById($student_id) {
        $sql = "SELECT s.*, u.username, u.email, c.course_name, c.course_code 
                FROM students s 
                JOIN users u ON s.user_id = u.user_id 
                JOIN courses c ON s.course_id = c.course_id 
                WHERE s.student_id = ?";
        return $this->executeQuerySingle($sql, [$student_id]);
    }

    public function getAllStudents($course_id = null, $year_level = null) {
        $sql = "SELECT s.*, u.username, u.email, c.course_name, c.course_code 
                FROM students s 
                JOIN users u ON s.user_id = u.user_id 
                JOIN courses c ON s.course_id = c.course_id";
        
        $params = [];
        $conditions = [];
        
        if ($course_id) {
            $conditions[] = "s.course_id = ?";
            $params[] = $course_id;
        }
        
        if ($year_level) {
            $conditions[] = "s.year_level = ?";
            $params[] = $year_level;
        }
        
        if (!empty($conditions)) {
            $sql .= " WHERE " . implode(" AND ", $conditions);
        }
        
        $sql .= " ORDER BY s.last_name, s.first_name";
        
        return $this->executeQuery($sql, $params);
    }

    public function updateStudent($student_id, $first_name, $last_name, $course_id, $year_level) {
        $sql = "UPDATE students SET first_name = ?, last_name = ?, course_id = ?, year_level = ? WHERE student_id = ?";
        return $this->executeNonQuery($sql, [$first_name, $last_name, $course_id, $year_level, $student_id]);
    }

    public function deleteStudent($student_id) {
        $student = $this->getStudentById($student_id);
        if ($student) {
            return $this->deleteUser($student['user_id']);
        }
        return false;
    }
}

?>
