<?php

session_start();

require "../classes/User.php";
require "../config/mailer.php";

$message = "";
$otpSent = false;


if (isset($_POST['send'])) {

    $email = trim($_POST['email']);


    $userObj = new User();


    $user = $userObj->getUserByEmail(

        $email

    );



    if ($user) {


        $otp = random_int(

            100000,

            999999

        );


        $_SESSION['otp'] = $otp;

        $_SESSION['email'] = $email;

        $_SESSION['otp_time'] = time();

        if (sendOtpEmail($email, $otp)) {
            $message = "OTP sent successfully. Please check your registered email.";
            $otpSent = true;
        } else {
            $message = "Failed to send OTP. Please try again later.";

            unset($_SESSION['otp']);
            unset($_SESSION['email']);
            unset($_SESSION['otp_time']);
        }
    } else {

        $message =

            "Email not found";
    }
}

?>

<!DOCTYPE html>

<html>

<head>

    <title>

        Forgot Password

    </title>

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


                <h1>

                    🔑 Forgot Password

                </h1>


                <p>

                    Enter your registered email

                </p>


            </div>


            <?php

            if (!empty($message)) {

            ?>

                <div class="<?php echo $otpSent ? 'success' : 'error'; ?>">

                    <?php echo htmlspecialchars($message); ?>

                </div>

            <?php

            }

            ?>
            <form method="POST">



                <label>

                    Email

                </label>



                <input
                    type="email"
                    name="email"
                    value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>"
                    <?php if ($otpSent) echo "readonly"; ?>
                    required>




                <?php if (!$otpSent) { ?>

                    <button
                        name="send"
                        class="primary-btn">

                        Generate OTP

                    </button>

                <?php } ?>




            </form>

            <div class="button-group">

                <?php if ($otpSent) { ?>

                    <a
                        href="verify_otp.php"
                        class="verify-btn">

                        Proceed to Verify OTP

                    </a>

                <?php } ?>

                <a

                    href="login.php"

                    class="secondary-btn">

                    Back to Login

                </a>

            </div>

        </div>



    </div>



</body>

</html>