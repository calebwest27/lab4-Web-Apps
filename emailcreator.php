<!DOCTYPE html>
<html>

<head>
    <title>Generated Student Email</title>
    <link rel="stylesheet" href="styles.css">
</head>

<body>

<h1>Student Admission Email Result</h1>

<?php

// get the values submitted from the form
$firstname = $_POST["firstname"];
$lastname = $_POST["lastname"];
$department = $_POST["department"];

// take the first 4 letters of each name
$first4 = substr($firstname, 0, 4);
$last4 = substr($lastname, 0, 4);

// get the last two digits of the current year
$year = date("y");

// take the first two letters of the department for the code
$deptcode = substr($department, 0, 2);

// generate the email
$email = strtolower($deptcode . "_" . $first4 . $last4 . $year . "@jbu.edu");

// display the email
echo "<p>Generated Student Email: <strong>$email</strong></p>";

?>

</body>
</html>