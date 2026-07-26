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
require "../classes/Feedback.php";

$complaintObj = new Complaint();
$feedbackObj = new Feedback();

$result = $complaintObj->getComplaintsByStudent(
    $_SESSION['user_id']
);
$count = $result->num_rows;

?>

<!DOCTYPE html>
<html>

<head>
    <title>My Complaints</title>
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
        if (isset($_GET['success'])) {
        ?>
            <div class="success">
                Complaint Submitted Successfully.
            </div>
        <?php
        }
        ?>

        <div class="page-header">

            <h1>📋 My Complaints</h1>

            <p>
                Track complaint progress and provide feedback.
            </p>

        </div>

        <?php

        if ($count > 0) {

        ?>

            <table>

                <tr>
                    <th>Complaint ID</th>
                    <th>Title</th>
                    <th>Category</th>
                    <th>Created Date</th>
                    <th>Priority</th>
                    <th>Status</th>
                    <th>Feedback</th>
                </tr>

                <?php
                while ($row = $result->fetch_assoc()) {
                ?>

                    <tr>

                        <td>
                            <?php echo htmlspecialchars($row['complaint_id']); ?>
                        </td>

                        <td>
                            <a href="details.php?id=<?php echo (int)$row['id']; ?>">
                                <?php echo htmlspecialchars($row['title']); ?>
                            </a>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($row['category']); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($row['created_at']); ?>
                        </td>

                        <td>

                            <span class="priority-badge
                class= " priority-badge<?php echo strtolower($row['priority']); ?>">

                                <?php echo htmlspecialchars($row['priority']); ?>

                            </span>

                        </td>

                        <td>

                            <?php

                            if ($row['status'] == "Submitted") {
                                echo "<span class='status-submitted'>Submitted</span>";
                            } elseif ($row['status'] == "In Progress") {
                                echo "<span class='status-progress'>In Progress</span>";
                            } else {
                                echo "<span class='status-resolved'>Resolved</span>";
                            }

                            ?>

                        </td>

                        <td>

                            <?php

                            if ($row['status'] == 'Resolved') {
                                if (
                                    $feedbackObj->feedbackExists(
                                        $row['id']
                                    )
                                ) {
                                    echo "✅ Feedback Submitted";
                                } else {
                            ?>

                                    <a
                                        class="feedback-btn"
                                        href="../feedback/add_feedback.php?id=<?php echo (int)$row['id']; ?>">
                                        Give Feedback
                                    </a>

                            <?php
                                }
                            } else {
                                echo "-";
                            }

                            ?>

                        </td>

                    </tr>

                <?php
                }
                ?>

            </table>

            <br>
        <?php

        } else {

        ?>

            <div class="card">

                <h2>

                    📭 No Complaints Yet

                </h2>

                <p>

                    You haven't submitted any complaints.

                </p>

                <br>

                <a

                    href="create.php"

                    class="btn">

                    Raise Complaint

                </a>

            </div>

        <?php

        }
        ?>
        <br>
        <a
            class="btn"
            href="../dashboard/student_dashboard.php">
            Back to Dashboard
        </a>
    </div>

</body>

</html>