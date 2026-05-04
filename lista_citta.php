 <!DOCTYPE html>
 <html lang="en">
 <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista citta</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css"> <!-- css header-->

    <style>
        .button-offcanvas {/*countries*/
    position: absolute;
    right: 0;/*posizionamento a destra*/
    top: 15px;
    margin-right: 10px;
    border-radius: 25px;
    color: white;
    font-weight: bold;
    background-color: #ff2e2e;
    border: 2px solid #ff2e2e;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.3);
    padding: 10px;
}


/*inizialmente nascosto e non influenza il layout della pagina*/
.offcanvas-backdrop {
    display: none;
}

.offcanvas {
    /*lista citta*/
    position: fixed;
    /*non è condizionato dallo scrool*/
    top: 0;
    bottom: 0;
    right: 0;
    width: 200px;
    background-color: #f8f9fa;
    padding: 1rem;
    box-shadow: -2px 0 5px rgba(0, 0, 0, 0.1);
    display: none;
    overflow-y: auto;
}

.offcanvas.show {
    display: block;
    right: 0;
    z-index: 9999;

}

.offcanvas-body {
    padding: 20px;
    background-color: #f8f9fa;
}

.offcanvas-body ul {
    list-style-type: none;
    /*leva i punti delle righe*/
    padding-left: 0;
    /*rimuove lo spazio a sinistra*/
}

.offcanvas-body li {
    margin-bottom: 5px;
    /*spazio sotto ogni elemento*/
}

.offcanvas-body strong {
    color: #ff2e2e;
    display: block;
    margin-bottom: 3px;
}

.offcanvas-body ul ul {
    margin-top: 0;
    padding-left: 15px;
}

.offcanvas-body ul ul li {
    margin-bottom: 3px;
}

.offcanvas-body a {
    color: #007bff;
    text-decoration: none;
}

.offcanvas-body a:hover {
    color: #0056b3;
}

.offcanvas-title {
    font-size: larger;
    color: #ff2e2e;
    font-weight: bold;
}
    </style>
 </head>
 <body>
    <button class="button-offcanvas onclick="toggleOffcanvas()">Countries</button>

        <!-- Offcanvas -->
        <div class="offcanvas" id="offcanvasExample">
            <button type="button" class="close" aria-label="Close" onclick="toggleOffcanvas()">
                <span aria-hidden="true">&times;</span>
            </button>
            <h5 class="offcanvas-title">Countries</h5>
            
            <div class="offcanvas-body">
                <ul class="list-unstyled">
                    <!-- costuisco un array chiave-valore paesi-città -->
                    <?php
                    $paesi = [
                        "Poland" => ["Warsaw", "Krakow", "Lodz", "Sopot", "Gdanks", "Auschwitz"],
                        "USA" => ["NewYork", "Philadelphia", "Baltimore", "Washington"],
                        "Spain" => ["Madrid", "Valencia"],
                        "Estonia" => ["Tallin"],
                        "Finland" => ["Helsinki"],
                        "Germany" => ["Berlin"],
                        "Croatia" => ["Zagreb", "Pletvice"],
                        "Albania" => ["Tirana"],
                        "Greece" => ["Crete"],
                        "Italy" => ["Aeolian", "Milan", "Venice","Pantalica", "Turin", "Florence", "Livorno", "Palermo","Lucca"]
                    ];
                    // per ogni paese creo un elemento li che contiene il nome del Paese
                    foreach ($paesi as $paese => $citta) {
                        echo "<li><strong>$paese</strong><ul>";
                        //per ogni città creo un link con il nome della citta in minusco.html
                        foreach ($citta as $c) {
                            $href = strtolower($c) . ".html";
                            echo "<li><a href=\"$href\">$c</a> - $href</li>"; //mostra il link della pagina
                        }
                        echo "</ul></li>";
                    }
                    ?>
                </ul>
            </div>
        </div>
<body>
    
</body>
</html>