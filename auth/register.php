<?php

session_start();

require_once "../classes/User.php";
require_once "../config/mailer.php";

$message = "";
$messageType = "error";
$step = "register"; // 'register' or 'verify_otp'

// If already in middle of OTP verification
if (isset($_SESSION['reg_pending'])) {
    $step = "verify_otp";
}

// ----------------------------------------------------
// STEP 1: Process Initial Registration Form
// ----------------------------------------------------
if (isset($_POST['register'])) {
    $name = trim($_POST['name'] ?? '');
    $email = strtolower(trim($_POST['email'] ?? ''));
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';

    if (strlen($name) < 3) {
        $message = "Name must contain at least 3 characters";
    } elseif (!preg_match("/^[a-zA-Z ]+$/", $name)) {
        $message = "Name can contain only letters";
    } elseif (!preg_match("/^[a-z0-9._%+-]+@ssn\.edu\.in$/i", $email)) {
        $message = "Enter a valid SSN email (e.g. name231074@ssn.edu.in)";
    } elseif (strlen($password) < 8) {
        $message = "Password must be at least 8 characters";
    } elseif (!preg_match("/[A-Z]/", $password)) {
        $message = "Password must contain an uppercase letter";
    } elseif (!preg_match("/[0-9]/", $password)) {
        $message = "Password must contain a number";
    } elseif (!preg_match("/[^a-zA-Z0-9]/", $password)) {
        $message = "Password must contain a special character";
    } elseif ($password !== $confirmPassword) {
        $message = "Passwords do not match";
    } else {
        $user = new User();

        if ($user->emailExists($email)) {
            $message = "Email is already registered. Please login.";
        } else {
            $authorizedStaff = $user->getAuthorizedStaff($email);
            $authorizedWarden = $user->getAuthorizedWarden($email);

            if ($authorizedStaff) {
                $role = "staff";
                $department = $authorizedStaff['department'];
            } elseif ($authorizedWarden) {
                $role = "warden";
                $department = null;
            } else {
                $role = "student";
                $department = null;
            }

            // Generate 6-digit registration OTP
            $otp = random_int(100000, 999999);

            if (sendOtpEmail($email, $otp, "SSN Hostel Portal - Account Verification OTP", "Verify Your SSN Account")) {
                $_SESSION['reg_pending'] = [
                    'name' => $name,
                    'email' => $email,
                    'password' => $password,
                    'role' => $role,
                    'department' => $department,
                    'otp' => $otp,
                    'otp_time' => time(),
                    'attempts' => 3
                ];
                $step = "verify_otp";
                $message = "Verification OTP sent to " . htmlspecialchars($email) . ". Please check your inbox.";
                $messageType = "success";
            } else {
                $message = "Failed to send verification email. Please verify your email address and try again.";
            }
        }
    }
}

// ----------------------------------------------------
// STEP 2: Verify Registration OTP & Finalize Account
// ----------------------------------------------------
if (isset($_POST['verify_reg'])) {
    if (!isset($_SESSION['reg_pending'])) {
        $step = "register";
        $message = "Session expired. Please register again.";
    } else {
        $enteredOtp = trim($_POST['otp'] ?? '');
        $pending = &$_SESSION['reg_pending'];

        // Check 10-minute expiry (600 seconds)
        if (time() - $pending['otp_time'] > 600) {
            unset($_SESSION['reg_pending']);
            $step = "register";
            $message = "OTP has expired. Please fill out the form again.";
        } elseif ($pending['attempts'] <= 0) {
            unset($_SESSION['reg_pending']);
            $step = "register";
            $message = "Too many failed attempts. Registration cancelled for security. Please try again.";
        } elseif ($enteredOtp == $pending['otp']) {
            // OTP is correct! Create user account in DB
            $userObj = new User();
            $registered = $userObj->register(
                $pending['name'],
                $pending['email'],
                $pending['password'],
                $pending['role'],
                $pending['department']
            );

            if ($registered) {
                unset($_SESSION['reg_pending']);
                $_SESSION['reg_success'] = "Account verified & registered successfully! You can now log in.";
                header("Location: login.php");
                exit();
            } else {
                $message = "Registration failed in database. Please contact admin.";
            }
        } else {
            $pending['attempts'] -= 1;
            if ($pending['attempts'] <= 0) {
                unset($_SESSION['reg_pending']);
                $step = "register";
                $message = "Incorrect OTP. Maximum attempts reached. Registration cancelled.";
            } else {
                $message = "Invalid OTP. You have " . $pending['attempts'] . " attempt(s) remaining.";
            }
        }
    }
}

// Cancel registration / start over
if (isset($_POST['cancel_reg'])) {
    unset($_SESSION['reg_pending']);
    $step = "register";
}

// Resend OTP
if (isset($_POST['resend_reg_otp']) && isset($_SESSION['reg_pending'])) {
    $pending = &$_SESSION['reg_pending'];
    $otp = random_int(100000, 999999);
    $pending['otp'] = $otp;
    $pending['otp_time'] = time();
    $pending['attempts'] = 3;

    if (sendOtpEmail($pending['email'], $otp, "SSN Hostel Portal - Account Verification OTP", "Verify Your SSN Account")) {
        $message = "A new OTP has been sent to " . htmlspecialchars($pending['email']);
        $messageType = "success";
    } else {
        $message = "Failed to resend OTP. Please try again later.";
    }
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Student Registration | SSN HCMS</title>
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

            <img src="../images/logo.png" class="login-logo" alt="SSN Logo">

            <h1>Hostel Complaint Management System</h1>
            <p class="subtitle">SSN College of Engineering</p>

            <div class="login-title">
                <h3><?php echo ($step === 'verify_otp') ? 'Verify Your SSN Email' : 'Create Account'; ?></h3>
                <p><?php echo ($step === 'verify_otp') ? 'Enter the 6-digit code sent to your official inbox' : 'Join the Hostel Complaint Portal'; ?></p>
            </div>

            <?php if (!empty($message)): ?>
                <div class="<?php echo $messageType === 'success' ? 'success' : 'error'; ?>">
                    <?php echo htmlspecialchars($message); ?>
                </div>
            <?php endif; ?>

            <?php if ($step === 'register'): ?>
                <!-- REGISTRATION FORM -->
                <form method="post">
                    <label>Full Name</label>
                    <input
                        type="text"
                        name="name"
                        placeholder="Enter Full Name"
                        value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>"
                        required>

                    <label>College Email</label>
                    <input
                        type="email"
                        name="email"
                        placeholder="e.g. yourname231074@ssn.edu.in"
                        value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>"
                        required>

                    <label>Password</label>
                    <input
                        type="password"
                        name="password"
                        placeholder="Min 8 chars, 1 uppercase, 1 number, 1 special"
                        required>

                    <label>Confirm Password</label>
                    <input
                        type="password"
                        name="confirm_password"
                        placeholder="Confirm Password"
                        required>

                    <button type="submit" name="register">
                        Continue & Send Verification Code
                    </button>
                </form>

                <p class="auth-link">
                    Already registered?
                    <a href="login.php">Login Here</a>
                </p>

            <?php else: ?>
                <!-- OTP VERIFICATION STEP -->
                <form method="post">
                    <p style="font-size: 14px; color: #475569; margin-bottom: 12px;">
                        Registered Email: <strong><?php echo htmlspecialchars($_SESSION['reg_pending']['email'] ?? ''); ?></strong>
                    </p>

                    <label>6-Digit Verification Code</label>
                    <input
                        type="text"
                        name="otp"
                        placeholder="Enter 6-digit OTP"
                        maxlength="6"
                        pattern="\d{6}"
                        autofocus
                        required>

                    <button type="submit" name="verify_reg" class="primary-btn">
                        Verify & Complete Registration
                    </button>
                </form>

                <div style="display: flex; justify-content: space-between; margin-top: 15px;">
                    <form method="post" style="display:inline;">
                        <button type="submit" name="resend_reg_otp" style="background: none; border: none; color: #0284c7; cursor: pointer; text-decoration: underline; padding: 0;">
                            Resend OTP
                        </button>
                    </form>

                    <form method="post" style="display:inline;">
                        <button type="submit" name="cancel_reg" style="background: none; border: none; color: #ef4444; cursor: pointer; text-decoration: underline; padding: 0;">
                            Change Details
                        </button>
                    </form>
                </div>
            <?php endif; ?>

        </div>
    </div>

</body>
</html>
