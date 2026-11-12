<?php
session_start();

if (isset($_SESSION['user_id']) && isset($_SESSION['role'])) {
    switch ($_SESSION['role']) {
        case 'student':
            header("Location: dashboard/student_dashboard.php");
            exit();
        case 'staff':
            header("Location: dashboard/staff_dashboard.php");
            exit();
        case 'warden':
            header("Location: dashboard/warden_dashboard.php");
            exit();
        case 'admin':
            header("Location: dashboard/admin_dashboard.php");
            exit();
    }
}

header("Location: auth/login.php");
exit();

