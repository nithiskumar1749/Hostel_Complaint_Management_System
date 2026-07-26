<?php

session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'warden') {
    header("Location: ../auth/login.php");
    exit();
}
require "../classes/Complaint.php";
require "../classes/Feedback.php";

$complaintObj = new Complaint();
$feedbackObj = new Feedback();

$total = $complaintObj->getComplaintCount();

$submitted = $complaintObj->getComplaintCountByStatus(
    "Submitted"
);

$inProgress = $complaintObj->getComplaintCountByStatus(
    "In Progress"
);

$resolved = $complaintObj->getComplaintCountByStatus(
    "Resolved"
);

$pendingAssignment = $complaintObj->getPendingAssignmentCount();

$rating = $feedbackObj->getAverageRating();
?>

<!DOCTYPE html>
<html>

<head>
    <title>Warden Dashboard</title>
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

                    Manage complaints, monitor progress and review feedback.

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

                <h4>Total</h4>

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




            <div class="stat-card total">

                <h4>⭐ Rating</h4>

                <h2>

                    <?php

                    echo $rating['avg_rating']
                        ?

                        round($rating['avg_rating'], 1)

                        :

                        "0";

                    ?>

                </h2>

            </div>

            <div class="stat-card pending">

                <h3>Pending Assignment</h3>
                
                <h1><?php echo $pendingAssignment['total']; ?></h1>
            </div>


        </div>





        <div class="actions">

            <a
                href="../complaints/all_complaints.php"
                class="action-card">

                <h3>📋</h3>

                <h4>Complaints</h4>

                <p>

                    View all complaints

                </p>

            </a>

            <a href="../staff/view_staff.php"
                class="dashboard-card action-card">

                <h3>👷 Staff Members</h3>

                <p>
                    View available maintenance staff
                </p>

            </a>

            <a
                href="../shared/authorized_staff.php"
                class="action-card">

                <h3>🔧</h3>

                <h4>Authorized Staff</h4>

                <p>Manage authorized staff members</p>

            </a>

            <a
                href="../reports/view_feedback.php"
                class="action-card">

                <h3>⭐</h3>

                <h4>Feedback</h4>

                <p>

                    View student ratings and comments

                </p>

            </a>



        </div>



    </div>

</body>

</html>