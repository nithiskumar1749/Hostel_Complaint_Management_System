<?php

require_once "Database.php";

class Complaint extends Database
{
    public function createComplaint(
        $studentId,
        $title,
        $description,
        $category,
        $hostelBlock,
        $roomNo,
        $contactNo,
        $preferredTime,
        $image = null
    ) {
        $conn = $this->connect();

        $complaintId = uniqid("HCM");

        $status = "Submitted";

        $priority = $this->calculatePriority(
            $category
        );

        $department = $category;

        $sql = "INSERT INTO complaints
        (
            complaint_id,
            student_id,
            title,
            description,
            category,
            hostel_block,
            room_no,
            contact_no,
            preferred_time,
            department,
            priority,
            image,
            status
        )
        VALUES
        (
            ?,?,?,?,?,?,?,?,?,?,?,?,?
        )";

        $stmt = $conn->prepare($sql);

        $stmt->bind_param(
            "sisssssssssss",
            $complaintId,
            $studentId,
            $title,
            $description,
            $category,
            $hostelBlock,
            $roomNo,
            $contactNo,
            $preferredTime,
            $department,
            $priority,
            $image,
            $status
        );

        $result = $stmt->execute();
        $stmt->close();
        return $result;
    }

    private function calculatePriority($category)
    {
        switch ($category) {
            case "Electrical":
                return "Critical";

            case "Plumbing":
                return "High";

            case "Internet":
                return "Medium";

            default:
                return "Low";
        }
    }

    public function getComplaintsByStudent($studentId)
    {
        $conn = $this->connect();

        $sql = "SELECT * FROM complaints 
        WHERE student_id = ? 
        ORDER BY id DESC";

        $stmt = $conn->prepare($sql);

        $stmt->bind_param("i", $studentId);

        $stmt->execute();

        return $stmt->get_result();
    }
    public function getComplaintByIdAndStudent(
        $id,
        $studentId
    ) {
        $conn = $this->connect();

        $sql = "SELECT *
            FROM complaints
            WHERE id = ?
            AND student_id = ?";

        $stmt = $conn->prepare($sql);

        $stmt->bind_param(
            "ii",
            $id,
            $studentId
        );

        $stmt->execute();

        return $stmt->get_result()->fetch_assoc();
    }

    public function getAllComplaints()
    {
        $conn = $this->connect();

        $sql = "select * from complaints ORDER BY FIELD(status,'Submitted','In Progress','Resolved'),
               FIELD(priority,'Critical','High','Medium','Low'),id DESC";

        return $conn->query($sql);
    }
    public function updateStatus($id, $status)
    {
        $conn = $this->connect();

        $sql = "UPDATE complaints
                SET status = ?
                WHERE id = ?";

        $stmt = $conn->prepare($sql);

        $stmt->bind_param(
            "si",
            $status,
            $id
        );

        $result = $stmt->execute();
        $stmt->close();
        return $result;
    }
    public function getComplaintCount()
    {
        $conn = $this->connect();

        $sql = "SELECT COUNT(*) AS total
                FROM complaints";

        return $conn->query($sql)
            ->fetch_assoc();
    }

    public function getComplaintCountByStatus($status)
    {
        $conn = $this->connect();

        $sql = "SELECT COUNT(*) AS total
                FROM complaints
                WHERE status = ?";

        $stmt = $conn->prepare($sql);

        $stmt->bind_param("s", $status);

        $stmt->execute();

        return $stmt->get_result()
            ->fetch_assoc();
    }
    public function getComplaintsByDepartment($department)
    {
        $conn = $this->connect();

        $sql = "SELECT *
                FROM complaints
                WHERE department = ?
                ORDER BY id DESC";

        $stmt = $conn->prepare($sql);

        $stmt->bind_param(
            "s",
            $department
        );

        $stmt->execute();

        return $stmt->get_result();
    }

    public function getStudentComplaintCount($studentId)
    {
        $conn = $this->connect();


        $sql = "SELECT COUNT(*) AS total
                FROM complaints
                WHERE student_id = ?";

        $stmt = $conn->prepare($sql);

        $stmt->bind_param(
            "i",
            $studentId
        );

        $stmt->execute();

        return $stmt->get_result()
            ->fetch_assoc();
    }

    public function getStudentComplaintCountByStatus(
        $studentId,
        $status
    ) {
        $conn = $this->connect();


        $sql = "SELECT COUNT(*) AS total
                FROM complaints
                WHERE student_id = ?
                AND status = ?";

        $stmt = $conn->prepare($sql);

        $stmt->bind_param(
            "is",
            $studentId,
            $status
        );

        $stmt->execute();

        return $stmt->get_result()
            ->fetch_assoc();
    }
    public function getComplaintsBySelectedDate($date)
    {
        $conn = $this->connect();

        $sql = "SELECT *
            FROM complaints
            WHERE DATE(created_at) = ?
            ORDER BY created_at DESC";

        $stmt = $conn->prepare($sql);

        $stmt->bind_param(
            "s",
            $date
        );

        $stmt->execute();

        return $stmt->get_result();
    }
    public function assignStaff(
        $complaintId,
        $staffId
    ) {
        $conn = $this->connect();

        $sql = "UPDATE complaints
            SET assigned_staff_id = ?
            WHERE id = ?";

        $stmt = $conn->prepare($sql);

        $stmt->bind_param(
            "ii",
            $staffId,
            $complaintId
        );

        $result = $stmt->execute();
        $stmt->close();
        return $result;
    }
    public function getComplaintById($id)
    {
        $conn = $this->connect();

        $sql = "SELECT *
            FROM complaints
            WHERE id = ?";

        $stmt = $conn->prepare($sql);

        $stmt->bind_param(
            "i",
            $id
        );

        $stmt->execute();

        return $stmt->get_result()
            ->fetch_assoc();
    }

    public function getComplaintsByAssignedStaff($staffId)
    {
        $conn = $this->connect();

        $sql = "SELECT *
            FROM complaints
            WHERE assigned_staff_id = ?
            ORDER BY id DESC";

        $stmt = $conn->prepare($sql);

        $stmt->bind_param(
            "i",
            $staffId
        );

        $stmt->execute();

        return $stmt->get_result();
    }

    public function searchComplaintByComplaintId($complaintId)
    {
        $conn = $this->connect();

        $sql = "SELECT *
                FROM complaints
                WHERE complaint_id LIKE ?
                ORDER BY id DESC";

        $stmt = $conn->prepare($sql);

        $search = "%" . $complaintId . "%";

        $stmt->bind_param(
            "s",
            $search
        );

        $stmt->execute();

        return $stmt->get_result();
    }
    public function getComplaintByIdAndStaff($id, $staffId)
    {
        $conn = $this->connect();

        $sql = "SELECT *
            FROM complaints
            WHERE id = ?
            AND assigned_staff_id = ?";

        $stmt = $conn->prepare($sql);

        $stmt->bind_param("ii", $id, $staffId);

        $stmt->execute();

        return $stmt->get_result()->fetch_assoc();
    }
    public function getResolvedComplaintByIdAndStudent(
        $id,
        $studentId
    ) {
        $conn = $this->connect();

        $sql = "SELECT *
            FROM complaints
            WHERE id = ?
            AND student_id = ?
            AND status = 'Resolved'";

        $stmt = $conn->prepare($sql);

        $stmt->bind_param(
            "ii",
            $id,
            $studentId
        );

        $stmt->execute();

        return $stmt->get_result()->fetch_assoc();
    }
    public function getPendingAssignmentCount()
    {
        $conn = $this->connect();

        $sql = "SELECT COUNT(*) AS total
            FROM complaints
            WHERE assigned_staff_id IS NULL";

        return $conn->query($sql)
            ->fetch_assoc();
    }
}
