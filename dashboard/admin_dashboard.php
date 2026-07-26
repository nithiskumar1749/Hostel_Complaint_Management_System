<?php

session_start();

if (
    !isset($_SESSION['user_id']) ||
    $_SESSION['role'] != 'admin'
) {
    header("Location: ../auth/login.php");
    exit();
}

?>

<!DOCTYPE html>
<html>

<head>
    <title>Admin Dashboard</title>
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

                    👨🏻‍💼 Admin Dashboard

                </h1>


                <p>

                    Manage complaints, users, staff and system activities.

                </p>

            </div>



            <a

                href="../auth/logout.php"

                class="logout-btn">

                Logout

            </a>


        </div>





        <div class="actions">



            <a

                href="../complaints/all_complaints.php"

                class="action-card">

                <h3>

                    📋 All Complaints

                </h3>


                <p>

                    View every complaint submitted by students.

                </p>


            </a>





            <a

                href="../reports/view_feedback.php"

                class="action-card">

                <h3>

                    ⭐ Feedback

                </h3>


                <p>

                    Review ratings and comments.

                </p>


            </a>





            <a

                href="../admin/manage_users.php"

                class="action-card">

                <h3>

                    👥 Manage Users

                </h3>


                <p>

                    Manage students, wardens and staff.

                </p>


            </a>





            <a

                href="../shared/authorized_staff.php"

                class="action-card">

                <h3>

                    🔧 Authorized Staff

                </h3>


                <p>

                    Create and manage maintenance staff.

                </p>


            </a>






            <a

                href="../admin/authorized_wardens.php"

                class="action-card">

                <h3>

                    🏢 Authorized Wardens

                </h3>


                <p>

                    Create and manage warden accounts.

                </p>


            </a>




            <a

                href="../reports/analytics.php"

                class="action-card">

                <h3>

                    📊 Analytics

                </h3>


                <p>

                    View complaint statistics.

                </p>


            </a>




        </div>




        <div class="tips-card">


            <h3>

                💡 Admin Responsibilities

            </h3>



            <ul>

                <li>Manage authorized staff accounts.</li>

                <li>Manage warden accounts.</li>

                <li>Review complaint feedback.</li>

                <li>Monitor overall hostel operations.</li>

                <li>Track complaint trends.</li>

            </ul>



        </div>



    </div>
</body>

</html>