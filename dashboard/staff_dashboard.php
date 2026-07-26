<?php

session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'staff') {
    header("Location: ../auth/login.php");
    exit();
}

?>

<!DOCTYPE html>
<html>

<head>
    <title>Staff Dashboard</title>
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


        <div class="hero-dashboard">

            <div>

                <h1>

                    🔧 Staff Dashboard

                </h1>

                <p>

                    Manage complaints assigned to your department.

                </p>

            </div>


            <a
                href="../auth/logout.php"
                class="logout-btn">

                Logout

            </a>


        </div>



        <div class="stats">


            <div class="stat-card total">

                <h4>

                    Staff Name

                </h4>

                <h2>

                    <?php echo htmlspecialchars($_SESSION['name']); ?>

                </h2>

            </div>



            <div class="stat-card progress">

                <h4>

                    Role

                </h4>

                <h2>

                    Staff

                </h2>

            </div>



            <div class="stat-card resolved">

                <h4>
                    <?php
                    switch ($_SESSION['department']) {
                        case "Electrical":
                            echo "⚡ Electrical Department";
                            break;

                        case "Plumbing":
                            echo "🚰 Plumbing Department";
                            break;

                        case "Internet":
                            echo "🌐 Internet Department";
                            break;

                        default:
                            echo "🛠️ Maintenance Department";
                    }
                    ?>
                </h4>

                <h2>
                    <?php echo htmlspecialchars($_SESSION['department']); ?>
                </h2>

            </div>


        </div>



        <div class="card">


            <div class="welcome-header">


                <div>

                    <h2>

                        🔧 Assigned Complaints

                    </h2>

                    <p>

                        View complaints assigned to your department and update their status.

                    </p>

                </div>



                <a
                    href="../staff/my_complaints.php"
                    class="btn">

                    Open Complaints

                </a>


            </div>


        </div>


    </div>

</body>

</html>