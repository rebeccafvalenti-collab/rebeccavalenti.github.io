<?php
$arr = [
"zammataro Antonella Zammataro",
"zappala Giuseppe Zappala",
"garozzo Federico Garozzo",
"ascanio Chiara Ascanio",
"piemonte Alessio Piemonte",
"diprimo Daniel Di Primo",
"gravagno Gaia Gravagno",
"lopresti Fabrizio Lo Presti",
"valenti Rebecca Febronia Valenti",
"dibella Sofia Di Bella",
"laferlita Alessia La Ferlita",
"caccamo Mariachiara Caccamo",
"bonelli Gianluca Bonelli",
"licciardello Francesca Licciardello",
"fresta Valentina Fresta",
"amato Chiara Amato",
"brisindi LAURA BRISINDI",
"campanello Luca Campanello",
"caponnetto Caponnetto Giovanni",
"russo Russo Chiara",
"botto Valerio Botto",
"puglisi Puglisi Diletta",
"leanza Giorgia Leanza",
"caruso Michela Caruso",
"damico Marzia D'Amico"];

var_dump($_GET);
echo"<hr>";
echo $_GET["q"];

echo"<ul>";
foreach ($arr AS $key=> $item){
    echo "<li>".$key . ":" . $item. "<li>";
}
echo"<ul>";

foreach($arr AS $k=> $contenuto){
    // es. $k = 0 e $v = "zammataro Antonella Zammataro"
    // Crea un array di stringhe separando con lo spazio
    // es. $stud[0] = "zammataro", "Antonella","Zammataro»
    $stud = explode(" ", $contenuto);  //spezzetta sullo spazio 
    
    // Visualizzo solo gli username
    // (che corrispondono alle cartelle personali) 
    echo $stud[0]."<br>";
    echo "<a href='http://151.97.127.27/".$stud[0]."'>".$stud[0]."</a><br>";
    $username=$stud[0];
    array_shift($stud); //estrae array shift
    $nomecompleto=implode(" ",$stud);
    echo "<a href='http://151.97.127.27/".$username."'>".$nomecompleto."</a><br>";

}


?>
<form method="get">
<!-- action="pagina.php" permetterebbe di inviare il form a un'altra pagina --> 
<div class="form-group">
<label>Filtra:</label>
<input type="text" class="form-control" placeholder="Nome o cognome..." name="q">
<small id="emailHelp" class="form-text text-muted">
Cerca tra le pagine delle studentesse e degli studenti del corso
</small>
</div>
<button type="submit" class="btn btn-primary">Cerca</button>
</form>
