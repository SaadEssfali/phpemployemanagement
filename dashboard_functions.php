<?php

include("Connexion.php");
session_start();
function getTotalEmployees() {
    global $connexion;
    $query = "SELECT COUNT(*) AS total FROM employees;";
    $resultats= mysqli_query($connexion,$query);
    $row = mysqli_fetch_assoc($resultats);
    
    return $row['total'];
}

function getTotalDepartments() {
    global $connexion;
    $query = "SELECT COUNT(*) AS total FROM departments;";
    $resultats= mysqli_query($connexion,$query);
    $row = mysqli_fetch_assoc($resultats);
    
    return $row['total'];
}

function getTotalSalaries() {
    global $connexion;
    $query = "SELECT SUM(salary_amount) as total FROM salaries;";
    $resultats= mysqli_query($connexion,$query);
    $row = mysqli_fetch_assoc($resultats);
    
    return $row['total'];
}

function admins(){
    return $_SESSION['username'];
}
?>
