<?php 
include("Connexion.php");

function affichage(){
   
    global $connexion;
    $sql = "SELECT department_name,department_id FROM departments";

    $result = mysqli_query($connexion, $sql);

   
    if (mysqli_num_rows($result) > 0) {
        // Output data of each row
       
        while ($row = mysqli_fetch_assoc($result)) {
            $department_name = $row['department_name'];
            $departmentid=$row['department_id'];
    
            $html = sprintf("<option value='%d'>%s</option>", $departmentid,$department_name);
            
    echo $html;

}
}
}


?>