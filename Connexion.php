<?php
$serveur = "host.docker.internal";
$utilisateur = "root";
$motDePasse = "1958";
$baseDeDonnees = "Employemanage";
$port = 3306;

$connexion = mysqli_connect($serveur, $utilisateur, $motDePasse, $baseDeDonnees, $port);

if (!$connexion) {
    die("La connexion a échoué : " . mysqli_connect_error());
} else {
  //  echo "Connexion réussie! a " . $baseDeDonnees;
}


?>
