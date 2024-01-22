<?php include("Connexion.php");
                    // Assuming you already have a valid database connection

                    // SQL query to retrieve employee data

                    function tabledata(){
                        global $connexion;
                    $sql = "select employee_id,email,first_name,last_name,department_name,position_name from employees e inner join departments d on e.department_id=d.department_id inner join positions p on e.position_id=p.position_id
                    ";
                    $result = mysqli_query($connexion, $sql);

                   
                    if (mysqli_num_rows($result) > 0) {
                        // Output data of each row
                        while ($row = mysqli_fetch_assoc($result)) {
                            $employeeId = $row['employee_id'];
                            $firstName = $row['first_name'];
                            $lastName = $row['last_name'];
                            $email = $row['email'];
                    
                            $html = sprintf("<tr>
                                                <td>%s</td>
                                                <td>%s</td>
                                                <td>%s</td>
                                                <td>%s</td>
                                                <td>%s</td>
                                                <td>%s</td>
                                                <td><button onclick=\"modifyForm('%s','%s','%s','%s')\">Modify</button></td>
                                                <td><button style='background-color: red;'>Supprimer</button></td>
                                            </tr>",
                                            $employeeId, $firstName, $lastName, $email,
                                            $row['department_name'], $row['position_name'],
                                            $employeeId, $firstName, $lastName, $email);
                    
                            echo $html;
                        }
                    }
                    else {
                        echo "<tr><td colspan='5'>No data found</td></tr>";
                    }

                    // Close the database connection
                    mysqli_close($connexion);} ?>