<?php

session_start();

if(!isset($_SESSION['user_id']))
{
    header("Location: ../auth/login.php");
    exit();
}

require "../classes/complaint.php";

$complaintObj = new Complaint();

if(isset($_POST['update']))
{
    $id = $_POST['id'];
    $status = $_POST['status'];

    if(
        $complaintObj->updateStatus(
            $id,
            $status
        )
    )
    {
        header("Location: all_complaints.php");
        exit();
    }
}

$id = $_GET['id'];

?>

<!DOCTYPE html>
<html>
<head>
    <title>Update Status</title>
    <link rel="stylesheet" type="text/css" href="../style.css">
</head>
<body>

<h2>Update Complaint Status</h2>

<form method="post">

    <input
        type="hidden"
        name="id"
        value="<?php echo $id; ?>"
    >

    <label>Status</label>

    <br><br>

    <select name="status">

        <option value="Submitted">
            Submitted
        </option>

        <option value="In Progress">
            In Progress
        </option>

        <option value="Resolved">
            Resolved
        </option>

    </select>

    <br><br>

    <button
        type="submit"
        name="update"
    >
        Update Status
    </button>

</form>

</body>
</html>