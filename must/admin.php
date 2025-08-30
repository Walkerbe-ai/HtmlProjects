
<?php

require "connect.php";
session_start();

$sql = mysqli_query($con, 'SELECT * FROM `Application`');
echo "<h2>Заявки:</h2>";

echo "<table border='1'>
<tr>
<th>IdUser</th>
<th>Surname</th>
<th>Name</th>
<th>Patronymic</th>
<th>Email</th>
<th>IdCourse</th>
</tr>";

while ($row = mysqli_fetch_assoc($sql)) {
    echo "<tr>";
    echo "<td>" . $row['IdUser'] . "</td>";
    echo "<td>" . $row['Surname'] . "</td>";
    echo "<td>" . $row['Name'] . "</td>";
    echo "<td>" . $row['Patronymic'] . "</td>";
    echo "<td>" . $row['Email'] . "</td>";
    echo "<td>" . $row['IdCourse'] . "</td>";
    echo "</tr>";
}

echo "</table>";

mysqli_close($con);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Page</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<input type='submit'  value='Назад' onclick="location.href='index.php'" id="btn">
</body>
</html>