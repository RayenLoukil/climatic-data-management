<?php

$stas = $_POST['stas'];
$sais = $_POST['sais'];
$ann = $_POST['ann'];
$temp = $_POST['temp'];
$plui = $_POST['plui'];


$cnx = mysqli_connect("localhost","root","","bd5");

$req1 = "select * from mesure where Idstation='$stas' and Saison='$sais' and Annee='$ann'";

$res= mysqli_query($cnx,$req1);

if (mysqli_num_rows($res)>0)
die("<h1>Mesures déjà enregistrées");





$req2 = "insert into mesure values ('$stas','$ann','$sais','$temp','$plui')";
mysqli_query($cnx,$req2);

if (mysqli_affected_rows($cnx)<1)
echo("<h1>Ajout echouée");
else
echo("<h1>Ajout effectuée avec succès");

mysqli_close($cnx);
?>