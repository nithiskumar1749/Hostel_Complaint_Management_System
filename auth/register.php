<?php

require "../classes/User.php";

$message = "";
if (isset($_POST['register'])) {
    $name = trim($_POST['name']);
    $email = strtolower(trim($_POST['email']));
    $password = $_POST['password'];
    $confirmPassword = $_POST['confirm_password'];

    if (strlen($name) < 3) {
        $message = "Name must contain at least 3 characters";
    } elseif (!preg_match("/^[a-zA-Z ]+$/", $name)) {
        $message = "Name can contain only letters";
    } elseif (!preg_match("/^[a-z]+[0-9]{6,7}@ssn\.edu\.in$/", $email)) {
        $message = "Enter a valid SSN student email (e.g. name231074@ssn.edu.in)";
    } elseif (strlen($password) < 8) {
        $message = "Password must be at least 8 characters";
    } elseif (!preg_match("/[A-Z]/", $password)) {
        $message = "Password must contain an uppercase letter";
    } elseif (!preg_match("/[0-9]/", $password)) {
        $message = "Password must contain a number";
    } elseif (!preg_match("/[^a-zA-Z0-9]/", $password)) {
        $message = "Password must contain a special character";
    } elseif ($password != $confirmPassword) {
        $message = "Passwords do not match";
    } else {
        $user = new User();

        if ($user->emailExists($email)) {
            $message = "Email already registered";
        } else {
            $authorizedStaff =
                $user->getAuthorizedStaff(
                    $email
                );

            $authorizedWarden =
                $user->getAuthorizedWarden(
                    $email
                );

            if ($authorizedStaff) {
                $role = "staff";
                $department =
                    $authorizedStaff['department'];
            } elseif ($authorizedWarden) {
                $role = "warden";
                $department = null;
            } else {
                $role = "student";
                $department = null;
            }

            if (
                $user->register(
                    $name,
                    $email,
                    $password,
                    $role,
                    $department
                )
            ) {
                header("Location: login.php");
                exit();
            } else {
                $message = "Registration Failed";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Student Registration</title>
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


            <img
                src="../images/logo.png"
                class="login-logo">


            <h1>

                Hostel Complaint Management System

            </h1>



            <p class="subtitle">

                SSN College of Engineering

            </p>



            <div class="login-title">

                <h3>

                    Create Account

                </h3>

                <p>

                    Join the Hostel Complaint Portal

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




            <form method="post">



                <label>Name</label>

                <input
                    type="text"
                    name="name"
                    placeholder="Enter Full Name"
                    required>




                <label>College Email</label>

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




                <label>Confirm Password</label>

                <input
                    type="password"
                    name="confirm_password"
                    placeholder="Confirm Password"
                    required>




                <button
                    type="submit"
                    name="register">

                    Create Account

                </button>


            </form>



            <p class="auth-link">

                Already registered?

                <a href="login.php">

                    Login Here

                </a>

            </p>



        </div>
    </div>

</body>

</html>