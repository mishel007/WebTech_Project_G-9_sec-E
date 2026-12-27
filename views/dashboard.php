<?php
if(!isset($showView))
	{ exit(); }
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <style>
        body {
            margin: 0; padding: 20px; background: #f5f8f5;
            color: #26382b; font-family: Arial, sans-serif; font-size: 15px;
        }
        h1 { text-align: center; color: #245b38; }
        h3 { color: #2e6843; }
        hr { border: 0; border-top: 1px solid #d5e2d7; margin: 18px 0; }
        a { color: #236b43; text-decoration: none; margin: 4px; }
        a:hover { text-decoration: underline; }
        fieldset {
            max-width: 520px; margin: 18px auto; padding: 18px;
            border: 1px solid #b8cdbd; border-radius: 6px; background: #fff;
        }
        legend { color: #28633e; font-weight: bold; padding: 0 6px; }
        input[type=text], input[type=password], input[type=tel],
        input[type=number], select {
            padding: 8px; border: 1px solid #b8c7bb; border-radius: 4px;
            max-width: 100%; box-sizing: border-box;
        }
        input[type=submit], button {
            padding: 8px 14px; background: #397b50; color: white;
            border: 0; border-radius: 4px; cursor: pointer;
        }
        input[type=submit]:hover, button:hover { background: #285f3b; }
        table {
            border-collapse: collapse; width: 100%; margin: 14px auto;
            background: white; display: block; overflow-x: auto;
        }
        th, td { border: 1px solid #cbd9ce; padding: 9px; text-align: left; }
        th { background: #dceedd; color: #244b30; }
        tr:nth-child(even) { background: #f7faf7; }
        p { line-height: 1.5; }
        @media (max-width: 600px) {
            body { padding: 12px; }
            fieldset { padding: 12px; }
            input[type=text], input[type=password], input[type=tel], input[type=number], select { max-width: 100%; }
        }
    </style>
</head>
<body>

<div style="background-color:lightgreen; padding:15px;">

    <b>StrayCare</b>

    <a href="home.php">Home</a> |
    <a href="report.php">Animal Report</a> |
    <a href="volunteers.php">Volunteers</a> |
    <a href="feeding.php">Feeding</a> |
    <a href="tracking.php">Tracking</a>

</div>

<br>

<h1>Admin Dashboard</h1>
<hr>

<p>

   <a href="logout.php">Logout</a>
</p>

<form action="manager.php" method="get" style="display:inline;">
    <input type="submit" value="Manager Dashboard">
</form>

<h3 id="manager_registration">Create Manager Account</h3>
<p><?php echo ($message); ?></p>

<fieldset>
    <legend>Manager Registration</legend>
    <form action="dashboard.php#manager_registration" method="post">
        Username:
        <input type="text" name="username" required>
        <br><br>

        Password:
        <input type="password" name="password" required>
        <br><br>

        <input type="submit" name="add_manager" value="Create Manager">
    </form>
</fieldset>

<h3 id="all_reports">All Animal Reports</h3>

<form action="dashboard.php#all_reports" method="get">
    <input type="text" name="search" placeholder="Search report ID, animal, condition, or area"
           value="<?php echo ($search); ?>">
    <input type="submit" value="Search">
    <a href="dashboard.php#all_reports">Show All</a>
</form>

<table border="1" cellpadding="10">

<tr>
    <th>Report ID</th>
    <th>Animal Type</th>
    <th>Other Animal</th>
    <th>Count</th>
    <th>Condition</th>
    <th>Area</th>
    <th>Emergency</th>
    <th>Status</th>
</tr>

<?php

if($result)
{
    while($row = mysqli_fetch_assoc($result))
    {
?>

<tr>

    <td><?php echo $row["id"]; ?></td>

    <td>
        <?php echo ($row["animalType"]); ?>
    </td>

    <td>
        <?php echo ($row["otherAnimalType"] ?? "-"); ?>
    </td>

    <td>
        <?php echo $row["animalCount"]; ?>
    </td>

    <td>
        <?php echo ($row["animalCondition"]); ?>
    </td>

    <td>
        <?php echo ($row["area"]); ?>
    </td>

    <td>
        <?php
        if($row["isEmergency"] == 1)
        {
            echo "Yes";
        }
        else
        {
            echo "No";
        }
        ?>
    </td>

    <td>

        <form action="dashboard.php" method="post">

            <input type="hidden"   name="report_id"  value="<?php echo $row["id"]; ?>">

            <select name="status">

                <option value="reported"
                    <?php
                    if($row["status"] == "reported")
                    {
                        echo "selected";
                    }
                    ?>>
                    Reported
                </option>

                <option value="in_progress"
                    <?php
                    if($row["status"] == "in_progress")
                    {
                        echo "selected";
                    }
                    ?>>
                    In Progress
                </option>

                <option value="rescued"
                    <?php
                    if($row["status"] == "rescued")
                    {
                        echo "selected";
                    }
                    ?>>
                    Rescued
                </option>

            </select>

            <input type="submit"   name="update_status"  value="Update">

        </form>

    </td>

</tr>

<?php
    }
}
?>

</table>

<br>
<hr>


<h3 id="feeding">Manage Feeding Information</h3>
<?php if(isset($_GET["feeding_added"])) { ?><p>Feeding Information Added Successfully!</p><?php } ?>
<?php if(isset($_GET["feeding_error"])) { ?><p>Could not add feeding information. Please check the fields.</p><?php } ?>

<fieldset>

    <legend>Add Feeding Information</legend>

    <form action="dashboard.php#feeding" method="post">

        Area:
        <input type="text" name="area" required>

        <br><br>

        Landmark:
        <input type="text" name="landmark">

        <br><br>

        Day:
        <select name="day">

            <option value="Monday">Monday</option>
            <option value="Tuesday">Tuesday</option>
            <option value="Wednesday">Wednesday</option>
            <option value="Thursday">Thursday</option>
            <option value="Friday">Friday</option>
            <option value="Saturday">Saturday</option>
            <option value="Sunday">Sunday</option>

        </select>

        <br><br>

        Time:
        <input type="text"  name="time"  placeholder="9:00 AM"  required>

        <br><br>

        Food:
        <input type="text" name="food" required>

        <br><br>

        Caretaker Name:
        <input type="text" name="caretakerName" required>

        <br><br>

        <input type="submit" name="add_feeding" value="Add Feeding Information">

    </form>

</fieldset>

<h3>Current Feeding Information</h3>
<table border="1" cellpadding="10" style="margin:auto;">
<tr>
    <th>ID</th><th>Area</th><th>Day</th><th>Time</th><th>Food</th><th>Delete</th>
</tr>
<?php

while($feedingRow = mysqli_fetch_assoc($feedingResult))
{
?>
<tr>
    <td><?php echo $feedingRow["id"]; ?></td>
    <td><?php echo ($feedingRow["area"]); ?></td>
    <td><?php echo ($feedingRow["day"]); ?></td>
    <td><?php echo ($feedingRow["time"]); ?></td>
    <td><?php echo ($feedingRow["food"]); ?></td>
    <td>
        <form method="post" action="dashboard.php#feeding" onsubmit="return confirm('Delete this feeding schedule?');">
            <input type="hidden" name="feedingId" value="<?php echo (int)$feedingRow["id"]; ?>">
            <input type="submit" name="delete_feeding" value="Delete">
        </form>
    </td>
</tr>
<?php } ?>
</table>
<br>

</body>
</html>
