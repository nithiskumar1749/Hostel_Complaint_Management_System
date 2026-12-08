<?php

session_start();

if (
    !isset($_SESSION['user_id']) ||
    $_SESSION['role'] != 'warden' &&
    $_SESSION['role'] != 'admin'
) {
    header("Location: ../auth/login.php");
    exit();
}

require "../classes/Complaint.php";
require "../classes/User.php";

$complaintObj = new Complaint();
$userObj = new User();


if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: all_complaints.php");
    exit();
}

$id = (int)$_GET['id'];


$complaint = $complaintObj->getComplaintById(
    $id
);


if (!$complaint) { header("Location: all_complaints.php"); exit(); }
$staffs = $userObj->getStaffByDepartment(
    $complaint['department']
);


if (isset($_POST['assign'])) {
    $staffId = (int)$_POST['staff_id'];
    if ($staffId > 0) {
        $complaintObj->assignStaff($id, $staffId, $_SESSION['user_id']);
    }
    header("Location: all_complaints.php");
    exit();
}

?>


<!DOCTYPE html>

<html>

<head>

    <title>

        Assign Staff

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

        <h2>

            Ã°Å¸â€œâ€¹ Complaint Information

        </h2>


        <div class="staff-stats">



            <div class="stat-card total">

                <h4>

                    Complaint ID

                </h4>

                <h3>

                    <?php echo htmlspecialchars($complaint['complaint_id']); ?>

                </h3>

            </div>




            <div class="stat-card progress">

                <h4>

                    Category

                </h4>

                <h3>

                    <?php echo htmlspecialchars($complaint['category']); ?>

                </h3>

            </div>




            <div class="stat-card resolved">

                <h4>

                    Status

                </h4>

                <h3>

                    <?php echo htmlspecialchars($complaint['status']); ?>

                </h3>

            </div>



        </div>



        <label>

            Complaint Title

        </label>


        <input
            type="text"
            value="<?php echo htmlspecialchars($complaint['title']); ?>"
            readonly>

        <form method="POST">

            <label>Assign Staff</label>

            <select name="staff_id" required>

                <option value="">Choose Staff</option>



                <?php while ($staff = $staffs->fetch_assoc()) { ?>


                    <option value="<?php echo $staff['id']; ?>">


                        <?php echo htmlspecialchars($staff['name']); ?>


                    </option>


                <?php } ?>


            </select>




            <button
                class="primary-btn"
                name="assign">

                Assign Staff


            </button>


        </form>

        <br>

        <a

            href="all_complaints.php"

            class="secondary-btn">

            dashboard

        </a>


        </div>
    </div>
</body>

</html>