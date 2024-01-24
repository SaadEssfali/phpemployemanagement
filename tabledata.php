<?php include("Connexion.php");
        include("process.php");
        include("departementprocess.php");
                    // Assuming you already have a valid database connection

                    // SQL query to retrieve employee data

                    function tabledata(){
                        global $connexion;
                        $sql = "SELECT employee_id, email, first_name, last_name, department_name, d.department_id, position FROM employees e LEFT JOIN departments d ON e.department_id=d.department_id";
                        $result = mysqli_query($connexion, $sql);
                        
                        if (mysqli_num_rows($result) > 0) {
                            // Output data of each row
                            while ($row = mysqli_fetch_assoc($result)) {
                                $employeeId = $row['employee_id'];
                                $firstName = $row['first_name'];
                                $lastName = $row['last_name'];
                                $email = $row['email'];
                                $departmentName = isset($row['department_name']) ? $row['department_name'] : 'N/A';
                                $positionName = isset($row['position']) ? $row['position'] : 'N/A';
                                $departmentId = $row['department_id'];
                        
                                $html = sprintf("<tr>
                                    <td>%s</td>
                                    <td>%s</td>
                                    <td>%s</td>
                                    <td>%s</td>
                                    <td>%s</td>
                                    <td>%s</td>
                                    <td><button onclick=\"modifyForm(%d, '%s', '%s', '%s', '%d', '%s')\" style='background-color: green; color: white; padding: 5px 10px; border: none; cursor: pointer; border-radius: 4px;'>Modify</button></td>
                                    <td><a href=\"process.php?action=deleteRecordepartementt&id=%s\" style='background-color: red; color: white; padding: 5px 10px; text-decoration: none; border-radius: 4px;'>Supprimer</a></td>
                                </tr>",
                                    $employeeId, $firstName, $lastName, $email,
                                    $departmentName, $positionName,
                                    $employeeId, $firstName, $lastName, $email, $departmentId, $positionName, $employeeId);
                        
                                echo $html;
                            }
                    }
                    else {
                        echo "<tr><td colspan='5'>No data found</td></tr>";
                    }

                    // Close the database connection
                    mysqli_close($connexion);}
                    
                    
                    function tabledata1(){
                        global $connexion;
                        $sql = "SELECT  department_name, department_id FROM  departments ";
                        $result = mysqli_query($connexion, $sql);
                        
                        if (mysqli_num_rows($result) > 0) {
                            // Output data of each row
                            while ($row = mysqli_fetch_assoc($result)) {
                              
                                $departmentName = isset($row['department_name']) ? $row['department_name'] : 'N/A';
                               
                                $departmentId = $row['department_id'];
                        
                                $html = sprintf("<tr>
                                    <td>%s</td>
                                    <td>%s</td>
                                    <td><button onclick=\"modifyForm2(%d, '%s')\"  style='background-color: green; color: white; padding: 5px 10px; border: none; cursor: pointer; border-radius: 4px;'>Modify</button></td>
                                    <td><a href=\"departementprocess.php?action=delete&id=%s\" style='background-color: red; color: white; padding: 5px 10px; text-decoration: none; border-radius: 4px;'>Supprimer</a></td>
                                </tr>",
                               $departmentId, $departmentName,$departmentId, $departmentName,$departmentId);
                        
                                echo $html;
                            }
                    }
                    else {
                        echo "<tr><td colspan='5'>No data found</td></tr>";
                    }

                    // Close the database connection
                    mysqli_close($connexion);}


                    function tabledata2() {
                        global $connexion;
                        $sql = "SELECT salary_id, CONCAT(first_name, ' ', last_name) AS Nom, salary_amount, effective_date FROM salaries s INNER JOIN employees e ON s.employee_id=e.employee_id";
                        $result = mysqli_query($connexion, $sql);
                    
                        if (mysqli_num_rows($result) > 0) {
                            // Output data of each row
                            while ($row = mysqli_fetch_assoc($result)) {
                                $Name = $row['Nom'];
                                $salaryid = $row['salary_id'];
                                $salaire = $row['salary_amount'];
                                $date = $row['effective_date'];
                    
                                $html = sprintf("<tr>
                                                    <td>%s</td>
                                                    <td>%s</td>
                                                    <td>%s</td>
                                                    <td>%s</td>
                                                    <td><button onclick=\"modifyForm3(%d,'%s',%d,'%s')\"  style='background-color: green; color: white; padding: 5px 10px; border: none; cursor: pointer; border-radius: 4px;'>Modify</button></td>
                                                    <td><a href=\"salarieprocess.php?action=delete&id=%s\" style='background-color: red; color: white; padding: 5px 10px; text-decoration: none; border-radius: 4px;'>Supprimer</a></td>
                                                </tr>",
                                                $salaryid, $Name, $salaire, $date, $salaryid, $Name, $salaire, $date, $salaryid);
                    
                                echo $html;
                            }
                        } else {
                            echo "<tr><td colspan='5'>No data found</td></tr>";
                        }
                    
                        // Close the database connection
                        mysqli_close($connexion);
                    }
                    
                    
                    ?>