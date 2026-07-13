<?php

session_start();

if(
    !isset($_SESSION['user_id']) ||
    $_SESSION['role'] != 'staff'
)
{
    header("Location: ../auth/login.php");
    exit();
}

require "../classes/Complaint.php";

$complaintObj = new Complaint();

$id = $_GET['id'];
$status = $_GET['status'];

$complaintObj->updateStatus(
    $id,
    $status
);

header("Location: my_complaints.php");
exit();