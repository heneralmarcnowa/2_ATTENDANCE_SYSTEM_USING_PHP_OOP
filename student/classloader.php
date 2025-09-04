<?php
spl_autoload_register(function ($class_name) {
    $class_file = __DIR__ . '/classes/' . $class_name . '.php';
    if (file_exists($class_file)) {
        require_once $class_file;
    }
});

require_once __DIR__ . '/dbConfig/Database.php';
require_once __DIR__ . '/classes/User.php';
require_once __DIR__ . '/classes/Student.php';
require_once __DIR__ . '/classes/Course.php';
require_once __DIR__ . '/classes/Attendance.php';
?>
