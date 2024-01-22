<?php
include("Connexion.php");

$employeid = isset($_GET['employee-id']) ? $_GET['employee-id'] : null;
$firstname = $_GET['first-name'];
$last_name = $_GET['last-name'];
$email = $_GET['email'];
$department = $_GET['department'];



if ($employeid != null) {
    $query2 = "UPDATE employees SET first_name='$firstname', last_name='$last_name', email='$email', department_id=(SELECT department_id FROM departments WHERE department_name='$department') WHERE employee_id=$employeid";
    mysqli_query($connexion, $query2);
} else {
    $query1 = "INSERT INTO employees (first_name, last_name, email, department_id) VALUES ('$firstname', '$last_name', '$email', (SELECT department_id FROM departments WHERE department_name='$department'))";
    mysqli_query($connexion, $query1);
}

header("Location: Employemanagement.php");
exit();
?>
