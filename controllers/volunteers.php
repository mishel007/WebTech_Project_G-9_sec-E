

<?php

require_once __DIR__ . "/../models/StrayCare.php";
$model = new StrayCare($conn);

$message = "";

if(isset($_POST["register"]))
{
    $name = mysqli_real_escape_string($conn, trim($_POST["name"]));
    $phone = mysqli_real_escape_string($conn, trim($_POST["phone"]));
    $area = mysqli_real_escape_string($conn, trim($_POST["area"]));

    if(empty($name) || empty($phone) || empty($area))
    {
        $message = "Please Fill All Fields";
    }
    else
    {

        if($model->addVolunteer($name, $phone, $area))
        {
            $id = mysqli_insert_id($conn);
            $message = "Registration Successful! Volunteer ID: " . $id;
        }
        else
        {
            $message = "Registration Failed";
        }
    }
}

$showView = true;
require __DIR__ . "/../views/volunteers.php";
