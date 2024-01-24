<?php include("dashboard_functions.php");?>
<<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Management Dashboard</title>
    <link rel="stylesheet" href="styles/styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" integrity="sha384-Zz5nF0X7P5SbqGxZq0QZlPXkvyoAUJw4nHJ/CZaWKNAeOz8SO8NL3i1lktQ61jX1" crossorigin="anonymous">
    

</head>
<body>

<input type="checkbox" id="menu-toggle" class="menu-toggle">
<div class="container">
<<div class="sidebar">
    <h2 id="sidebar-heading">Employee Management</h2>
    <label for="menu-toggle" class="toggle-btn"><i class="fas fa-bars"></i></label>
    <input type="checkbox" id="menu-toggle" class="menu-toggle">
    <ul>
        <li><a href="?"><i class="fas fa-home"></i><span class="menu-text">Dashboard</span></a></li>
        <li><a href="Employemanagement.php"><i class="fas fa-users"></i><span class="menu-text">Employees</span></a></li>
        <li><a href="departement.php"><i class="fas fa-building"></i><span class="menu-text">Departments</span></a></li>
        <li><a href="salaries.php"><i class="fas fa-money-bill"></i><span class="menu-text">Salaries</span></a></li>
    </ul>
</div>







    <div class="content">
        
    <div class="dashboard-box" style="background-color: #3498db;">
    <i class="fas fa-users fa-3x"></i>
    <h3>Total Employees</h3>
    <p><?php echo getTotalEmployees(); ?></p>
</div>

<div class="dashboard-box" style="background-color: #e74c3c;">
    <i class="fas fa-building fa-3x"></i>
    <h3>Total Departments</h3>
    <p><?php echo getTotalDepartments(); ?></p>
</div>

<div class="dashboard-box" style="background-color: #2ecc71;">
    <i class="fas fa-money-bill-wave fa-3x"></i>
    <h3>Total Salaries</h3>
    <p><?php  echo getTotalSalaries()."$"; ?></p>
</div>

</div>

</body>
</html>

