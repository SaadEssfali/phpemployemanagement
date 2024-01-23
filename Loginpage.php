<?php
include("Connexion.php");

?>
<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="styles/style.css">
<title> CSS Login Screen Tutorial </title>
</head>
<body>
  <body>
    <p id="Title"> Projet EFM  PHP</p>
    <div class="login-page">
      <div class="form">
        <div class="login">
          <div class="login-header">
            <h3>LOGIN</h3>
            <p>Please enter your credentials to login.</p>
          </div>
        </div>
        
        <form class="login-form" action="Login.php" method="POST">
          <input type="text" placeholder="username" name="user"/>
          <input type="password" placeholder="password" name="pass"/>
          <button>login</button>
          
        </form>
      </div>
    </div>
</body>
</body>
</html>