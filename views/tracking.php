<?php
if(!isset($showView)) { exit(); }
?>
<!DOCTYPE html>
<html>
<head>
    <title>Rescue Tracking</title>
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

    <a href="home.php">Home</a> 

</div>

<br>

<h1>Rescue Tracking</h1>
<hr>

<form method="post">

    Report ID:
    <input type="number" name="id" min="1" required>

    <input type="submit" name="search" value="Search">

</form>

<p><?php echo $message; ?></p>

<?php
if($row != null)
{
?>

    <h3>Report Details</h3>

    <p>Report ID: <?php echo $row["id"]; ?></p>

    <p>Animal: <?php echo $row["animalType"]; ?></p>

    <p>Condition: <?php echo $row["animalCondition"]; ?></p>

    <p>Area: <?php echo ($row["area"]); ?></p>

    <p>Status: <b><?php echo $row["status"]; ?></b></p>

<?php
}
?>

</body>
</html>
