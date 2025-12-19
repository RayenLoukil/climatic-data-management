<?php
$id=$_POST['id'];
$clim1=$_POST['clim1'];
$clim2=$_POST['clim2'];

$cnx=mysqli_connect("localhost","root","","bd5");

$req1="select idstation from mesure where idstation='$id'";
$res=mysqli_query($cnx,$req1);
if (mysqli_num_rows($res)==0)
die("<h1>Id station non enregistrées</h1>");

$req2="select annee from mesure where idstation='$id' ";
$res=mysqli_query($cnx,$req2);

$currdate= date("Y");
$rows=mysqli_num_rows($res);

$t=mysqli_fetch_row($res);
$i=0;
while($t[0]!=$currdate && $i<$rows){
$i=$i+1;
$t=mysqli_fetch_row($res);}


if ($i==$rows)
die("<h1>Aucune mesure enregistrée pour cette station</h1>");

$req3="select avg(temperature),avg(pluie) from mesure where annee=$currdate and Idstation=$id";
$res1=mysqli_query($cnx,$req3);

if(isset($clim1) == false and isset($clim2) == false)
die("<h1>Pas donneé climatique a affichée</h1>");


if (!isset($clim1)) {
    echo("<table border=2> <tr><th>Moyenne Pluie</th></tr> ");

    




}
    elseif (!isset($clim2)){
        echo("<table border=2><tr><th>Moyenne Temperature</th></tr> ");

        





}
    else{
        echo("<table border=2><tr><th>Moyenne Temperature</th><th>Moyenne Pluie</th></tr> ");

        


    };

    if (!isset($clim1)) {
    
        while($t1=mysqli_fetch_row($res1))
        echo("<tr><td>$t1[1]</td></tr>");
    
    
    
    
    }
        elseif (!isset($clim2)){
    
            while($t1=mysqli_fetch_row($res1))
            echo("<tr><td>$t1[0]</td></tr>");
    
    
    
    
    
    }
        else{
    
            while($t1=mysqli_fetch_row($res1))
            echo("<tr><td>$t1[0]</td><td>$t1[1]</td></tr>");
    
    
        }

echo("</table>");

mysqli_close($cnx);
?>