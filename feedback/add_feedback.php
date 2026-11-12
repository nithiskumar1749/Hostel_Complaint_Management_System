<?php

session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'student') {
    header("Location: ../auth/login.php");
    exit();
}

require "../classes/Feedback.php";
require "../classes/Complaint.php";

$message = "";

if (isset($_POST['submit'])) {
    $feedbackObj = new Feedback();
    $rating = (int)$_POST['rating'];
    $comment = trim($_POST['comment']);
    $complaintId = (int)$_POST['complaint_id'];

    $complaintObj = new Complaint();

    $complaint = $complaintObj->getResolvedComplaintByIdAndStudent(
        $complaintId,
        $_SESSION['user_id']
    );

    if (!$complaint) {
        $message = "Invalid Complaint";
    } elseif ($feedbackObj->feedbackExists($complaintId)) {
        $message =
            "Feedback already submitted";
    } elseif ($rating < 1 || $rating > 5) {
        $message =
            "Invalid rating";
    } elseif (strlen($comment) < 10) {
        $message =
            "Comment must contain at least 10 characters";
    } else {

        if (

            $feedbackObj->addFeedback(

                $complaintId,

                $rating,

                $comment

            )

        ) {

            $message =
                "Feedback Submitted Successfully";
        } else {

            $message =
                "Feedback Submission Failed";
        }
    }
}

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: ../complaints/view.php");
    exit();
}

$complaintId = (int)$_GET['id'];

$complaintObj = new Complaint();

$complaint = $complaintObj->getResolvedComplaintByIdAndStudent(
    $complaintId,
    $_SESSION['user_id']
);

if (!$complaint) {
    header("Location: ../complaints/view.php");
    exit();
}

?>

<!DOCTYPE html>
<html>

<head>
    <title>Feedback</title>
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

            <h2>Rate Service</h2>

            <?php
            if (!empty($message)) {
            ?>
                <div class="message">
                    <?php echo htmlspecialchars($message); ?>
                </div>
            <?php
            }
            ?>

            <form method="post">

                <input
                    type="hidden"
                    name="complaint_id"
                    value="<?php echo htmlspecialchars($complaintId); ?>">

                <label>Rating</label>

                <select name="rating" required>
                    <option value="">Select Rating</option>
                    <option value="1">⭐ 1 - Poor</option>
                    <option value="2">⭐⭐ 2 - Fair</option>
                    <option value="3">⭐⭐⭐ 3 - Good</option>
                    <option value="4">⭐⭐⭐⭐ 4 - Very Good</option>
                    <option value="5">⭐⭐⭐⭐⭐ 5 - Excellent</option>
                </select>

                <label>Comments</label>

                <textarea
                    name="comment"
                    placeholder="Share your experience..."
                    required></textarea>

                <button
                    type="submit"
                    name="submit">
                    Submit Feedback
                </button>

            </form>

            <br>

            <a
                class="btn"
                href="../complaints/view.php">
                Back
            </a>

        </div>

    </div>

</body>

</html>