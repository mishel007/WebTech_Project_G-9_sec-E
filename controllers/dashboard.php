<?php

session_start();

if(!isset($_SESSION["admin_id"]))
{
    header("Location: login.php");
    exit();
}

require_once __DIR__ . "/../models/StrayCare.php";
$model = new StrayCare($conn);

$message = "";

if(isset($_POST["delete_feeding"]))
{
    $feedingId = (int) $_POST["feedingId"];
    $model->deleteFeeding($feedingId);
    header("Location: dashboard.php#feeding");
    exit();
}

if(isset($_POST["add_feeding"]))
{
    $area = mysqli_real_escape_string($conn, trim($_POST["area"]));
    $landmark = mysqli_real_escape_string($conn, trim($_POST["landmark"]));
    $day = mysqli_real_escape_string($conn, $_POST["day"]);
    $time = mysqli_real_escape_string($conn, trim($_POST["time"]));
    $food = mysqli_real_escape_string($conn, trim($_POST["food"]));
    $caretakerName = mysqli_real_escape_string($conn, trim($_POST["caretakerName"]));

    if($area != "" && $day != "" && $time != "" && $food != "" && $caretakerName != "")
    {

        if($model->addFeeding($area, $landmark, $day, $time, $food, $caretakerName))
        {
            header("Location: dashboard.php?feeding_added=1#feeding");
            exit();
        }
    }

    header("Location: dashboard.php?feeding_error=1#feeding");
    exit();
}

if(isset($_SESSION["managerMessage"]))
{
    $message = $_SESSION["managerMessage"];
    $_SESSION["managerMessage"] = "";
}

if(isset($_POST["add_manager"]))
{
    $username = mysqli_real_escape_string($conn, trim($_POST["username"]));
    $password = mysqli_real_escape_string($conn, trim($_POST["password"]));

    if($username == "" || $password == "")
    {
        $message = "Enter manager username and password.";
    }
    else
    {
        $managerResult = $model->findManager($username);

        if(mysqli_num_rows($managerResult) > 0)
        {
            $message = "This manager username already exists.";
        }
        else
        {

            if($model->addManager($username, $password))
            {
                $message = "Manager account created successfully.";
            }
            else
            {
                $message = "Could not create manager account.";
            }
        }
    }
}

if(isset($_POST["update_status"]))
{
    $report_id = (int) $_POST["report_id"];
    $status = $_POST["status"];

    if($report_id > 0 &&
       ($status == "reported" ||
        $status == "in_progress" ||
        $status == "rescued"))
    {

        if($model->updateReportStatus($status, $report_id))
        {
            header("Location: dashboard.php?updated=1#all_reports");
            exit();
        }
        else
        {
            $message = "Failed to Update Status";
        }
    }
    else
    {
        $message = "Invalid Status";
    }
}

if(isset($_GET["updated"]))
{
    $message = "Report Status Updated Successfully!";
}

$search = "";
if(isset($_GET["search"]))
{
    $search = trim($_GET["search"]);
}

if($search != "") { $result = $model->searchReports(mysqli_real_escape_string($conn, $search)); } else { $result = $model->getReports(); }


$feedingResult = $model->getFeedingForAdmin();

$showView = true;
require __DIR__ . "/../views/dashboard.php";
