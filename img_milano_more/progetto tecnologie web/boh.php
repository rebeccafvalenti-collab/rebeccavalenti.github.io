<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>prove php</title>
</head>
<body>
    <?php
    echo "ciao mondo, eco=print";
    echo "<h1>";
    echo" <hr>";
    $nome="reb";
    $cognome="valenti";
    $msg="benvenuto ". $nome." ". $cognome."!"; /* i punti sono per concatenare*/
    echo $msg;

    $vero=true;
    $falso=false;
    $link1='<a href="#">link</a>';

    $stringa="ciao mondo";
    var_dump($stringa);

    // stringa doppia e singole per tutto"<a heref='#'"

    $str="buongiorno";
    echo $str[0]."\r\n";
    echo $str[1]."\r\n";
    $str[0]="c"; 
    echo $str;

    $str1="ciao mondo";
    echo "stringa intera:".$str1;
    echo "substr da 0 a 1".substr($str1,0,1)."<br>";
    echo "substr da 0 a 2".substr($str1,0,2)."<br>";
    echo "substr da -2 a 5".substr($str1,-2,5)."<br>";

    $stringgg="ciao a tutti/e";
    echo strpos($stringgg,"ciao"); 
    echo "<br>\r\n";

    if ($stringgg=="ciao a tutti/e"){
        echo "vero!-ok!"; /*per andare a capo*/
    } else{
        echo "falso-no!";
    }
    echo "<br>\r\n"; /*per andare a capo*/

    if (true) echo"ciao";
    echo "<br>\r\n"; 
    echo "<br>\r\n";

    $str22="<ul><li>rosso<li>giallo</li><li>verde</li></ul>";
    $str22=str_replace("<ul>","<ol>",$str22);
    $str22=str_replace("</ul>","</ol>",$str22);
    echo $str22;
    


    ?>
</body>
</html>