<?php include("tabledata.php")?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Management</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" integrity="sha384-Zz5nF0X7P5SbqGxZq0QZlPXkvyoAUJw4nHJ/CZaWKNAeOz8SO8NL3i1lktQ61jX1" crossorigin="anonymous">
    <link rel="stylesheet" href="styles/Employemanage.css">
    <link rel="stylesheet" href="styles/employemanage2.css">
   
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
                <li><a href="Employemanagement.php"><i class="fas fa-users"></i><span class="menu-text">Employees</span></a></li>
                <li><a href="departement.php"><i class="fas fa-building"></i><span class="menu-text">Departments</span></a></li>
                <li><a href="salaries.php"><i class="fas fa-money-bill"></i><span class="menu-text">Salaries</span></a></li>
            </ul>
        </div>
        <div class="content">
            <!-- Text boxes above the table -->
            <form id="user-form" action="process.php" method="GET">
    <div class="form-container">
        <div class="label-container">
            <label for="employee-id">Employee ID:</label>
            <input type="text" id="employee-id" name="employee-id" readonly>
        </div>

        <div class="label-container">
            <label for="first-name">First Name:</label>
            <input type="text" id="first-name" name="first-name" placeholder="Enter first name">
        </div>

        <div class="label-container">
            <label for="last-name">Last Name:</label>
            <input type="text" id="last-name" name="last-name" placeholder="Enter last name">
        </div>

        <div class="label-container">
            <label for="email">Email:</label>
            <input type="email" id="email" name="email" placeholder="Enter email">
        </div>
        <div class="label-container">
            <label for="Position">Position:</label>
            <input type="text" id="position" name="position" placeholder="Enter position">
        </div>
        <div class="label-container">
        <label for="department">Departement:</label>
        <select id="department" name="department">
       <?php include("affichagedepart.php");
       affichage();
        ?>
    </select>
        </div>
        
        <!-- Add more input fields for other user information -->

        <div class="button-container">
            <!-- Add a single "Save" button -->
            <button type="submit" id="save-user-btn"><i class="fas fa-save"></i> Save</button>
        </div>
    </div>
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
                        <th>position</th>
                        <th></th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    
                    echo  tabledata();
                    ?>
                </tbody>
            </table>
        </div>
    </div>
  
</body>
</html>
