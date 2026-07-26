<?php

session_start();

if (
    !isset($_SESSION['verified']) ||
    $_SESSION['verified'] != true
) {
    header(
        "Location: forgot_password.php"
    );

    exit();
}


require "../classes/User.php";


$message = "";
$isSuccess = false;


if (isset($_POST['reset'])) {

    $password = $_POST['password'];

    $confirm = $_POST['confirm_password'];

    if (strlen($password) < 8) {
        $message = "Password must be at least 8 characters";
    } elseif (!preg_match("/[A-Z]/", $password)) {
        $message = "Password must contain an uppercase letter";
    } elseif (!preg_match("/[0-9]/", $password)) {
        $message = "Password must contain a number";
    } elseif (!preg_match("/[^a-zA-Z0-9]/", $password)) {
        $message = "Password must contain a special character";
    } elseif ($password != $confirm) {
        $message = "Passwords do not match";
    } else {

        $userObj = new User();


        if (

            $userObj->updatePassword(

                $_SESSION['email'],

                $password

            )

        ) {

            unset($_SESSION['otp']);

            unset($_SESSION['email']);

            unset($_SESSION['verified']);

            unset($_SESSION['otp_time']);


            $message = "Password Updated Successfully";
            $isSuccess = true;

            header(
                "refresh:2;url=login.php"
            );
        } else {

            $message =
                "Password Update Failed";
        }
    }
}

?>


<!DOCTYPE html>

<html>

<head>

    <title>

        Reset Password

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

                    🔑 Reset Password

                </h1>


                <p>

                    Create a new password

                </p>


            </div>



            <?php

            if (!empty($message)) {

                $class = $isSuccess ? "success" : "error";

            ?>


                <div class="<?php echo $class; ?>">

                    <?php echo htmlspecialchars($message); ?>

                </div>


            <?php

            }

            ?>




            <form method="POST">



                <label>

                    New Password

                </label>


                <input

                    type="password"

                    name="password"

                    required>




                <label>

                    Confirm Password

                </label>


                <input

                    type="password"

                    name="confirm_password"

                    required>




                <button

                    class="primary-btn"

                    name="reset">

                    Reset Password

                </button>



            </form>



            <br>



            <a

                href="login.php"

                class="secondary-btn">

                Back to Login

            </a>



        </div>


    </div>



</body>

</html>