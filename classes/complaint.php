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

        $complaintId = sprintf("HCM-%s-%04d", date('Y'), random_int(1000, 9999));

        $priority = $this->calculatePriority(
            $category
        );

        $department = $category;

        // Smart Auto-Assignment: Find available staff present today with least active load
        $assignedStaffId = $this->findAvailableStaff($department);
        $status = $assignedStaffId ? "In Progress" : "Submitted";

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
            status,
            assigned_staff_id
        )
        VALUES
        (
            ?,?,?,?,?,?,?,?,?,?,?,?,?,?
        )";

        $stmt = $conn->prepare($sql);

        $stmt->bind_param(
            "sisssssssssssi",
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
            $status,
            $assignedStaffId
        );

        $result = $stmt->execute();
        $newId = $stmt->insert_id;
        $stmt->close();

        // If auto-assigned, log an audit update in complaint_updates
        if ($result && $assignedStaffId) {
            $msg = "System auto-assigned complaint to on-duty staff member.";
            $updateSql = "INSERT INTO complaint_updates (complaint_id, updated_by, message) VALUES (?, ?, ?)";
            $updateStmt = $conn->prepare($updateSql);
            $updateStmt->bind_param("iis", $newId, $assignedStaffId, $msg);
            $updateStmt->execute();
            $updateStmt->close();
        }

        return $result;
    }

    public function findAvailableStaff($department, $maxLoad = 5)
    {
        $conn = $this->connect();

        $sql = "SELECT u.id, COUNT(c.id) AS active_load
                FROM users u
                INNER JOIN staff_attendance sa 
                    ON u.id = sa.staff_id 
                    AND sa.attendance_date = CURDATE() 
                    AND sa.status = 'Present'
                LEFT JOIN complaints c 
                    ON u.id = c.assigned_staff_id 
                    AND c.status != 'Resolved'
                WHERE u.role = 'staff' AND u.department = ?
                GROUP BY u.id
                HAVING active_load < ?
                ORDER BY active_load ASC, u.id ASC
                LIMIT 1";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param("si", $department, $maxLoad);
        $stmt->execute();
        $res = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        return $res ? (int)$res['id'] : null;
    }

    public function assignBacklogToStaff($staffId, $department, $maxLoad = 5)
    {
        $conn = $this->connect();

        // 1. Check existing active load for this staff member
        $countSql = "SELECT COUNT(*) as active_count FROM complaints WHERE assigned_staff_id = ? AND status != 'Resolved'";
        $countStmt = $conn->prepare($countSql);
        $countStmt->bind_param("i", $staffId);
        $countStmt->execute();
        $currLoad = (int)$countStmt->get_result()->fetch_assoc()['active_count'];
        $countStmt->close();

        $availableSlots = $maxLoad - $currLoad;
        if ($availableSlots <= 0) {
            return 0;
        }

        // 2. Fetch unassigned complaints in this department (prioritize Critical/High, then oldest)
        $fetchSql = "SELECT id FROM complaints 
                     WHERE department = ? AND assigned_staff_id IS NULL AND status = 'Submitted'
                     ORDER BY FIELD(priority, 'Critical', 'High', 'Medium', 'Low'), created_at ASC
                     LIMIT ?";
        $fetchStmt = $conn->prepare($fetchSql);
        $fetchStmt->bind_param("si", $department, $availableSlots);
        $fetchStmt->execute();
        $res = $fetchStmt->get_result();

        $complaintIds = [];
        while ($row = $res->fetch_assoc()) {
            $complaintIds[] = (int)$row['id'];
        }
        $fetchStmt->close();

        if (empty($complaintIds)) {
            return 0;
        }

        // 3. Assign complaints and add audit log
        $updateSql = "UPDATE complaints SET assigned_staff_id = ?, status = 'In Progress' WHERE id = ?";
        $auditSql = "INSERT INTO complaint_updates (complaint_id, updated_by, message) VALUES (?, ?, ?)";
        $auditMsg = "Auto-assigned from backlog upon staff duty check-in.";

        $upStmt = $conn->prepare($updateSql);
        $audStmt = $conn->prepare($auditSql);
        $assignedCount = 0;

        foreach ($complaintIds as $cid) {
            $upStmt->bind_param("ii", $staffId, $cid);
            if ($upStmt->execute()) {
                $audStmt->bind_param("iis", $cid, $staffId, $auditMsg);
                $audStmt->execute();
                $assignedCount++;
            }
        }
        $upStmt->close();
        $audStmt->close();

        return $assignedCount;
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
    public function updateStatus($id, $status, $updatedBy = null)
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

        if ($result && $updatedBy) {
            $msg = "Status changed to: " . $status;
            $updateSql = "INSERT INTO complaint_updates (complaint_id, updated_by, message) VALUES (?, ?, ?)";
            $updateStmt = $conn->prepare($updateSql);
            if ($updateStmt) {
                $updateStmt->bind_param("iis", $id, $updatedBy, $msg);
                $updateStmt->execute();
                $updateStmt->close();
            }
        }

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
        $staffId,
        $assignedBy = null
    ) {
        $conn = $this->connect();

        $sql = "UPDATE complaints
            SET assigned_staff_id = ?, status = 'In Progress'
            WHERE id = ?";

        $stmt = $conn->prepare($sql);

        $stmt->bind_param(
            "ii",
            $staffId,
            $complaintId
        );

        $result = $stmt->execute();
        $stmt->close();

        if ($result) {
            $msg = "Complaint assigned to maintenance staff.";
            $updateSql = "INSERT INTO complaint_updates (complaint_id, updated_by, message) VALUES (?, ?, ?)";
            $updateStmt = $conn->prepare($updateSql);
            if ($updateStmt) {
                $updater = $assignedBy ?: $staffId;
                $updateStmt->bind_param("iis", $complaintId, $updater, $msg);
                $updateStmt->execute();
                $updateStmt->close();
            }
        }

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
