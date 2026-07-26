<?php

session_start();

if (!isset($_SESSION['user_id']) || ($_SESSION['role'] != 'warden' && $_SESSION['role'] != 'admin')) {
    header("Location: ../auth/login.php");
    exit();
}
require "../classes/Feedback.php";

$feedbackObj = new Feedback();

$result = $feedbackObj->getAllFeedback();
$average = $feedbackObj->getAverageRating();
?>

<!DOCTYPE html>
<html>

<head>
    <title>View Feedback</title>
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


        <div class="page-header">

            <h1>
                ⭐ Student Feedback
            </h1>

            <p>
                View ratings and comments submitted by students.
            </p>

        </div>




        <div class="stats">

            <div class="stat-card resolved">

                <h4>

                    ⭐ Average Rating

                </h4>


                <h2>

                    <?php

                    echo htmlspecialchars($average['avg_rating'])

                        ?

                        round($average['avg_rating'], 1)

                        : "0";

                    ?>

                </h2>

            </div>

        </div>



        <div class="card">


            <?php

            if ($result->num_rows > 0) {

            ?>


                <div class="table-wrapper">


                    <table>


                        <tr>

                            <th>Complaint</th>

                            <th>Rating</th>

                            <th>Comment</th>

                        </tr>



                        <?php

                        while ($row = $result->fetch_assoc()) {

                        ?>


                            <tr>


                                <td>

                                    <?php echo htmlspecialchars($row['title']); ?>

                                </td>



                                <td>


                                    <?php


                                    for ($i = 1; $i <= 5; $i++) {

                                        if ($i <= $row['rating']) {

                                            echo "⭐";
                                        } else {

                                            echo "☆";
                                        }
                                    }


                                    ?>


                                </td>



                                <td>

                                    <?php echo htmlspecialchars($row['comment']); ?>

                                </td>



                            </tr>



                        <?php

                        }

                        ?>


                    </table>

                </div>



            <?php

            } else {

            ?>


                <div class="card">

                    <h3>

                        No Feedback Available

                    </h3>


                    <p>

                        Students haven't submitted feedback yet.

                    </p>

                </div>



            <?php

            }

            ?>


        </div>



        <br>



        <?php

        $dashboard = "../dashboard/warden_dashboard.php";

        if ($_SESSION['role'] == 'admin') {

            $dashboard = "../dashboard/admin_dashboard.php";
        }

        ?>


        <a

            class="btn"

            href="<?php echo htmlspecialchars($dashboard); ?>">

            🏠 Dashboard

        </a>



    </div>

</body>

</html>