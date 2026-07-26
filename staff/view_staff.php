<?php

session_start();

if (
    !isset($_SESSION['user_id']) ||
    (
        $_SESSION['role'] != 'warden' &&
        $_SESSION['role'] != 'admin'
    )
) {
    header("Location: ../auth/login.php");
    exit();
}


require_once "../classes/User.php";


$userObj = new User();

$result = $userObj->getAllStaff();

?>


<!DOCTYPE html>

<html>

<head>

    <title>

        Staff Members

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


        <div class="page-header">

            <h1>

                👷 Staff Members

            </h1>


            <p>

                View all registered maintenance staff.

            </p>


        </div>



        <div class="card">


            <?php

            if ($result->num_rows > 0) {

            ?>


                <table>


                    <tr>

                        <th>

                            Name

                        </th>


                        <th>

                            Email

                        </th>


                        <th>

                            Department

                        </th>


                    </tr>



                    <?php

                    while (
                        $staff = $result->fetch_assoc()
                    ) {

                    ?>


                        <tr>


                            <td>

                                <?php

                                echo htmlspecialchars($staff['name']);

                                ?>

                            </td>



                            <td>

                                <?php

                                echo htmlspecialchars($staff['email']);

                                ?>

                            </td>




                            <td>

                                <?php

                                echo htmlspecialchars($staff['department']);

                                ?>

                            </td>



                        </tr>



                    <?php

                    }

                    ?>


                </table>



            <?php

            } else {

            ?>


                <h3>

                    No Staff Available

                </h3>


                <p>

                    No staff accounts have been registered yet.

                </p>



            <?php

            }

            ?>


        </div>



        <br>



        <?php

        $dashboard = "../dashboard/warden_dashboard.php";


        if (
            $_SESSION['role'] == 'admin'
        ) {

            $dashboard = "../dashboard/admin_dashboard.php";
        }

        ?>



        <a

            class="btn"

            href="<?php echo $dashboard; ?>">

            ← Back to Dashboard

        </a>



    </div>


</body>


</html>