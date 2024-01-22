<?php
include("Connexion.php");

if (isset($_POST["user"], $_POST["pass"])) {
    $username = $_POST["user"];
    $password = $_POST["pass"];

    $query = "SELECT * FROM admins WHERE username = ? AND password = ?";
    $stmt = mysqli_prepare($connexion, $query);
    mysqli_stmt_bind_param($stmt, "ss", $username, $password);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    $count = mysqli_num_rows($result);

    if ($count == 1) {
        session_start();
        $_SESSION['username'] = $username;
        header("Location: main.php");
        exit();
      
    } 
    else {
        echo '<script>
            window.location.href="Loginpage.php";
            alert("Incorrect username or password");
            </script>';
    }

    mysqli_stmt_close($stmt);

    mysqli_close($connexion);
}
?>
