<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Management</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" integrity="sha384-Zz5nF0X7P5SbqGxZq0QZlPXkvyoAUJw4nHJ/CZaWKNAeOz8SO8NL3i1lktQ61jX1" crossorigin="anonymous">
    <link rel="stylesheet" href="Employemanage.css">
</head>
<body>
    <input type="checkbox" id="menu-toggle" class="menu-toggle">
    <div class="container">
        <div class="sidebar">
            <h2 id="sidebar-heading">Employee Management</h2>
            <label for="menu-toggle" class="toggle-btn"><i class="fas fa-bars"></i></label>
            <input type="checkbox" id="menu-toggle" class="menu-toggle">
            <ul>
                <li><a href="main.php"><i class="fas fa-home"></i><span class="menu-text">Dashboard</span></a></li>
                <li><a href="#"><i class="fas fa-users"></i><span class="menu-text">Employees</span></a></li>
                <li><a href="#"><i class="fas fa-building"></i><span class="menu-text">Departments</span></a></li>
                <li><a href="#"><i class="fas fa-money-bill"></i><span class="menu-text">Salaries</span></a></li>
            </ul>
        </div>
        <div class="content">
            <!-- Text boxes above the table -->
            <form id="user-form">
            <label for="employee-id">Employee ID:</label>
            <input type="text" id="employee-id" name="employee-id" readonly>

            <label for="first-name">First Name:</label>
            <input type="text" id="first-name" name="first-name" placeholder="Enter first name">

            <label for="last-name">Last Name:</label>
            <input type="text" id="last-name" name="last-name" placeholder="Enter last name">

            <label for="email">Email:</label>
            <input type="email" id="email" name="email" placeholder="Enter email">

            <!-- Add more input fields for other user information -->

            <!-- Add a single "Save" button -->
            <button type="button" id="save-user-btn">Save</button>
        </form>
        <script src="scripts.js"></script>
            <!-- Table to display employee data -->
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>first_name</th>
                        <th>last_name</th>
                        <th>email</th>
                        <th>department_id</th>
                        <th>position_id</th>
                        <th></th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    include("Connexion.php");
                    // Assuming you already have a valid database connection

                    // SQL query to retrieve employee data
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
                    mysqli_close($connexion);
                    ?>
                </tbody>
            </table>
        </div>
    </div>
  
</body>
</html>
