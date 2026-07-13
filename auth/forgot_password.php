<?php

session_start();

require "../classes/User.php";

$message="";


if(isset($_POST['send']))
{

$email=trim($_POST['email']);


$userObj=new User();


$user=$userObj->getUserByEmail(

$email

);



if($user)
{


$otp=rand(

100000,

999999

);



$_SESSION['otp']=$otp;

$_SESSION['email']=$email;



$message=

"OTP Generated : ".$otp;



header(

"refresh:6;url=verify_otp.php"

);

}


else
{

$message=

"Email not found";


}

}

?>

<!DOCTYPE html>

<html>

<head>

<title>

Forgot Password

</title>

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



<div class="card">



<div class="page-header">


<h1>

🔑 Forgot Password

</h1>


<p>

Enter your registered email

</p>


</div>




<?php


if(!empty($message))
{

?>

<div class="success">

OTP Generated Successfully

</div>

<div class="card" style="text-align:center; margin-top:20px;">

<h1>

<?php echo $_SESSION['otp']; ?>

</h1>

<p>

Use this OTP to reset your password.

</p>

</div>


<a

href="verify_otp.php"

class="btn"

>

Proceed to Verify OTP

</a>


</div>


<?php

}

?>




<form method="POST">



<label>

Email

</label>



<input

type="email"

name="email"

required

>




<button

name="send"

class="primary-btn"

>

Generate OTP

</button>




</form>



<br>



<a

href="login.php"

class="secondary-btn"

>

Back to Login

</a>



</div>



</div>



</body>

</html>