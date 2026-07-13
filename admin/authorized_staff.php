<?php

session_start();

if(
    !isset($_SESSION['user_id']) ||
    $_SESSION['role'] != 'admin'
)
{
    header("Location: ../auth/login.php");
    exit();
}

require "../classes/database.php";

$conn = (new Database())->connect();

$message = "";

if(isset($_POST['add_staff']))
{
    $email = strtolower(trim($_POST['email']));
    $department = $_POST['department'];

    $sql = "INSERT INTO authorized_staff
            (email, role, department)
            VALUES (?, 'staff', ?)";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param(
        "ss",
        $email,
        $department
    );

    if($stmt->execute())
    {
        $message = "Staff authorized successfully";
    }
    else
    {
        $message = "Email already exists";
    }
}

$result = $conn->query(
    "SELECT * FROM authorized_staff"
);

if(isset($_GET['delete']))
{
    $id = $_GET['delete'];

    $sql = "DELETE FROM authorized_staff
            WHERE id = ?";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param(
        "i",
        $id
    );

    $stmt->execute();

    header("Location: authorized_staff.php");
    exit();
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Authorized Staff</title>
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

🔧 Authorized Staff

</h1>

<p>

Manage staff members who can be assigned complaints.

</p>

</div>



<?php

if($message!="")
{

?>

<div class="card">

<p style="color:#16A34A;font-weight:600;">

✅ <?php echo $message; ?>

</p>

</div>

<br>

<?php

}

?>




<div class="card">


<form method="post">


<label>Email</label>

<input
type="email"
name="email"
placeholder="Enter SSN Staff Email"
required
>



<label>Department</label>

<select name="department">

<option value="Electrical">

Electrical

</option>


<option value="Plumbing">

Plumbing

</option>


<option value="Internet">

Internet

</option>


<option value="Furniture">

Furniture

</option>


<option value="Cleaning">

Cleaning

</option>

</select>



<button

type="submit"

name="add_staff"

class="btn"

>

➕ Add Staff

</button>


</form>

</div>



<br>




<div class="card">


<div class="table-wrapper">


<table>


<tr>

<th>Email</th>

<th>Department</th>

<th>Action</th>

</tr>




<?php

while($row=$result->fetch_assoc())
{

?>


<tr>


<td>

<?php echo $row['email']; ?>

</td>



<td>

<?php echo $row['department']; ?>

</td>



<td>


<a

href="authorized_staff.php?delete=<?php echo $row['id'];?>"

class="btn logout-btn"

onclick="return confirm('Delete this staff authorization?')"

>

Delete

</a>


</td>


</tr>


<?php

}

?>


</table>


</div>


</div>




<br>



<a

href="../dashboard/admin_dashboard.php"

class="btn"

>

🏠 Dashboard

</a>


</div>

</body>
</html>