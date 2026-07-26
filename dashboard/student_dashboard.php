<?php
session_start();

if (
    !isset($_SESSION['user_id']) ||
    $_SESSION['role'] != 'student'
) {
    header("Location: ../auth/login.php");
    exit();
}

require "../classes/Complaint.php";

$complaintObj = new Complaint();

$total = $complaintObj->getStudentComplaintCount(
    $_SESSION['user_id']
);

$submitted =
    $complaintObj->getStudentComplaintCountByStatus(

        $_SESSION['user_id'],

        "Submitted"

    );

$inProgress =
    $complaintObj->getStudentComplaintCountByStatus(

        $_SESSION['user_id'],

        "In Progress"

    );

$resolved =
    $complaintObj->getStudentComplaintCountByStatus(

        $_SESSION['user_id'],

        "Resolved"

    );

?>


<!DOCTYPE html>

<html>

<head>

    <title>

        Student Dashboard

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


        <div class="hero-dashboard">

            <div>

                <h1>

                    Welcome Back,

                    <?php echo htmlspecialchars($_SESSION['name']); ?>

                    👋

                </h1>


                <p>

                    Track complaints, raise issues and monitor hostel maintenance.

                </p>

            </div>


            <a
                href="../auth/logout.php"
                class="logout-btn">

                Logout

            </a>


        </div>



        <div class="stats">



            <div class="stat-card total">

                <h4>Total Complaints</h4>

                <h2>

                    <?php echo $total['total']; ?>

                </h2>

            </div>



            <div class="stat-card submitted">

                <h4>Submitted</h4>

                <h2>

                    <?php echo $submitted['total']; ?>

                </h2>

            </div>




            <div class="stat-card progress">

                <h4>In Progress</h4>

                <h2>

                    <?php echo $inProgress['total']; ?>

                </h2>

            </div>




            <div class="stat-card resolved">

                <h4>Resolved</h4>

                <h2>

                    <?php echo $resolved['total']; ?>

                </h2>

            </div>



        </div>




        <div class="actions">


            <a
                href="../complaints/create.php"
                class="action-card">

                <h3>

                    📝

                </h3>

                <h4>

                    Raise Complaint

                </h4>

                <p>

                    Submit hostel maintenance issues

                </p>

            </a>





            <a
                href="../complaints/view.php"
                class="action-card">

                <h3>

                    📋

                </h3>

                <h4>

                    My Complaints

                </h4>

                <p>

                    Track status and updates

                </p>

            </a>



        </div>





        <div class="tips-card">

            <h3>

                Complaint Tips

            </h3>


            <ul>

                <li>Upload clear images.</li>

                <li>Choose the correct category.</li>

                <li>Provide accurate room number.</li>

                <li>Track progress regularly.</li>

            </ul>


        </div>



    </div>

</body>

</html>