<?php
require_once __DIR__ . "/../models/StrayCare.php";
$model = new StrayCare($conn);
$message = "";
$result = $model->getFeeding();

$showView = true;
require __DIR__ . "/../views/feeding.php";
