<?php
include("Connexion.php");

if (isset($_POST["user"], $_POST["pass"])) {
    $username = $_POST["user"];
    $password = $_POST["pass"];
    $query = "SELECT * FROM admins WHERE username = ? AND password = ?";
    $stmt = mysqli_prepare($connexion, $query);
    mysqli_stmt_bind_param($stmt, "ss", $username, $password);
    $resultat = mysqli_stmt_execute($stmt);

    if (mysqli_num_rows($resultat) == 1) {
        echo "login 1";
    } else {
        echo '<script>
            window.location.href="Loginpage.php";
            alert("Incorrect username ou mot de passe");
            </script>';
    }}

?>