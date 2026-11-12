    <?php

    session_start();

    if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'student') {
        header("Location: ../auth/login.php");
        exit();
    }

    require "../classes/Complaint.php";

    require "../config/constants.php";

    $message = "";
    $isSuccess = false;

    if (isset($_POST['submit'])) {
        $title = trim($_POST['title']);

        $description = trim(
            $_POST['description']
        );

        $category = $_POST['category'];

        $hostelBlock = trim(
            $_POST['hostel_block']
        );

        $roomNo = trim(
            $_POST['room_no']
        );

        $contactNo = trim(
            $_POST['contact_no']
        );

        $preferredTime =
            $_POST['preferred_time'];

        $imageName = NULL;


        if (
            isset($_FILES['image'])
            &&
            $_FILES['image']['error'] == 0
        ) {

            $allowed = [

                'jpg',

                'jpeg',

                'png'

            ];


            $extension = strtolower(

                pathinfo(

                    $_FILES['image']['name'],

                    PATHINFO_EXTENSION

                )

            );



            if (
                in_array($extension, $allowed) &&
                getimagesize($_FILES['image']['tmp_name']) !== false
            ) {
                $imageName = time() . '_' . bin2hex(random_bytes(4)) . '.' . $extension;

                move_uploaded_file(
                    $_FILES['image']['tmp_name'],
                    "../uploads/" . $imageName
                );
            } else {

                $message =

                    "Only JPG JPEG PNG allowed";
            }
        }

        $complaint = new Complaint();

        if (!empty($message)) {
            $isSuccess = false;
        } elseif (strlen($title) < 5) {
            $message =
                "Title must contain at least 5 characters";
            $isSuccess = false;
        } elseif (strlen($description) < 15) {
            $message =
                "Description must contain at least 15 characters";
            $isSuccess = false;
        } elseif (empty($hostelBlock)) {
            $message =
                "Hostel Block is required";
            $isSuccess = false;
        } elseif (
            !preg_match(
                "/^[A-Za-z0-9\/-]+$/",
                $roomNo
            )
        ) {
            $message =
                "Invalid Room Number";
            $isSuccess = false;
        } elseif (
            !preg_match(
                "/^[0-9]{10}$/",
                $contactNo
            )
        ) {
            $message =
                "Enter a valid 10-digit number";
            $isSuccess = false;
        } elseif (
            strtotime($preferredTime)
            <
            time()
        ) {
            $message =
                "Preferred visit time cannot be in the past";
            $isSuccess = false;
        } else {

            if (

                $complaint->createComplaint(

                    $_SESSION['user_id'],

                    $title,

                    $description,

                    $category,

                    $hostelBlock,

                    $roomNo,

                    $contactNo,

                    $preferredTime,

                    $imageName

                )

            ) {

                header("Location: view.php?success=1");
                exit();
            } else {

                $message =
                    "Complaint Submission Failed";
                $isSuccess = false;
            }
        }
    }

    ?>

    <!DOCTYPE html>
    <html>

    <head>
        <title>Create Complaint</title>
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

            <div class="complaint-layout">

                <div class="form-section card">
                    <div class="page-header">

                        <h2>
                            Ã°Å¸â€œÂ Raise Complaint
                        </h2>

                        <p>
                            Submit hostel maintenance issues and track their progress.
                        </p>

                    </div>
                    <br>

                    <?php
                    if (!empty($message)) {
                    ?>

                        <div class="<?php echo $isSuccess ? 'success' : 'error'; ?>">
                            <?php echo htmlspecialchars($message); ?>
                        </div>

                    <?php
                    }
                    ?>

                    <form method="post" enctype="multipart/form-data">

                        <label>Title</label>
                        <br>
                        <input
                            type="text"
                            name="title"
                            value="<?php echo htmlspecialchars($_POST['title'] ?? ''); ?>"
                            required>
                        <br>

                        <label>Description</label>
                        <br>
                        <textarea name="description" required><?php echo htmlspecialchars($_POST['description'] ?? ''); ?></textarea>
                        <br>

                        <label>Hostel Block</label>
                        <br>
                        <select
                            name="hostel_block"
                            required>

                            <option value="">
                                Select Hostel
                            </option>

                            <?php
                            foreach ($hostels as $hostelName) {
                            ?>

                                <option
                                    value="<?php echo $hostelName; ?>"
                                    <?php
                                    if (($_POST['hostel_block'] ?? '') == $hostelName) {
                                        echo "selected";
                                    }
                                    ?>>
                                    <?php echo $hostelName; ?>
                                </option>

                            <?php
                            }
                            ?>

                        </select>

                        <br>

                        <label>Room Number</label>
                        <br>
                        <input
                            type="text"
                            name="room_no"
                            value="<?php echo htmlspecialchars($_POST['room_no'] ?? ''); ?>"
                            required>

                        <label>Contact Number</label>
                        <input
                            type="text"
                            name="contact_no"
                            value="<?php echo htmlspecialchars($_POST['contact_no'] ?? ''); ?>"
                            required>

                        <label>Preferred Visit Time</label>
                        <br>
                        <input
                            type="datetime-local"
                            name="preferred_time"
                            value="<?php echo htmlspecialchars($_POST['preferred_time'] ?? ''); ?>"
                            required>

                        <label>Complaint Image</label>
                        <br>
                        <input
                            type="file"
                            name="image"
                            accept=".jpg,.jpeg,.png">

                        <br>

                        <label>Category</label>
                        <br>
                        <select
                            name="category"
                            required>

                            <option value="">
                                Select Category
                            </option>

                            <?php

                            foreach ($categories as $categoryName) {

                            ?>

                                <option
                                    value="<?php echo $categoryName; ?>"
                                    <?php
                                    if (($_POST['category'] ?? '') == $categoryName) {
                                        echo "selected";
                                    }
                                    ?>>
                                    <?php echo $categoryName; ?>
                                </option>

                            <?php

                            }

                            ?>

                        </select>

                        <br>

                        <button type="submit" name="submit" class="primary-btn">
                            Submit Complaint
                        </button>

                    </form>

                    <br><br>

                    <a

                        href="../dashboard/student_dashboard.php"

                        class="secondary-btn">

                        Back to Dashboard

                    </a>


                </div>




                <div class="image-section card">


                    <img

                        src="../images/fountain.jpg"

                        class="side-image">


                    <h3>

                        SSN Complaint Portal

                    </h3>
                    <p class="tips-title">
                        Quick TIps
                    </p>

                    <ul>

                        <li>Ã°Å¸â€œÂ· Upload issue photos</li>

                        <li>Ã°Å¸â€œâ€¹ Track complaint status</li>

                        <li>Ã¢Å¡Â¡ Faster issue resolution</li>

                        <li>Ã¢Â­Â Feedback after completion</li>

                        <li>Ã°Å¸â€¢â€™ Preferred visit scheduling</li>

                    </ul>

                </div>
            </div>
        </div>

    </body>

    </html>