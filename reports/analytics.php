<?php

session_start();

if (!isset($_SESSION['user_id']) || ($_SESSION['role'] != 'warden' && $_SESSION['role'] != 'admin')) {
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

$rating = $feedbackObj->getAverageRating();


?>

<!DOCTYPE html>
<html>

<head>
    <title>Analytics Dashboard</title>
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

        <?php

        $dashboard = "../dashboard/warden_dashboard.php";

        if ($_SESSION['role'] == 'admin') {
            $dashboard = "../dashboard/admin_dashboard.php";
        }

        ?>


        <div class="hero-dashboard">

            <div>

                <h1>
                    📊 Analytics Dashboard
                </h1>

                <p>
                    Overview of complaint statistics and student satisfaction.
                </p>

            </div>


            <a

                href="<?php echo htmlspecialchars($dashboard); ?>"

                class="logout-btn">

                ← Dashboard

            </a>


        </div>





        <div class="stats">



            <div class="stat-card total">

                <h4>

                    Total Complaints

                </h4>

                <h2>

                    <?php echo $total['total']; ?>

                </h2>

            </div>





            <div class="stat-card submitted">

                <h4>

                    Submitted

                </h4>

                <h2>

                    <?php echo $submitted['total']; ?>

                </h2>

            </div>





            <div class="stat-card progress">

                <h4>

                    In Progress

                </h4>

                <h2>

                    <?php echo $inProgress['total']; ?>

                </h2>

            </div>





            <div class="stat-card resolved">

                <h4>

                    Resolved

                </h4>

                <h2>

                    <?php echo $resolved['total']; ?>

                </h2>

            </div>






            <div class="stat-card total">

                <h4>

                    ⭐ Average Rating

                </h4>

                <h2>

                    <?php

                    echo $rating['avg_rating']

                        ?

                        round($rating['avg_rating'], 1)

                        : "0";

                    ?>

                </h2>

            </div>



        </div>





        <div class="tips-card">

            <h3>

                📌 Quick Insights

            </h3>


            <ul>

                <li>
                    Monitor unresolved complaints regularly.
                </li>


                <li>
                    Aim to improve average student ratings.
                </li>


                <li>
                    Track trends in complaint categories.
                </li>


                <li>
                    Prioritize critical complaints.
                </li>


            </ul>


        </div>
    </div>
</body>

</html>