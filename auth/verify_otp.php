<?php

session_start();

$message = "";

if (!isset($_SESSION['otp'])) {
    header("Location: forgot_password.php");
    exit();
}

if (isset($_POST['verify'])) {

    $enteredOtp = trim(
        $_POST['otp']
    );

    if (time() - $_SESSION['otp_time'] > 300) {

        $message = "OTP has expired. Please generate a new OTP.";

        unset($_SESSION['otp']);
        unset($_SESSION['otp_time']);
        unset($_SESSION['email']);
    } elseif ($enteredOtp == $_SESSION['otp']) {

        $_SESSION['verified'] = true;

        header("Location: reset_password.php");
        exit();
    } else {

        $message = "Invalid OTP";
    }
}

?>


<!DOCTYPE html>

<html>

<head>

    <title>

        Verify OTP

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

                    🔐 Verify OTP

                </h1>


                <p>

                    Enter the OTP generated earlier

                </p>


            </div>



            <?php

            if (!empty($message)) {

            ?>

                <div class="error">

                    <?php echo htmlspecialchars($message); ?>
                </div>


            <?php

            }

            ?>




            <form method="POST">



                <label>

                    OTP

                </label>


                <input

                    type="text"

                    name="otp"

                    required>




                <button

                    class="primary-btn"

                    name="verify">

                    Verify OTP

                </button>



            </form>



            <br>


            <a

                href="forgot_password.php"

                class="secondary-btn">

                Back

            </a>



        </div>


    </div>



</body>

</html>