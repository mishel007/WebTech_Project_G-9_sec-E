
<?php

require_once __DIR__ . "/../models/StrayCare.php";
$model = new StrayCare($conn);

$message = "";
$row = null;

if(isset($_POST["search"]))
{
    $id = (int)$_POST["id"];

    if($id > 0)
    {
        $result = $model->findReport($id);

        if(mysqli_num_rows($result) > 0)
        {
            $row = mysqli_fetch_assoc($result);
        }
        else
        {
            $message = "Report Not Found!";
        }
    }
    else
    {
        $message = "Enter a Valid Report ID!";
    }
}

$showView = true;
require __DIR__ . "/../views/tracking.php";
