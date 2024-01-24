<?php include("Connexion.php");

//departementprocces.php
$salaryid = $_GET['salary-id'];

$Employenom = $_GET['Employenom'] ;

$date = $_GET['date'] ;

$salaire=$_GET['salaire'];





if ($salaryid  != null ) {
    $query2 = "UPDATE salaries SET salary_amount = $salaire, effective_date = '$date' WHERE salary_id = $salaryid";
    $query2_success = mysqli_query($connexion, $query2);
}elseif ($salaryid !== null)  {
    $query1 = "INSERT INTO salaries (employee_id, salary_amount, effective_date) VALUES ((SELECT employee_id FROM employees WHERE CONCAT(first_name, ' ', last_name) = '$Employenom'), $salaire, '$date')";
    $query1_success = mysqli_query($connexion, $query1);
  
}
if (isset($_GET['action']) && $_GET['action'] === 'delete') {
    deleteRecorsalaire();
}
function deleteRecorsalaire(){
    global $connexion;
    $salaryid = isset($_GET['id']) ? $_GET['id'] : null;
    
    if ($salaryid !== null) {
        $queryDELETE = "DELETE from salaries where salary_id= $salaryid ";
        mysqli_query($connexion, $queryDELETE );
        
       
       
        
     header("Location: salaries.php");
        exit();
    }
}
if ($departementid !== null || $query1_success || $query2_success) {
    header("Location: salaries.php");
    exit();
}

?>