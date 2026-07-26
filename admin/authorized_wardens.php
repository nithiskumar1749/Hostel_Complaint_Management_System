<?php

session_start();

if (
    !isset($_SESSION['user_id']) ||
    $_SESSION['role'] != 'admin'
) {
    header("Location: ../auth/login.php");
    exit();
}

require "../classes/Database.php";

$conn = (new Database())->connect();

$message = "";

if (isset($_POST['add_warden'])) {

    $email = strtolower(trim($_POST['email']));

    if (!preg_match("/^[a-z]+[0-9]{6,7}@ssn\.edu\.in$/", $email)) {

        $message = "Enter a valid SSN warden email";

    } else {

        $sql = "INSERT INTO authorized_wardens
                (email)
                VALUES (?)";

        $stmt = $conn->prepare($sql);

        $stmt->bind_param("s", $email);

        if ($stmt->execute()) {

            $message = "Warden authorized successfully";

        } else {

            $message = "Email already exists";

        }

        $stmt->close();
    }
}

$result = $conn->query(
    "SELECT * FROM authorized_wardens"
);

if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];

    $sql = "DELETE FROM authorized_wardens
            WHERE id = ?";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param(
        "i",
        $id
    );

    $stmt->execute();
    $stmt->close();

    header("Location: authorized_wardens.php");
    exit();
}

?>

<!DOCTYPE html>
<html>

<head>
    <title>Authorized Wardens</title>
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

                🏢 Authorized Wardens

            </h1>

            <p>

                Manage wardens who are allowed to register in the system.

            </p>

        </div>



        <?php

        if (!empty($message)) {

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

                    placeholder="Enter SSN Warden Email"

                    required>



                <button

                    type="submit"

                    name="add_warden"

                    class="btn">

                    ➕ Add Warden

                </button>


            </form>


        </div>



        <br>




        <div class="card">


            <div class="table-wrapper">


                <table>


                    <tr>

                        <th>Email</th>

                        <th>Action</th>

                    </tr>



                    <?php

                    while ($row = $result->fetch_assoc()) {

                    ?>


                        <tr>


                            <td>

                                <?php echo htmlspecialchars($row['email']); ?>

                            </td>



                            <td>


                                <a

                                    href="authorized_wardens.php?delete=<?php echo $row['id']; ?>"

                                    class="btn logout-btn"

                                    onclick="return confirm('Delete this warden authorization?')">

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

            class="btn">

            🏠 Dashboard

        </a>



    </div>

</body>

</html>