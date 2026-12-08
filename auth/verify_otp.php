<?php

session_start();

$message = "";

// Check if locked out
if (isset($_SESSION['otp_locked_until']) && time() < $_SESSION['otp_locked_until']) {
    $remainingMinutes = ceil(($_SESSION['otp_locked_until'] - time()) / 60);
    $message = "Account locked due to multiple failed OTP attempts. Please wait {$remainingMinutes} minute(s).";
} elseif (!isset($_SESSION['otp'])) {
    header("Location: forgot_password.php");
    exit();
}

if (isset($_POST['verify'])) {
    if (isset($_SESSION['otp_locked_until']) && time() < $_SESSION['otp_locked_until']) {
        $remainingMinutes = ceil(($_SESSION['otp_locked_until'] - time()) / 60);
        $message = "Account locked. Please wait {$remainingMinutes} minute(s).";
    } else {
        $enteredOtp = trim($_POST['otp'] ?? '');

        // Expire after 10 minutes (600 seconds)
        if (time() - $_SESSION['otp_time'] > 600) {
            $message = "OTP has expired. Please generate a new OTP.";
            unset($_SESSION['otp']);
            unset($_SESSION['otp_time']);
            unset($_SESSION['email']);
            unset($_SESSION['otp_attempts']);
        } elseif ($enteredOtp == $_SESSION['otp']) {
            $_SESSION['verified'] = true;
            unset($_SESSION['otp']);
            unset($_SESSION['otp_attempts']);
            header("Location: reset_password.php");
            exit();
        } else {
            $_SESSION['otp_attempts'] = ($_SESSION['otp_attempts'] ?? 3) - 1;

            if ($_SESSION['otp_attempts'] <= 0) {
                // Trigger 10-minute cooldown lockout
                $_SESSION['otp_locked_until'] = time() + 600;
                unset($_SESSION['otp']);
                unset($_SESSION['otp_time']);
                unset($_SESSION['otp_attempts']);
                $message = "Too many failed attempts. You are locked out for 10 minutes for security.";
            } else {
                $message = "Invalid OTP. You have " . $_SESSION['otp_attempts'] . " attempt(s) remaining.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Verify OTP | SSN HCMS</title>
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
                <h1>🔐 Verify OTP</h1>
                <p>Enter the 6-digit code sent to your email</p>
            </div>

            <?php if (!empty($message)): ?>
                <div class="error">
                    <?php echo htmlspecialchars($message); ?>
                </div>
            <?php endif; ?>

            <?php if (!isset($_SESSION['otp_locked_until']) || time() >= $_SESSION['otp_locked_until']): ?>
                <form method="POST">
                    <label>6-Digit OTP</label>
                    <input
                        type="text"
                        name="otp"
                        placeholder="Enter 6-digit OTP"
                        maxlength="6"
                        pattern="\d{6}"
                        autofocus
                        required>

                    <button class="primary-btn" name="verify">
                        Verify OTP
                    </button>
                </form>
            <?php endif; ?>

            <br>
            <div class="button-group">
                <a href="forgot_password.php" class="secondary-btn">
                    Back to Request
                </a>
                <a href="login.php" class="secondary-btn">
                    Back to Login
                </a>
            </div>

        </div>
    </div>

</body>
</html>
