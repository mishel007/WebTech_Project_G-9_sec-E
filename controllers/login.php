
<?php

session_start();

require_once __DIR__ . "/../models/StrayCare.php";
$model = new StrayCare($conn);

$error = "";

if(isset($_POST["login"]))
{
    $username = mysqli_real_escape_string($conn, trim($_POST["username"]));
    $password = mysqli_real_escape_string($conn, $_POST["password"]);

    if(empty($username) || empty($password))
    {
        $error = "Fill All Fields";
    }
    else
    {

        $result = $model->adminLogin($username, $password);

        if($result && mysqli_num_rows($result) == 1)
        {
            $row = mysqli_fetch_assoc($result);

            session_unset();
            $_SESSION["admin_id"] = $row["id"];
            $_SESSION["admin_username"] = $row["username"];

            header("Location: dashboard.php");
            exit();
        }
        else
        {
            $error = "Invalid Username or Password";
        }
    }
}

$showView = true;
require __DIR__ . "/../views/login.php";
