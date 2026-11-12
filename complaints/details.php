<?php

session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

require "../classes/Complaint.php";

$complaintObj = new Complaint();

if (!isset($_GET['id'])) {
    header("Location:view.php");
    exit();
}

$id = (int)$_GET['id'];

if ($_SESSION['role'] == 'student') {
    $complaint = $complaintObj
        ->getComplaintByIdAndStudent(

            $id,

            $_SESSION['user_id']

        );
} else {
    $complaint =
        $complaintObj->getComplaintById(
            $id
        );
}
$back = ($_SESSION['role'] === 'staff') ? '../staff/my_complaints.php' : (($_SESSION['role'] === 'student') ? 'view.php' : 'all_complaints.php');
if (!$complaint) {
    header("Location: " . $back);
    exit();
}
// $back already set

if ($_SESSION['role'] != 'student') {
    // $back handled above
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Complaint Details</title>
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

                📋 Complaint Details

            </h1>

            <p>

                Complaint ID :
                <strong>

                    <?php echo htmlspecialchars($complaint['complaint_id']); ?>

                </strong>

            </p>

        </div>




        <div class="details-wrapper">



            <div class="details-card card">


                <h2>

                    Complaint Information

                </h2>



                <div class="details-grid">



                    <div class="detail-item">

                        <label>Title</label>

                        <span>

                            <?php echo htmlspecialchars($complaint['title']); ?>

                        </span>

                    </div>



                    <div class="detail-item">

                        <label>Category</label>

                        <span>

                            <?php echo htmlspecialchars($complaint['category']); ?>

                        </span>

                    </div>




                    <div class="detail-item">

                        <label>Hostel Block</label>

                        <span>

                            <?php echo htmlspecialchars($complaint['hostel_block']); ?>

                        </span>

                    </div>




                    <div class="detail-item">

                        <label>Room Number</label>

                        <span>

                            <?php echo htmlspecialchars($complaint['room_no']); ?>

                        </span>

                    </div>




                    <div class="detail-item">

                        <label>Contact Number</label>

                        <span>

                            <?php echo htmlspecialchars($complaint['contact_no']); ?>

                        </span>

                    </div>




                    <div class="detail-item">

                        <label>Preferred Visit</label>

                        <span>

                            <?php
                            echo date(
                                "d M Y, h:i A",
                                strtotime($complaint['preferred_time'])
                            );
                            ?>

                        </span>

                    </div>




                    <div class="detail-item">

                        <label>Priority</label>

                        <span class="priority-badge <?php echo strtolower($complaint['priority']); ?>">

                            <?php echo htmlspecialchars($complaint['priority']); ?>

                        </span>

                    </div>




                    <div class="detail-item">

                        <label>Status</label>


                        <?php

                        if ($complaint['status'] == "Submitted") {

                            echo '<span class="status-submitted">

Submitted

</span>';
                        } elseif ($complaint['status'] == "In Progress") {

                            echo '<span class="status-progress">

In Progress

</span>';
                        } else {

                            echo '<span class="status-resolved">

Resolved

</span>';
                        }

                        ?>


                    </div>



                </div>



                <div class="description-box">


                    <label>

                        Description

                    </label>


                    <p>

                        <?php echo htmlspecialchars($complaint['description']); ?>

                    </p>


                </div>



            </div>




            <?php

            if (!empty($complaint['image'])) {

            ?>


                <div class="image-card card">


                    <h2>

                        Complaint Evidence

                    </h2>



                    <img src="../uploads/<?php echo htmlspecialchars($complaint['image']); ?>"
                        class="complaint-image">

                </div>


            <?php

            }

            ?>





            <div style="margin-top:30px;">


                <a

                    href="<?php echo $back; ?>"

                    class="btn">

                    ← Back to Complaints

                </a>


            </div>



        </div>


    </div>

</body>

</html>