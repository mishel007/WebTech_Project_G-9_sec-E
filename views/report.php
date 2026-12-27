<?php
if(!isset($showView)) { exit(); }
?>
<!DOCTYPE html>
<head>
    <title>Animal Report</title>
    <style>
        body { margin: 0; background: #f5f8f5; font: 15px Arial, sans-serif; color: #203b2a; }
        .header { background: lightgreen; padding: 15px 22px; font-size: 19px; }
        .card { max-width: 430px; margin: 22px auto; padding: 22px; background: white; border: 1px solid #d8e4da; border-radius: 8px; }
        h1 { font-size: 24px; margin: 0 0 18px; }
        select, input[type=text], input[type=number] {
            width: 100%; box-sizing: border-box; padding: 8px;
            margin: 5px 0 14px; border: 1px solid #afbeb3; border-radius: 4px;
        }
        button, input[type=submit] { padding: 10px 16px; border: 0; border-radius: 4px; cursor: pointer; }
        input[type=submit] { background: #227344; color: white; }
        button { background: #e6eee8; color: #203b2a; margin-left: 5px; }
    </style>
</head>
<body>

<div class="header"><b>StrayCare</b></div>

<div class="card">
<h1>Animal Report Form</h1>


<p><?php echo $message; ?></p>
<form method="post">

    <label for="animalType">Animal Type</label>
    <select id="animalType" name="animalType">
        <option value="cow">Cow</option>
        <option value="goat">Goat</option>
        <option value="sheep">Sheep</option>
        <option value="horse">Horse</option>
        <option value="buffalo">Buffalo</option>
        <option value="other">Other</option>
    </select>

    <label for="otherAnimalType">Other Animal Name (if Other)</label>
    <input type="text" id="otherAnimalType" name="otherAnimalType">

    <label for="animalCount">Number of Animals</label>
    <input type="number" id="animalCount" name="animalCount" min="1" required>

    <label for="animalCondition">Animal Condition</label>
    <select id="animalCondition" name="animalCondition">
        <option value="injured">Injured</option>
        <option value="sick">Sick</option>
        <option value="hungry">Hungry</option>
    </select>

    <label for="area">Area</label>
    <input type="text" id="area" name="area" required>

    <label><input type="checkbox" name="isEmergency" value="1"> Emergency</label>

    <br><br>

    <input type="submit" name="submit" value="Submit Report">
    <button type="submit" form="back">Back</button>

</form>

<form id="back" action="home.php" method="get"></form>
</div>
</body>
</html>