<?php
session_start();

if(isset($_SESSION["manager_id"]) && !isset($_SESSION["admin_id"]))
{
    header("Location: manager.php");
    exit();
}

require_once __DIR__ . "/../models/StrayCare.php";
$model = new StrayCare($conn);
$message = "";

if(isset($_POST["login"]))
{
    $username = trim($_POST["username"]);
    $password = $_POST["password"];

    if($username == "" || $password == "")
    {
        $message = "Enter username and password";
    }
    else
    {
        $result = $model->getManagers();

        while($row = mysqli_fetch_assoc($result))
        {
            if($username === $row["username"] && $password === $row["password"])
            {
                session_unset();
                $_SESSION["manager_id"] = $row["id"];
                $_SESSION["manager_username"] = $row["username"];

                header("Location: manager.php");
                exit();
            }
        }

        $message = "Invalid username or password";
    }
}

$showView = true;
require __DIR__ . "/../views/managerLogin.php";
