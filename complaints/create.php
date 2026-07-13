    <?php

    session_start();

    if(!isset($_SESSION['user_id'])||$_SESSION['role'] != 'student')
    {
        header("Location: ../auth/login.php");
        exit();
    }

    require "../classes/complaint.php";

    require "../config/constants.php";

    $message = "";

    if(isset($_POST['submit']))
    {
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

        $imageName=NULL;


    if(
        isset($_FILES['image'])
        &&
        $_FILES['image']['error'] == 0
    )
    {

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


        if(
            in_array(
                $extension,
                $allowed
            )
        )
        {

            $imageName =

                time().'_'.

                $_FILES['image']['name'];


            move_uploaded_file(

                $_FILES['image']['tmp_name'],

                "../uploads/".$imageName

            );

        }

        else
        {

            $message =

            "Only JPG JPEG PNG allowed";

        }

    }

        $complaint = new Complaint();


    if(strlen($title) < 5)
    {
        $message =
        "Title must contain at least 5 characters";
    }


    elseif(strlen($description) < 15)
    {
        $message =
        "Description must contain at least 15 characters";
    }


    elseif(empty($hostelBlock))
    {
        $message =
        "Hostel Block is required";
    }


    elseif(
    !preg_match(
    "/^[A-Za-z0-9\/-]+$/",
    $roomNo
    )
    )
    {
        $message =
        "Invalid Room Number";
    }


    elseif(
    !preg_match(
    "/^[0-9]{10}$/",
    $contactNo
    )
    )
    {
        $message =
        "Enter a valid 10-digit number";
    }


    elseif(
    strtotime($preferredTime)
    <
    time()
    )
    {
        $message =
        "Preferred visit time cannot be in the past";
    }

    else
    {

        if(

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

        )
        {

            $message =
            "Complaint Submitted Successfully";

        }

        else
        {

            $message =
            "Complaint Submission Failed";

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
📝 Raise Complaint
</h2>

<p>
Submit hostel maintenance issues and track their progress.
</p>

</div>
    <br>

    <?php
        if(!empty($message))
        {
        ?>
       <?php

if(!empty($message))
{

$class="success";

if(
strpos($message,"Failed")!==false ||
strpos($message,"valid")!==false ||
strpos($message,"required")!==false
)
{
$class="error";
}

?>


<div class="<?php echo $class;?>">

<?php echo $message;?>

</div>


<?php

}

?>
        <?php
        }
?>

    <form method="post" enctype="multipart/form-data" >

        <label>Title</label>
        <br>
        <input
        type="text"
        name="title"
        value="<?php echo $_POST['title'] ?? ''; ?>"
        required
        >
        <br>

        <label>Description</label>
        <br>
        <textarea
        name="description"
        required
        ><?php echo $_POST['description'] ?? ''; ?></textarea>

        <br>

        <label>Hostel Block</label>
         <br>
    <select
        name="hostel_block"
        required
    >

    <option value="">
    Select Hostel
    </option>

    <?php
    foreach($hostels as $hostel)
    {
    ?>

    <option value="<?php echo $hostel; ?>">

    <?php echo $hostel; ?>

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
            required
        >

        <label>Contact Number</label>
        <input
            type="text"
            name="contact_no"
            required
        >

        <label>Preferred Visit Time</label>
       <br>
        <input
            type="datetime-local"
            name="preferred_time"
            required
        >

        <label>Complaint Image</label>
        <br>
        <input
                type="file"
                name="image"
                accept=".jpg,.jpeg,.png"
        >

    <br>

    <label>Category</label>
    <br>
    <select
        name="category"
        required
    >

    <option value="">
    Select Category
    </option>

    <?php

    foreach($categories as $category)
    {

    ?>

    <option
    value="<?php echo $category; ?>"
    >

    <?php echo $category; ?>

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

class="secondary-btn"

>

Back to Dashboard

</a>


</div>




<div class="image-section card">


<img

src="../images/fountain.jpg"

class="side-image"

>


<h3>

SSN Complaint Portal

</h3>
<p class="tips-title">
    Quick TIps
</p>

<ul>

<li>📷 Upload issue photos</li>

<li>📋 Track complaint status</li>

<li>⚡ Faster issue resolution</li>

<li>⭐ Feedback after completion</li>

<li>🕒 Preferred visit scheduling</li>

</ul>

</div>
</div>
</div>

</body>
</html>