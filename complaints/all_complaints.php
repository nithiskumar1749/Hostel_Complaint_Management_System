<?php

session_start();

if (!isset($_SESSION['user_id']) || ($_SESSION['role'] != 'warden' && $_SESSION['role'] != 'admin')) {
    header("Location: ../auth/login.php");
    exit();
}

require "../classes/Complaint.php";
require "../classes/User.php";

$complaintObj = new Complaint();
$userObj = new User();

if (isset($_GET['complaint_id']) && !empty($_GET['complaint_id'])) {

    $result =

        $complaintObj
        ->searchComplaintByComplaintId(

            $_GET['complaint_id']

        );
} elseif (isset($_GET['date']) && !empty($_GET['date'])) {

    $result =

        $complaintObj
        ->getComplaintsBySelectedDate(

            $_GET['date']

        );
} else {

    $result =

        $complaintObj
        ->getAllComplaints();
}

$dashboard = "../dashboard/warden_dashboard.php";

if ($_SESSION['role'] == 'admin') {
    $dashboard = "../dashboard/admin_dashboard.php";
}


?>

<!DOCTYPE html>
<html>

<head>

    <title>All Complaints</title>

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
                📋 All Complaints
            </h1>

            <p>
                Manage and assign hostel complaints.
            </p>

        </div>



        <div class="card">


            <div class="filter-bar">


                <form method="GET">

                    <input
                        type="text"
                        name="complaint_id"
                        placeholder="Search Complaint ID"
                        value="<?php echo htmlspecialchars($_GET['complaint_id'] ?? ''); ?>">

                    <button class="small-btn">
                        🔍
                    </button>

                </form>



                <form method="GET">

                    <input
                        type="date"
                        name="date"
                        value="<?php echo htmlspecialchars($_GET['date'] ?? ''); ?>">

                    <button class="small-btn">
                        📅
                    </button>

                </form>

            </div>




            <div class="table-wrapper">


                <table>


                    <tr>

                        <th>ID</th>
                        <th>Title</th>
                        <th>Category</th>
                        <th>Priority</th>
                        <th>Status</th>
                        <th>Hostel</th>
                        <th>Room</th>
                        <th>Department</th>
                        <th>Date</th>
                        <th>Staff</th>
                        <th>Action</th>

                    </tr>




                    <?php while ($row = $result->fetch_assoc()) { ?>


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


                                <?php


                                if ($row['priority'] == 'Critical') {
                                    echo '<span class="priority-badge critical">Critical</span>';
                                } elseif ($row['priority'] == 'High') {
                                    echo '<span class="priority-badge high">High</span>';
                                } elseif ($row['priority'] == 'Medium') {
                                    echo '<span class="priority-badge medium">Medium</span>';
                                } else {
                                    echo '<span class="priority-badge low">Low</span>';
                                }

                                ?>


                            </td>




                            <td>


                                <?php


                                if ($row['status'] == "Submitted") {

                                    echo '<span class="status-submitted">

Submitted

</span>';
                                } elseif ($row['status'] == "In Progress") {

                                    echo '<span class="status-progress">

In Progress

</span>';
                                } else {

                                    echo '<span class="status-resolved">

Resolved

</span>';
                                }


                                ?>


                            </td>




                            <td>

                                <?php echo htmlspecialchars($row['hostel_block']); ?>

                            </td>



                            <td>

                                <?php echo htmlspecialchars($row['room_no']); ?>

                            </td>



                            <td>

                                <?php echo htmlspecialchars($row['department']); ?>

                            </td>



                            <td>

                                <?php

                                echo date(

                                    "d M Y",

                                    strtotime(

                                        $row['created_at']

                                    )

                                );

                                ?>

                            </td>




                            <td>


                                <?php


                                if ($row['assigned_staff_id']) {

                                    $staff = $userObj->getUserById($row['assigned_staff_id']);
                                    echo htmlspecialchars($staff ? $staff['name'] : '-');
                                } else {

                                    echo "-";
                                }


                                ?>


                            </td>




                            <td>


                                <?php


                                if ($row['status'] == 'Submitted') {

                                ?>


                                    <a

                                        class="btn"

                                        href="assign_staff.php?id=<?php echo $row['id']; ?>">

                                        Assign

                                    </a>


                                <?php

                                } elseif ($row['status'] == 'In Progress') {

                                    echo "🔒";
                                } else {

                                    echo "✔";
                                }

                                ?>


                            </td>



                        </tr>



                    <?php } ?>


                </table>


            </div>


        </div>



        <br>

        <div class="filter-actions">

            <?php
            if (
                (isset($_GET['complaint_id']) && !empty($_GET['complaint_id']))
                ||
                (isset($_GET['date']) && !empty($_GET['date']))
            ) {
            ?>

                <a href="all_complaints.php" class="btn">
                    🧹 Clear Filters
                </a>

            <?php
            }
            ?>

            <a href="<?php echo $dashboard; ?>" class="btn">
                🏠 Dashboard
            </a>

        </div>


    </div>

</body>

</html>