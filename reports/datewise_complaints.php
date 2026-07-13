<?php

session_start();

if(!isset($_SESSION['user_id'])($_SESSION['role']!='warden' && $_SESSION['role']!='admin'))
{
    header("Location: ../auth/login.php");
    exit();
}

require "../classes/Complaint.php";

$complaintObj = new Complaint();

$date = $_GET['date'];

if(
    !preg_match(
        "/^\d{4}-\d{2}-\d{2}$/",
        $date
    )
)
{
    die(
        "Please enter date in YYYY-MM-DD format"
    );
}

$result =
    $complaintObj->getComplaintsBySelectedDate(
        $date
    );

?>

<!DOCTYPE html>

<html>

<head>

<title>
Date Wise Complaints
</title>

<link
rel="stylesheet"
href="../style.css">

</head>

<body>


<div class="container">


<h2>

Complaints on

<?php echo $date; ?>

</h2>


<div class="card">

<table>


<tr>

<th>Complaint ID</th>

<th>Title</th>

<th>Category</th>

<th>Priority</th>

<th>Status</th>

<th>Student ID</th>

</tr>



<?php

while(
$row = $result->fetch_assoc()
)
{

?>


<tr>


<td>

<?php echo $row['complaint_id']; ?>

</td>



<td>

<?php echo $row['title']; ?>

</td>



<td>

<?php echo $row['category']; ?>

</td>



<td>

<?php echo $row['priority']; ?>

</td>



<td>

<?php echo $row['status']; ?>

</td>



<td>

<?php echo $row['student_id']; ?>

</td>



</tr>



<?php

}

?>


</table>

</div>


<br>


<a

class="btn"

href="analytics.php"

>

Back to Analytics

</a>


</div>


</body>

</html>