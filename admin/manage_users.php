<?php

session_start();

if (
    !isset($_SESSION['user_id']) ||
    $_SESSION['role'] != 'admin'
) {
    header("Location: ../auth/login.php");
    exit();
}

require "../classes/User.php";

$userObj = new User();

$result = $userObj->getAllUsers();

?>

<!DOCTYPE html>
<html>

<head>
    <title>Manage Users</title>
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

                👥 Manage Users

            </h1>

            <p>

                View all registered students, staff, wardens and administrators.

            </p>

        </div>



        <div class="card">


            <div class="table-wrapper">


                <table>


                    <tr>

                        <th>Name</th>

                        <th>Email</th>

                        <th>Role</th>

                        <th>Department</th>

                    </tr>



                    <?php

                    while ($row = $result->fetch_assoc()) {

                    ?>


                        <tr>


                            <td>

                                <?php echo htmlspecialchars($row['name']); ?>

                            </td>



                            <td>

                                <?php echo htmlspecialchars($row['email']); ?>

                            </td>




                            <td>


                                <?php


                                if ($row['role'] == 'student') {

                                    echo '<span class="status-progress">

Student

</span>';
                                } elseif ($row['role'] == 'staff') {

                                    echo '<span class="status-submitted">

Staff

</span>';
                                } elseif ($row['role'] == 'warden') {

                                    echo '<span class="status-resolved">

Warden

</span>';
                                } else {

                                    echo '<span class="priority-badge critical">

Admin

</span>';
                                }


                                ?>


                            </td>




                            <td>

                                <?php

                                echo !empty($row['department'])
                                    ? htmlspecialchars($row['department'])
                                    : '-';

                                ?>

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

            class="btn">

            🏠 Dashboard

        </a>



    </div>

</body>

</html>