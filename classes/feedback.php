<?php

require_once "Database.php";

class Feedback extends Database
{
    public function addFeedback(
        $complaintId,
        $rating,
        $comment
    ) {
        $conn = $this->connect();

        $sql = "INSERT INTO feedback
                (
                    complaint_id,
                    rating,
                    comment
                )
                VALUES
                (
                    ?,?,?
                )";

        $stmt = $conn->prepare($sql);

        $stmt->bind_param(
            "iis",
            $complaintId,
            $rating,
            $comment
        );

        $result = $stmt->execute();
        $stmt->close();

        return $result;
    }
    public function getAverageRating()
    {
        $conn = $this->connect();

        $sql = "SELECT AVG(rating) AS avg_rating
                FROM feedback";

        return $conn->query($sql)
            ->fetch_assoc();
    }
    public function feedbackExists($complaintId)
    {
        $conn = $this->connect();

        $sql = "SELECT id
            FROM feedback
            WHERE complaint_id = ?";

        $stmt = $conn->prepare($sql);

        $stmt->bind_param(
            "i",
            $complaintId
        );

        $stmt->execute();

        return $stmt->get_result()->num_rows > 0;
    }
    public function getAllFeedback()
    {
        $conn = $this->connect();

        $sql = "

    SELECT

    feedback.*,

    complaints.title

    FROM feedback

    JOIN complaints

    ON feedback.complaint_id = complaints.id


    ORDER BY feedback.id DESC

    ";

        return $conn->query($sql);
    }
}
