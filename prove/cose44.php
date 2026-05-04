<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Offcanvas Paesi e Città</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        .offcanvas-backdrop {
            display: none;
        }
        .offcanvas {
            position: fixed;
            top: 0;
            bottom: 0;
            right: 0;
            width: 300px;
            background-color: #f8f9fa;
            padding: 1rem;
            box-shadow: -2px 0 5px rgba(0, 0, 0, 0.1);
            transform: translateX(100%);
            transition: transform 0.3s ease-in-out;
        }
        .offcanvas.show {
            transform: translateX(0);
        }
    </style>
</head>
<body>

<!-- Pulsante per aprire l'offcanvas -->
<button class="btn btn-primary" onclick="toggleOffcanvas()">Apri Offcanvas</button>

<!-- Offcanvas -->
<div class="offcanvas" id="offcanvasExample">
    <h5 class="offcanvas-title">Paesi e Città</h5>
    <button type="button" class="close" aria-label="Close" onclick="toggleOffcanvas()">
        <span aria-hidden="true">&times;</span>
    </button>
    <div class="offcanvas-body">
        <ul class="list-unstyled">
            <?php
            $paesi = [
                "Poland" => ["Warsarw", "Krakow","Lodz","Sopot","Gdanks","Aushwitz","Pozana"],
                "Italy" => ["Taormina", "Milan","Venice","Turin","Florence","Pisa","Livorno","Palermo","Catania","Ragusa Ibla","Aeolian Islands"],
                "Spain" =>["Madrid","Valencia","San Sebastian"],
                "Estonia" =>["Tallin","Tartu"],
                "Finland" =>["Helsinki"],
                "Germany"=>["Berlin"],
                "Croatia"=>["Zagreb","Pletvice"],
                "Albania"=>["Tirana"],
                "Greece"=>["Crete"],
                "USA"=>["New York","Philadelphia","Baltimore","Washington"]
                

            ];

            foreach ($paesi as $paese => $citta) {
                echo "<li><strong>$paese</strong><ul>";
                foreach ($citta as $c) {
                    $href = strtolower($c) . ".html";
                    echo "<li><a href=\"$href\">$c</a></li>";
                }
                echo "</ul></li>";
            }
            ?>
        </ul>
    </div>
</div>

<script>
function toggleOffcanvas() {
    var offcanvas = document.getElementById('offcanvasExample');
    offcanvas.classList.toggle('show');
}
</script>

<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
