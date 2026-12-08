<?php

session_start();

if (isset($_SESSION['user_id'])) {
    if ($_SESSION['role'] === 'student') {
        header("Location: ../dashboard/student_dashboard.php");
    } elseif ($_SESSION['role'] === 'staff') {
        header("Location: ../dashboard/staff_dashboard.php");
    } elseif ($_SESSION['role'] === 'warden') {
        header("Location: ../dashboard/warden_dashboard.php");
    } elseif ($_SESSION['role'] === 'admin') {
        header("Location: ../dashboard/admin_dashboard.php");
    }

    exit();
}

require "../classes/User.php";

$message = "";
$successMsg = "";

if (isset($_SESSION['reg_success'])) {
    $successMsg = $_SESSION['reg_success'];
    unset($_SESSION['reg_success']);
}

if (isset($_POST['login'])) {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $userObj = new User();

    $user = $userObj->login(
        $email,
        $password
    );
    if ($user) {

        if ($user['role'] == 'staff') {

            $staff = $userObj->getAuthorizedStaff(
                $user['email']
            );

            if (!$staff) {
                $message =
                    "Staff access revoked";

                $user = null;
            }
        } elseif ($user['role'] == 'warden') {

            $warden =
                $userObj->getAuthorizedWarden(
                    $user['email']
                );

            if (!$warden) {
                $message =
                    "Warden access revoked";

                $user = null;
            }
        }
    }

    if ($user) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['name'] = $user['name'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['department'] = $user['department'];

        if ($user['role'] === 'student') {
            header("Location: ../dashboard/student_dashboard.php");
        } elseif ($user['role'] === 'staff') {
            header("Location: ../dashboard/staff_dashboard.php");
        } elseif ($user['role'] === 'warden') {
            header("Location: ../dashboard/warden_dashboard.php");
        } elseif ($user['role'] === 'admin') {
            header("Location: ../dashboard/admin_dashboard.php");
        }
        exit();
    } elseif (empty($message)) {
        $message = "Invalid Email or Password";
    }
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Login</title>
    <link rel="stylesheet" href="../css/base.css">
    <link rel="stylesheet" href="../css/cards.css">
    <link rel="stylesheet" href="../css/dashboard.css">
    <link rel="stylesheet" href="../css/forms.css">
    <link rel="stylesheet" href="../css/tables.css">
    <link rel="stylesheet" href="../css/auth.css">
    <link rel="stylesheet" href="../css/responsive.css">
</head>

<body>

    <div class="login-container">

        <div class="login-card">

            <img src="../images/logo.png"

                class="login-logo">

            <h1>Hostel Complaint Management System</h1>

            <p class="subtitle">

                SSN College of Engineering


            </p>

            <?php
            if (!empty($successMsg)) {
            ?>
                <div class="success">
                    <?php echo htmlspecialchars($successMsg); ?>
                </div>
            <?php
            }
            if (!empty($message)) {
            ?>
                <div class="error">
                    <?php echo htmlspecialchars($message); ?>
                </div>
            <?php
            }
            ?>
            <div class="login-title">


                <h3>Welcome Back</h3>

                <p>

                    Login to continue

                </p>


            </div>
            <form method="post">

                <label>Email</label>

                <input
                    type="email"
                    name="email"
                    placeholder="Enter SSN Email"
                    required>

                <label>Password</label>

                <input
                    type="password"
                    name="password"
                    placeholder="Enter Password"
                    required>

                <button
                    type="submit"
                    name="login">
                    Login
                </button>

            </form>

            <br><br>

            <a href="forgot_password.php" class="forgot-link">
                Forgot Password?
            </a>

            <p class="auth-link">
                Don't have an account?
                <a href="register.php">
                    Register Here
                </a>
            </p>

        </div>

    </div>
</body>

</html>