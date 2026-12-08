<?php

session_start();

if (
    !isset($_SESSION['user_id']) ||
    $_SESSION['role'] != 'staff'
) {
    header("Location: ../auth/login.php");
    exit();
}

require "../classes/Complaint.php";

$complaintObj = new Complaint();

if (
    !isset($_GET['id']) ||
    !isset($_GET['status'])
) {
    header("Location: my_complaints.php");
    exit();
}

$id = (int)$_GET['id'];
$status = $_GET['status'];

$allowedStatus = [
    "Submitted",
    "In Progress",
    "Resolved"
];

if (!in_array($status, $allowedStatus)) {
    header("Location: my_complaints.php");
    exit();
}

$complaint = $complaintObj->getComplaintByIdAndStaff(
    $id,
    $_SESSION['user_id']
);

if (!$complaint) {
    header("Location: my_complaints.php");
    exit();
}

$complaintObj->updateStatus(
    $id,
    $status,
    $_SESSION['user_id']
);


header("Location: my_complaints.php");
exit();
