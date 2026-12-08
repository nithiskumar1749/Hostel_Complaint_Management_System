<?php

session_start();

require "../classes/User.php";
require "../config/mailer.php";

$message = "";
$otpSent = false;

// Check if currently under 10-minute cooldown lockout
if (isset($_SESSION['otp_locked_until']) && time() < $_SESSION['otp_locked_until']) {
    $remainingMinutes = ceil(($_SESSION['otp_locked_until'] - time()) / 60);
    $message = "Account locked due to multiple failed OTP attempts. Please wait {$remainingMinutes} minute(s) before trying again.";
}

if (isset($_POST['send'])) {
    // If under lockout, block new requests
    if (isset($_SESSION['otp_locked_until']) && time() < $_SESSION['otp_locked_until']) {
        $remainingMinutes = ceil(($_SESSION['otp_locked_until'] - time()) / 60);
        $message = "Account locked due to multiple failed OTP attempts. Please wait {$remainingMinutes} minute(s).";
    } else {
        // Clear lockout if time has passed
        if (isset($_SESSION['otp_locked_until']) && time() >= $_SESSION['otp_locked_until']) {
            unset($_SESSION['otp_locked_until']);
        }

        $email = trim($_POST['email']);
        $userObj = new User();
        $user = $userObj->getUserByEmail($email);

        if ($user) {
            $otp = random_int(100000, 999999);

            $_SESSION['otp'] = $otp;
            $_SESSION['email'] = $email;
            $_SESSION['otp_time'] = time();
            $_SESSION['otp_attempts'] = 3; // Max 3 verification attempts

            if (sendOtpEmail($email, $otp, "SSN Hostel Portal - Password Reset OTP", "Password Reset Request")) {
                $message = "OTP sent successfully. Please check your registered email.";
                $otpSent = true;
            } else {
                $message = "Failed to send OTP. Please try again later.";
                unset($_SESSION['otp']);
                unset($_SESSION['email']);
                unset($_SESSION['otp_time']);
                unset($_SESSION['otp_attempts']);
            }
        } else {
            $message = "Email not found in student/staff records.";
        }
    }
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Forgot Password | SSN HCMS</title>
    <link rel="stylesheet" href="../css/base.css">
    <link rel="stylesheet" href="../css/cards.css">
    <link rel="stylesheet" href="../css/dashboard.css">
    <link rel="stylesheet" href="../css/forms.css">
    <link rel="stylesheet" href="../css/tables.css">
    <link rel="stylesheet" href="../css/auth.css">
    <link rel="stylesheet" href="../css/responsive.css">
</head>

<body>

    <div class="container">
        <div class="card">

            <div class="page-header">
                <h1>🔑 Forgot Password</h1>
                <p>Enter your registered official email</p>
            </div>

            <?php if (!empty($message)): ?>
                <div class="<?php echo $otpSent ? 'success' : 'error'; ?>">
                    <?php echo htmlspecialchars($message); ?>
                </div>
            <?php endif; ?>

            <form method="POST">
                <label>Registered Email</label>
                <input
                    type="email"
                    name="email"
                    placeholder="e.g. name231074@ssn.edu.in"
                    value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>"
                    <?php if ($otpSent) echo "readonly"; ?>
                    required>

                <?php if (!$otpSent && (!isset($_SESSION['otp_locked_until']) || time() >= $_SESSION['otp_locked_until'])): ?>
                    <button name="send" class="primary-btn">
                        Generate OTP
                    </button>
                <?php endif; ?>
            </form>

            <div class="button-group">
                <?php if ($otpSent): ?>
                    <a href="verify_otp.php" class="verify-btn">
                        Proceed to Verify OTP
                    </a>
                <?php endif; ?>

                <a href="login.php" class="secondary-btn">
                    Back to Login
                </a>
            </div>

        </div>
    </div>

</body>
</html>
