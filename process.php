<?php
include("Connexion.php");

$employeid = isset($_GET['employee-id']) ? $_GET['employee-id'] : null;
$firstname = $_GET['first-name'];
$last_name = $_GET['last-name'];
$email = $_GET['email'];





if($employeid!=null){
    $query2="UPDATE employees set first_name='$firstname',last_name='$last_name',email='$email' where employee_id=$employeid";
    mysqli_query($connexion, $query2);
}
else{
    $query1 = "INSERT INTO employees(first_name, last_name, email) VALUES ('$firstname', '$last_name', '$email')";
    mysqli_query($connexion, $query1);
}
header("Location: Employemanagement.php?");
exit();
?>
