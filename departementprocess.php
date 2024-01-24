<?php include("Connexion.php");

$departementid = isset($_GET['departement-id']) ? $_GET['departement-id'] : null;

$department = $_GET['department'];






if ($departementid  != null) {
    $query2 = "UPDATE departments SET department_name='$department' WHERE department_id=$departementid";
    $query2_success = mysqli_query($connexion, $query2);
} else {
    $query1 = "INSERT INTO departments(department_name)VALUES ('$department')";
    $query1_success = mysqli_query($connexion, $query1);
  
}


        header("Location: departement.php");
        exit();


?>