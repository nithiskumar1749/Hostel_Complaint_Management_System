<?php

session_start();

if (
    !isset($_SESSION['user_id']) ||
    !in_array($_SESSION['role'], ['admin', 'warden'])
) {
    header("Location: ../auth/login.php");
    exit();
}

require "../classes/Database.php";

$conn = (new Database())->connect();

$message = "";

if (isset($_POST['add_staff'])) {

    $email = strtolower(trim($_POST['email']));
    $department = trim($_POST['department']);

    if (!preg_match("/^[a-z]+[0-9]{6,7}@ssn\.edu\.in$/", $email)) {

        $message = "Enter a valid SSN staff email";
    } else {

        $sql = "INSERT INTO authorized_staff
                (email, role, department)
                VALUES (?, 'staff', ?)";

        $stmt = $conn->prepare($sql);

        $stmt->bind_param(
            "ss",
            $email,
            $department
        );

        if ($stmt->execute()) {

            $message = "Staff authorized successfully";
        } else {

            $message = "Email already exists";
        }

        $stmt->close();
    }
}


$result = $conn->query(
    "SELECT * FROM authorized_staff"
);

if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];

    $sql = "DELETE FROM authorized_staff
            WHERE id = ?";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param(
        "i",
        $id
    );

    $stmt->execute();
    $stmt->close();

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
                    placeholder="Enter SSN Staff Email"
                    required>



                <label>Department</label>

                <select name="department" required>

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

                    class="btn">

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

                    while ($row = $result->fetch_assoc()) {

                    ?>


                        <tr>


                            <td>

                                <?php echo htmlspecialchars($row['email']); ?>

                            </td>



                            <td>

                                <?php echo htmlspecialchars($row['department']); ?>

                            </td>



                            <td>


                                <a

                                    href="authorized_staff.php?delete=<?php echo $row['id']; ?>"

                                    class="btn logout-btn"

                                    onclick="return confirm('Delete this staff authorization?')">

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



        <?php
        $dashboard = ($_SESSION['role'] == 'admin')
            ? "../dashboard/admin_dashboard.php"
            : "../dashboard/warden_dashboard.php";
        ?>

        <a href="<?php echo $dashboard; ?>" class="btn">
            🏠 Dashboard
        </a>


    </div>

</body>

</html>