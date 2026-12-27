<?php
if(!isset($showView)) { exit(); }
?>

<!DOCTYPE html>
<head>
    <title>StrayCare Center</title>
    <style>
        body { margin: 0; padding: 20px; background: #f5f8f5; color: #26382b; font-family: Arial, sans-serif; text-align: center; }
        
        h1,h2,h3 { color: #2e6843; }
        form { margin: 13px 0; }
        button { width: 190px; padding: 10px; background: #397b50; color: white; border: 0; border-radius: 4px; cursor: pointer; }
        button:hover { background: #285f3b; }
        hr { border: 0; border-top: 1px solid #d5e2d7; margin: 20px 0; }
    </style>
</head>
<body>


<?php

if(!isset($_COOKIE["hello!"]))
{
    setcookie("hello!", "hello!", time()+60, "/");

    exit();
}

?>
<h2>
    <?php echo $_COOKIE["hello!"]; ?>
</h2>


<h1>Welcome to StrayCare Center</h1>
<hr>

<h3>Public Services</h3>

<form action="report.php">
    <button>Animal Report</button>
</form>

<form action="feeding.php">
    <button>Feeding Schedule</button>
</form>

<form action="tracking.php">
    <button>Rescue Tracking</button>
</form>


<form action="volunteers.php">
    <button>Volunteer Registration</button>
</form>

<hr>

<h3>Management</h3>

<form action="login.php">
    <button>Admin Login</button>
</form>

<form action="managerLogin.php">
    <button>Manager Login</button>
</form>

<hr>
</body>
</html>
