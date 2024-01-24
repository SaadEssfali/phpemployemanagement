<?php include("Connexion.php");

//departementprocces.php
$departementid = isset($_GET['departement-id']) ? $_GET['departement-id'] : null;

$department = isset($_GET['department']) ? $_GET['department'] : null;







if ($departementid  != null ) {
    $query2 = "UPDATE departments SET department_name='$department' WHERE department_id=$departementid";
    $query2_success = mysqli_query($connexion, $query2);
}elseif ($department !== null)  {
    $query1 = "INSERT INTO departments(department_name)VALUES ('$department')";
    $query1_success = mysqli_query($connexion, $query1);
  
}
if (isset($_GET['action']) && $_GET['action'] === 'delete') {
    deleteRecordepartement();
}
function deleteRecordepartement(){
    global $connexion;
    $departementid = isset($_GET['id']) ? $_GET['id'] : null;
    if ($departementid !== null) {
        $queryUpdateEmployees = "UPDATE employees SET department_id = null WHERE department_id = $departementid";
        mysqli_query($connexion, $queryUpdateEmployees);
        
       
        $queryDeleteDepartment = "DELETE FROM departments WHERE department_id = $departementid";
        mysqli_query($connexion, $queryDeleteDepartment);
        
     header("Location: departement.php");
        exit();
    }
}
if ($departementid !== null || $query1_success || $query2_success) {
    header("Location: departement.php");
    exit();
}

?>