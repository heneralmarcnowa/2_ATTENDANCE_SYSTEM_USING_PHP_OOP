<?php  

class User extends Database {

    public function startSession() {
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }
    }

    public function usernameExists($username) {
        $sql = "SELECT COUNT(*) as username_count FROM users WHERE username = ?";
        $count = $this->executeQuerySingle($sql, [$username]);
        return $count['username_count'] > 0;
    }

    public function emailExists($email) {
        $sql = "SELECT COUNT(*) as email_count FROM users WHERE email = ?";
        $count = $this->executeQuerySingle($sql, [$email]);
        return $count['email_count'] > 0;
    }

    public function registerUser($username, $email, $password, $role = 'student') {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $sql = "INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, ?)";
        try {
            $this->executeNonQuery($sql, [$username, $email, $hashed_password, $role]);
            return true;
        } catch (\PDOException $e) {
            return false;
        }
    }

    public function loginUser($email, $password) {
        $sql = "SELECT user_id, username, password, role FROM users WHERE email = ?";
        $user = $this->executeQuerySingle($sql, [$email]);

        if ($user && password_verify($password, $user['password'])) {
            $this->startSession();
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];
            return true;
        }
        return false;
    }

    public function isLoggedIn() {
        $this->startSession();
        return isset($_SESSION['user_id']);
    }

    public function isAdmin() {
        $this->startSession();
        return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
    }

    public function isStudent() {
        $this->startSession();
        return isset($_SESSION['role']) && $_SESSION['role'] === 'student';
    }

    public function getUserRole() {
        $this->startSession();
        return $_SESSION['role'] ?? null;
    }

    public function getCurrentUserId() {
        $this->startSession();
        return $_SESSION['user_id'] ?? null;
    }

    public function logout() {
        $this->startSession();
        session_unset();
        session_destroy();
    }

    public function getUsers($id = null) {
        if ($id) {
            $sql = "SELECT user_id, username, email, role FROM users WHERE user_id = ?";
            return $this->executeQuerySingle($sql, [$id]);
        }
        $sql = "SELECT user_id, username, email, role FROM users";
        return $this->executeQuery($sql);
    }

    public function updateUser($id, $username, $email, $role) {
        $sql = "UPDATE users SET username = ?, email = ?, role = ? WHERE user_id = ?";
        return $this->executeNonQuery($sql, [$username, $email, $role, $id]);
    }

    public function deleteUser($id) {
        $sql = "DELETE FROM users WHERE user_id = ?";
        return $this->executeNonQuery($sql, [$id]);
    }
}

?>
