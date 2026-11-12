<?php

session_start();

if (
    !isset($_SESSION['user_id']) ||
    !in_array($_SESSION['role'], ['staff', 'warden', 'admin'])
) {
    header("Location: ../auth/login.php");
    exit();
}

require "../classes/Complaint.php";

$complaintObj = new Complaint();
$redirect = ($_SESSION['role'] === 'staff') ? '../staff/my_complaints.php' : 'all_complaints.php';

if (isset($_POST['update'])) {
    $id = (int)$_POST['id'];
    $status = $_POST['status'];

    $allowedStatus = [
        "Submitted",
        "In Progress",
        "Resolved"
    ];

    if (!in_array($status, $allowedStatus)) {
        header("Location: " . $redirect);
        exit();
    }
    if ($_SESSION['role'] == "staff") {
        $complaint = $complaintObj->getComplaintByIdAndStaff(
            $id,
            $_SESSION['user_id']
        );

        if (!$complaint) {
            header("Location: " . $redirect);
            exit();
        }
    }
    if (
        $complaintObj->updateStatus(
            $id,
            $status
        )
    ) {
        header("Location: " . $redirect);
        exit();
    }
}

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: " . $redirect);
    exit();
}

$id = (int)$_GET['id'];
$complaint = ($_SESSION['role'] === 'staff')
    ? $complaintObj->getComplaintByIdAndStaff($id, $_SESSION['user_id'])
    : $complaintObj->getComplaintById($id);

if (!$complaint) {
    header("Location: " . $redirect);
    exit();
}

?>

<!DOCTYPE html>
<html>

<head>
    <title>Update Status</title>
    <link rel="stylesheet" href="../css/base.css">
    <link rel="stylesheet" href="../css/cards.css">
    <link rel="stylesheet" href="../css/dashboard.css">
    <link rel="stylesheet" href="../css/forms.css">
    <link rel="stylesheet" href="../css/tables.css">
    <link rel="stylesheet" href="../css/auth.css">
    <link rel="stylesheet" href="../css/responsive.css">
</head>

<body>

    <h2>Update Complaint Status</h2>

    <form method="post">

        <input
            type="hidden"
            name="id"
            value="<?php echo htmlspecialchars($id); ?>">

        <label>Status</label>

        <br><br>

        <select name="status" required>

            <option
                value="Submitted"
                <?php if ($complaint['status'] == "Submitted") echo "selected"; ?>>
                Submitted
            </option>

            <option
                value="In Progress"
                <?php if ($complaint['status'] == "In Progress") echo "selected"; ?>>
                In Progress
            </option>


            <option
                value="Resolved"
                <?php if ($complaint['status'] == "Resolved") echo "selected"; ?>>
                Resolved
            </option>

        </select>

        <br><br>

        <button
            type="submit"
            name="update">
            Update Status
        </button>

    </form>

</body>

</html>