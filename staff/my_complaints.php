<?php

session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'staff') {
    header("Location: ../auth/login.php");
    exit();
}

require "../classes/Complaint.php";

$complaintObj = new Complaint();

$result = $complaintObj->getComplaintsByAssignedStaff(

    $_SESSION['user_id']

);
?>

<!DOCTYPE html>

<html>

<head>
    <title>My Assigned Complaints</title>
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
                    📋 My Assigned Complaints
                </h1>

                <p>
                    Manage complaints assigned to your department.
                </p>

            </div>


            <a
                href="../dashboard/staff_dashboard.php"
                class="btn">
                ← Dashboard
            </a>

        </div>




        <div class="card">


            <div class="table-wrapper">

                <table>

                    <tr>

                        <th>Complaint ID</th>
                        <th>Title</th>
                        <th>Category</th>
                        <th>Status</th>
                        <th>Hostel</th>
                        <th>Room</th>
                        <th>Contact</th>
                        <th>Preferred Visit</th>
                        <th>Action</th>

                    </tr>


                    <?php
                    while ($row = $result->fetch_assoc()) {
                    ?>

                        <tr>

                            <td>

                                <?php echo htmlspecialchars($row['complaint_id']); ?>

                            </td>



                            <td>

                                <?php echo htmlspecialchars($row['title']); ?>

                            </td>



                            <td>

                                <?php echo htmlspecialchars($row['category']); ?>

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

                                <?php echo htmlspecialchars($row['hostel_block'] ?: '-'); ?>

                            </td>




                            <td>

                                <?php echo htmlspecialchars($row['room_no'] ?: '-'); ?>

                            </td>




                            <td>

                                <?php echo htmlspecialchars($row['contact_no'] ?: '-'); ?>

                            </td>




                            <td>

                                <?php

                                if ($row['preferred_time']) {

                                    echo date(

                                        "d M Y h:i A",

                                        strtotime($row['preferred_time'])

                                    );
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

                                        href="update_status.php?id=<?php echo (int)$row['id']; ?>&status=In%20Progress"
                                        class="btn">

                                        🚀 Start Work

                                    </a>


                                <?php

                                } elseif ($row['status'] == 'In Progress') {

                                ?>

                                    <a

                                        href="update_status.php?id=<?php echo (int)$row['id']; ?>&status=Resolved"

                                        class="btn">

                                        ✅ Resolve

                                    </a>


                                <?php

                                } else {

                                    echo "✔ Completed";
                                }

                                ?>


                            </td>


                        </tr>


                    <?php
                    }
                    ?>


                </table>

            </div>


        </div>


    </div>

</body>

</html>