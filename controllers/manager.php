<?php
session_start();

if(!isset($_SESSION["manager_id"]) && !isset($_SESSION["admin_id"]))
{
    header("Location: managerLogin.php");
    exit();
}

$isAdmin = isset($_SESSION["admin_id"]);

if(isset($_POST["logout"]))
{
    if($isAdmin)
    {
        header("Location: dashboard.php");
    }
    else
    {
        session_unset();
        session_destroy();
        header("Location: managerLogin.php");
    }
    exit();
}

require_once __DIR__ . "/../models/StrayCare.php";
$model = new StrayCare($conn);
$assignmentMessage = "";
$volunteerMessage = "";

if(isset($_SESSION["volunteerMessage"]))
{
    $volunteerMessage = $_SESSION["volunteerMessage"];
    $_SESSION["volunteerMessage"] = "";
}

if(isset($_SESSION["assignmentMessage"]))
{
    $assignmentMessage = $_SESSION["assignmentMessage"];
    $_SESSION["assignmentMessage"] = "";
}

if(isset($_POST["delete_volunteer"]))
{
    $volunteerId = (int) $_POST["volunteerId"];

    if($volunteerId > 0)
    {
        $check = $model->findVolunteer($volunteerId);

        if($check && mysqli_num_rows($check) > 0)
        {
            $removed = $model->deleteVolunteerAssignments($volunteerId);
            $delete = $removed && $model->deleteVolunteer($volunteerId);

            if($delete)
            {
                $_SESSION["volunteerMessage"] = "Volunteer deleted successfully.";
            }
            else
            {
                $_SESSION["volunteerMessage"] = "Could not delete volunteer.";
            }
        }
        else
        {
            $_SESSION["volunteerMessage"] = "Volunteer not found.";
        }
    }
    else
    {
        $_SESSION["volunteerMessage"] = "Invalid volunteer ID.";
    }

    header("Location: manager.php#volunteers");
    exit();
}

if(isset($_POST["delete_assignment"]))
{
    $reportId = (int) $_POST["reportId"];
    $volunteerId = (int) $_POST["volunteerId"];


     $existing = $model->findAssignment($reportId, $volunteerId);
    if($existing && mysqli_num_rows($existing) > 0 && $model->deleteAssignment($reportId, $volunteerId))
    {
        $_SESSION["deleteMessage"] = "Assignment deleted successfully.";
    }
    else
    {
        $_SESSION["deleteMessage"] = "Assignment could not be deleted.";
    }

    header("Location: manager.php#assigned_list");
    exit();
}

if(isset($_POST["assign_volunteer"]))
{
    $reportId = (int) $_POST["reportId"];
    $volunteerId = (int) $_POST["volunteerId"];
    $task = $_POST["task"];

    if($reportId > 0 && $volunteerId > 0 &&
       ($task === "animal_rescue" || $task === "medical_help"))
    {
        $report = mysqli_fetch_assoc($model->findReportStatus($reportId));

        $volunteer = $model->findVolunteerForAssignment($volunteerId);

        $existing = $model->findAssignment($reportId, $volunteerId);

        if(!$report || mysqli_num_rows($volunteer) == 0)
        {
            $_SESSION["assignmentMessage"] = "Report ID or Volunteer ID not found.";
        }
        else if($report["status"] == "rescued")
        {
            $_SESSION["assignmentMessage"] = "This animal has already been rescued. No new assignment is allowed.";
        }
        else if(mysqli_num_rows($existing) > 0)
        {
            $_SESSION["assignmentMessage"] = "Volunteer already assigned to this report.";
        }
        else
        {

            if($model->addAssignment($reportId, $volunteerId, $task))
            {
                $_SESSION["assignmentMessage"] = "Volunteer Assigned Successfully!";
            }
            else
            {
                $_SESSION["assignmentMessage"] = "Assignment failed.";
            }
        }
    }
    else
    {
        $_SESSION["assignmentMessage"] = "Please enter valid IDs and task.";
    }

    header("Location: manager.php#assign_volunteers");
    exit();
}

$assignmentResult = $model->getAssignments();
$result = $model->getVolunteers();
if(isset($_SESSION["deleteMessage"])) { $deleteMessage = $_SESSION["deleteMessage"]; $_SESSION["deleteMessage"] = ""; } else { $deleteMessage = ""; }

$showView = true;
require __DIR__ . "/../views/manager.php";
