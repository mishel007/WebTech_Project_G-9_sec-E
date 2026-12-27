<?php
if(!isset($showView))
	{ exit(); }
?>
<!DOCTYPE html>
<head>
    <title>StrayCare Manager</title>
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
<body style="text-align:center;">

    <h1 style="background-color:lightgreen; padding:15px;">Manager Dashboard</h1>
    <?php if($isAdmin) { ?>
        <a href="dashboard.php">Back to Admin Dashboard</a> |
    <?php } ?>
    <a href="home.php">Home</a> |
    <br><br>
    <form method="post">
        <input type="submit" name="logout" value="<?php echo $isAdmin ? 'Back' : 'Logout'; ?>">
    </form>

<h3 id="volunteers">Registered Volunteers</h3>
<p><?php echo ($volunteerMessage); ?></p>

<table style="margin:auto;" border="1" cellpadding="10">

<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Mobile Number</th>
    <th>Area</th>
    <th>Delete</th>
</tr>

<?php



while($row = mysqli_fetch_assoc($result))
{
?>

<tr>
    <td><?php echo $row["id"]; ?></td>
    <td><?php echo ($row["name"]); ?></td>
    <td><?php echo ($row["phone"] ?? "") ?: "-"; ?></td>
    <td><?php echo ($row["area"]); ?></td>
    <td>
        <form action="manager.php" method="post" onsubmit="return confirm('Delete this volunteer?');">
            <input type="hidden" name="volunteerId" value="<?php echo (int)$row["id"]; ?>">
            <input type="submit" name="delete_volunteer" value="Delete">
        </form>
    </td>
</tr>

<?php
}
?>

</table>

<hr>
<h3 id="assign_volunteers">Assign Task for Volunteers</h3>

<p><?php echo ($assignmentMessage); ?></p>

<fieldset>

    <legend>Assignment</legend>

    <form action="manager.php" method="post">

        Report ID:
        <input type="number"
               name="reportId"
               min="1"
               required>

        <br><br>

        Volunteer ID:
        <input type="number"
               name="volunteerId"
               min="1"
               required>

        <br><br>

        Task:
        <select name="task">

            <option value="animal_rescue">
                Animal Rescue
            </option>


            <option value="medical_help">
                Medical Help
            </option>

        </select>

        <br><br>

        <input type="submit"
               name="assign_volunteer"
               value="Assign Volunteer">

    </form>

</fieldset>

<br>

<h3 id="assigned_list">Assigned Task List</h3>
<?php if($deleteMessage != "") { ?>
    <p><?php echo ($deleteMessage); ?></p>
    
<?php } ?>

<table style="margin:auto;" border="1" cellpadding="10">

<tr>
    <th>Report ID</th>
    <th>Volunteer ID</th>
    <th>Task</th>
    <th>Action</th>
</tr>

<?php

if($assignmentResult)
{
    while($row = mysqli_fetch_assoc($assignmentResult))
    {
?>

<tr>
    <td><?php echo $row["reportId"]; ?></td>
    <td><?php echo $row["volunteerId"]; ?></td>
    <td><?php echo ($row["task"]); ?></td>
    <td>
        <form action="manager.php" method="post"
              onsubmit="return confirm('Remove this assignment only?');">
            <input type="hidden" name="reportId" value="<?php echo (int)$row["reportId"]; ?>">
            <input type="hidden" name="volunteerId" value="<?php echo (int)$row["volunteerId"]; ?>">
            <input type="submit" name="delete_assignment" value="Delete">
        </form>
    </td>
</tr>

<?php
    }
}
?>

</table>

</body>
</html>
