<?php 
include("Connexion.php");

function affichage(){
   
    global $connexion;
    $sql = "SELECT department_name FROM departments";

    $result = mysqli_query($connexion, $sql);

   
    if (mysqli_num_rows($result) > 0) {
        // Output data of each row
        $i=1;
        while ($row = mysqli_fetch_assoc($result)) {
            $department_name = $row['department_name'];
    
            $html = sprintf("<option value='%s'>%s</option>", $department_name,$department_name);
    echo $html;

}
}
}


?>