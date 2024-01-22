<?php include("Connexion.php");
                    // Assuming you already have a valid database connection

                    // SQL query to retrieve employee data

                    function tabledata(){
                        global $connexion;
                    $sql = "SELECT employee_id, email, first_name, last_name, department_name, position_name FROM employees e LEFT JOIN departments d ON e.department_id=d.department_id LEFT JOIN positions p ON e.position_id=p.position_id";

                    $result = mysqli_query($connexion, $sql);

                   
                    if (mysqli_num_rows($result) > 0) {
                        // Output data of each row
                        while ($row = mysqli_fetch_assoc($result)) {
                            $employeeId = $row['employee_id'];
                            $firstName = $row['first_name'];
                            $lastName = $row['last_name'];
                            $email = $row['email'];
                            $departmentName = isset($row['department_name']) ?$row['department_name']: 'N/A'; 
                            $positionName = isset($row['position_name']) ?$row['position_name']: 'N/A';
                    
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
                                            $departmentName, $positionName,
                                            $employeeId, $firstName, $lastName, $email);
                    
                            echo $html;
                        }
                    }
                    else {
                        echo "<tr><td colspan='5'>No data found</td></tr>";
                    }

                    // Close the database connection
                    mysqli_close($connexion);} ?>