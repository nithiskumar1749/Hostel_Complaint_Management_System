<?php

require_once "Database.php";

class User extends Database
{
    protected $name;
    protected $email;
    protected $password;

    public function register(
        $name,
        $email,
        $password,
        $role,
        $department = null
    ) {
        $conn = $this->connect();

        $name = trim($name);
        $email = trim($email);

        if ($this->emailExists($email)) {
            return false;
        }



        $password = password_hash(
            $password,
            PASSWORD_DEFAULT
        );

        $sql = "INSERT INTO users
            (
                name,
                email,
                password,
                role,
                department
            )
            VALUES
            (
                ?,?,?,?,?
            )";

        $stmt = $conn->prepare($sql);

        $stmt->bind_param(
            "sssss",
            $name,
            $email,
            $password,
            $role,
            $department
        );

        $result = $stmt->execute();
        $stmt->close();
        return $result;
    }

    public function login($email, $password)
    {
        $conn = $this->connect();

        $sql = "SELECT id, name, email, password, role, department FROM users WHERE email=?";

        $stmt = $conn->prepare($sql);

        $stmt->bind_param("s", $email);

        $stmt->execute();

        $result = $stmt->get_result();

        if ($result->num_rows == 1) {
            $user = $result->fetch_assoc();

            if (password_verify($password, $user['password'])) {
                return $user;
            }
        }

        return false;
    }
    public function getAuthorizedStaff($email)
    {
        $conn = $this->connect();

        $sql = "SELECT *
                FROM authorized_staff
                WHERE email = ?";

        $stmt = $conn->prepare($sql);

        $stmt->bind_param(
            "s",
            $email
        );

        $stmt->execute();

        return $stmt->get_result()
            ->fetch_assoc();
    }

    public function emailExists($email)
    {
        $conn = $this->connect();

        $sql = "SELECT id
                FROM users
                WHERE email = ?";

        $stmt = $conn->prepare($sql);

        $stmt->bind_param(
            "s",
            $email
        );

        $stmt->execute();

        $result = $stmt->get_result();

        return $result->num_rows > 0;
    }
    public function getAllUsers()
    {
        $conn = $this->connect();

        $sql = "SELECT *
                FROM users
                ORDER BY role, name";

        return $conn->query($sql);
    }
    public function getAuthorizedWarden($email)
    {
        $conn = $this->connect();

        $sql = "SELECT *
                FROM authorized_wardens
                WHERE email = ?";

        $stmt = $conn->prepare($sql);

        $stmt->bind_param(
            "s",
            $email
        );

        $stmt->execute();

        return $stmt->get_result()
            ->fetch_assoc();
    }
    public function getStaffByDepartment($department)
    {
        $conn = $this->connect();

        $sql = "SELECT u.*
            FROM users u
            INNER JOIN authorized_staff a
            ON u.email = a.email
            WHERE u.role='staff'
            AND u.department=?";

        $stmt = $conn->prepare($sql);

        $stmt->bind_param(
            "s",
            $department
        );

        $stmt->execute();

        return $stmt->get_result();
    }
    public function getUserById($id)
    {
        $conn = $this->connect();

        $sql = "SELECT * FROM users
            WHERE id=?";

        $stmt = $conn->prepare($sql);

        $stmt->bind_param(
            "i",
            $id
        );

        $stmt->execute();

        return $stmt->get_result()
            ->fetch_assoc();
    }
    public function getUserByEmail($email)
    {
        $conn = $this->connect();

        $sql = "SELECT *
            FROM users
            WHERE email=?";

        $stmt = $conn->prepare($sql);

        $stmt->bind_param(
            "s",
            $email
        );

        $stmt->execute();

        return $stmt->get_result()
            ->fetch_assoc();
    }



    public function updatePassword(
        $email,
        $password
    ) {
        $conn = $this->connect();

        $password = password_hash(

            $password,

            PASSWORD_DEFAULT

        );


        $sql = "UPDATE users
          SET password=?
          WHERE email=?";


        $stmt = $conn->prepare($sql);


        $stmt->bind_param(

            "ss",

            $password,

            $email

        );


        $result = $stmt->execute();
        $stmt->close();
        return $result;
    }
    public function getAllStaff()
    {
        $conn = $this->connect();

        $sql = "SELECT u.*
            FROM users u
            INNER JOIN authorized_staff a
            ON u.email = a.email
            ORDER BY u.department, u.name";

        return $conn->query($sql);
    }

    public function markAttendance($staffId, $status = 'Present')
    {
        $conn = $this->connect();

        $sql = "INSERT INTO staff_attendance (staff_id, attendance_date, status, check_in_time)
                VALUES (?, CURDATE(), ?, NOW())
                ON DUPLICATE KEY UPDATE status = VALUES(status), check_in_time = NOW()";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param("is", $staffId, $status);
        $result = $stmt->execute();
        $stmt->close();
        return $result;
    }

    public function getTodayAttendance($staffId)
    {
        $conn = $this->connect();

        $sql = "SELECT * FROM staff_attendance 
                WHERE staff_id = ? AND attendance_date = CURDATE()";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $staffId);
        $stmt->execute();
        $res = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $res;
    }
}
