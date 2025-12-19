<?php
$cnx=mysqli_connect("localhost","root","","bd5");

$stas = $_POST['stas'];
$clim = $_POST['clim'];



$req0="select nom from station where IdStation='$stas'";
$res0=mysqli_query($cnx,$req0);
$tt=mysqli_fetch_row($res0);

echo("<h1>Station: $tt[0]</h1>");

$req1="select saison,annee,$clim from mesure where IdStation='$stas'";
$res=mysqli_query($cnx,$req1);


echo("<table border=2><tr><th>Saison</th><th>Annee</th><th>$clim</th></tr>");

while ($t=mysqli_fetch_row($res)){
echo ("<tr><td>$t[0]</td><td>$t[1]</td><td>$t[2]</td></tr>");}

echo("</table>");


mysqli_close($cnx)

?>