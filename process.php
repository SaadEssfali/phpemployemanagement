<?php
include("Connexion.php");

$employeid = isset($_GET['employee-id']) ? $_GET['employee-id'] : null;
$firstname = $_GET['first-name'];
$last_name = $_GET['last-name'];
$email = $_GET['email'];
$department = $_GET['department'];
$position = $_GET['position'];



$query1_success = false;
$query2_success = false;
 $query3_success = false;
if ($employeid != null) {
    $query2 = "UPDATE employees SET first_name='$firstname', last_name='$last_name', email='$email', department_id='$department',position='$position' WHERE employee_id=$employeid";
    $query2_success = mysqli_query($connexion, $query2);
} else {
    $query1 = "INSERT INTO employees (first_name, last_name, email, department_id,position) VALUES ('$firstname', '$last_name', '$email', '$department','$position')";
    $query1_success = mysqli_query($connexion, $query1);
  
}

function deleteRecord($employeid){
    global $connexion;
    global  $query3_success; 
    $query3 ="DELETE FROM employees WHERE employee_id=$employeid";
     $query3_success = mysqli_query($connexion, $query3);
}
if (isset($_GET['action']) && $_GET['action'] == 'deleteRecord' && isset($_GET['id'])) {
    $employeeIdToDelete = $_GET['id'];

    
    deleteRecord($employeeIdToDelete);
   
}
if ($employeid != null || $query1_success || $query2_success || $query3_success) {
    header("Location: Employemanagement.php");
    exit();
}


?>
