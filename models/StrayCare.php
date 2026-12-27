<?php
require_once __DIR__ . "/db.php";

class StrayCare
{
    private $conn;

    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    public function findReport($id)
    {
        $sql = "SELECT * FROM reports WHERE id='$id'";
        return mysqli_query($this->conn, $sql);
    }

    public function getFeeding()
    {
        $sql = "SELECT * FROM feeding_schedule ORDER BY id ASC";
        return mysqli_query($this->conn, $sql);
    }

    public function adminLogin($username, $password)
    {
        $sql = "SELECT * FROM admins
                WHERE username='$username'
                AND password='$password'";
        return mysqli_query($this->conn, $sql);
    }

    public function getManagers()
    {
        $sql = "SELECT id, username, password FROM managers";
        return mysqli_query($this->conn, $sql);
    }

    public function addVolunteer($name, $phone, $area)
    {
        $sql = "INSERT INTO volunteers (name, phone, area)
                VALUES ('$name', '$phone', '$area')";
        return mysqli_query($this->conn, $sql);
    }

    public function addReport($animalType, $otherAnimalType, $animalCount, $animalCondition, $area, $isEmergency)
    {
        $sql = "INSERT INTO reports
                (animalType, otherAnimalType, animalCount,
                 animalCondition, area, isEmergency)
                VALUES
                ('$animalType', '$otherAnimalType', $animalCount,
                 '$animalCondition', '$area', $isEmergency)";
        return mysqli_query($this->conn, $sql);
    }

    public function findVolunteer($volunteerId)
    {
        $sql = "SELECT id FROM volunteers WHERE id = $volunteerId";
        return mysqli_query($this->conn, $sql);
    }

    public function deleteVolunteerAssignments($volunteerId)
    {
        $sql = "DELETE FROM assignments WHERE volunteerId = $volunteerId";
        return mysqli_query($this->conn, $sql);
    }

    public function deleteVolunteer($volunteerId)
    {
        $sql = "DELETE FROM volunteers WHERE id = $volunteerId";
        return mysqli_query($this->conn, $sql);
    }

    public function deleteAssignment($reportId, $volunteerId)
    {
        $sql = "DELETE FROM assignments
            WHERE reportId = $reportId AND volunteerId = $volunteerId";
        return mysqli_query($this->conn, $sql);
    }

    public function findReportStatus($reportId)
    {
        $sql = "SELECT id, status FROM reports WHERE id = $reportId";
        return mysqli_query($this->conn, $sql);
    }

    public function findVolunteerForAssignment($volunteerId)
    {
        $sql = "SELECT id FROM volunteers WHERE id = $volunteerId";
        return mysqli_query($this->conn, $sql);
    }

    public function findAssignment($reportId, $volunteerId)
    {
        $sql = "SELECT reportId FROM assignments
                WHERE reportId = $reportId AND volunteerId = $volunteerId";
        return mysqli_query($this->conn, $sql);
    }

    public function addAssignment($reportId, $volunteerId, $task)
    {
        $sql = "INSERT INTO assignments (reportId, volunteerId, task)
                    VALUES ($reportId, $volunteerId, '$task')";
        return mysqli_query($this->conn, $sql);
    }

    public function getAssignments()
    {
        $sql = "SELECT * FROM assignments ORDER BY reportId DESC";
        return mysqli_query($this->conn, $sql);
    }

    public function getVolunteers()
    {
        $sql = "SELECT id, name, phone, area FROM volunteers ORDER BY id";
        return mysqli_query($this->conn, $sql);
    }

    public function searchReports($search)
    {
        $sql = "SELECT * FROM reports WHERE id LIKE '%$search%'
            OR animalType LIKE '%$search%'
            OR otherAnimalType LIKE '%$search%'
            OR animalCondition LIKE '%$search%'
            OR area LIKE '%$search%'
            ORDER BY id DESC";
        return mysqli_query($this->conn, $sql);
    }

    public function getReports()
    {
        $sql = "SELECT * FROM reports ORDER BY id DESC";
        return mysqli_query($this->conn, $sql);
    }

    public function deleteFeeding($feedingId)
    {
        $sql = "DELETE FROM feeding_schedule WHERE id = $feedingId";
        return mysqli_query($this->conn, $sql);
    }

    public function addFeeding($area, $landmark, $day, $time, $food, $caretakerName)
    {
        $sql = "INSERT INTO feeding_schedule (area, landmark, day, time, food, caretakerName)
                VALUES ('$area', '$landmark', '$day', '$time', '$food', '$caretakerName')";
        return mysqli_query($this->conn, $sql);
    }

    public function findManager($username)
    {
        $sql = "SELECT id FROM managers WHERE username = '$username'";
        return mysqli_query($this->conn, $sql);
    }

    public function addManager($username, $password)
    {
        $sql = "INSERT INTO managers (username, password)
                    VALUES ('$username', '$password')";
        return mysqli_query($this->conn, $sql);
    }

    public function updateReportStatus($status, $report_id)
    {
        $sql = "UPDATE reports
                SET status = '$status'
                WHERE id = $report_id";
        return mysqli_query($this->conn, $sql);
    }

    public function getFeedingForAdmin()
    {
        $sql = "SELECT id, area, day, time, food FROM feeding_schedule ORDER BY id DESC";
        return mysqli_query($this->conn, $sql);
    }
}
