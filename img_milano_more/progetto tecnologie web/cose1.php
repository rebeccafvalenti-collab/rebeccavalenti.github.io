<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Il Mio Blog</title>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" />

    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" type="text/css" href="blogdef.css"> 

</head>

<body>
    <header>
        <h1>Welcome to my Blog</h1>
        <div class="burger" onclick="toggleMenu()">
            <div></div>
            <div></div>
            <div></div>
        </div>
        <nav class="navbar">
            <a href="#about-me" data-modal="about-me-modal">My education</a>
            <a href="#cards" data-modal="cards-modal"> My Experiences Abroad</a>
            <a href="#skills" data-modal="skills-modal"> My Skills</a>
            <a href="#contact" data-modal="contact-modal">My Contacts</a>
        </nav>

        <!-- Pulsante per aprire l'offcanvas -->
        <button class="button-offcanvas" onclick="toggleOffcanvas()">Countries</button>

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
                        "Poland" => ["Warsaw", "Krakow", "Lodz", "Sopot", "Gdanks", "Auschwitz", "Poznan"],
                        "USA" => ["NewYork", "Philadelphia", "Baltimore", "Washington"],
                        "Spain" => ["Madrid", "Valencia"],
                        "Estonia" => ["Tallin"],
                        "Finland" => ["Helsinki"],
                        "Germany" => ["Berlin"],
                        "Croatia" => ["Zagreb", "Pletvice"],
                        "Albania" => ["Tirana"],
                        "Greece" => ["Crete"],
                        "Italy" => ["Taormina", "Milan", "Venice", "Turin", "Florence", "Pisa", "Livorno", "Palermo", "Catania","Aeolian"]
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
    </header>

    <!-- Modal per la sezione "Chi Sono" -->
    <div id="about-me-modal" class="modal">
        <div class="modal-content">
            <h2>My education</h2>
            <div>Ciao! Mi chiamo [Il Tuo Nome] e questo è il mio blog personale dove condivido i miei pensieri,
                esperienze e passioni. Spero che troverai qualcosa di interessante qui!</div><br>
            <br>
            <div>Lorem ipsum dolor, sit amet consectetur adipisicing elit. Nemo voluptatibus maxime minus. Quis officiis
                saepe rem suscipit! Consectetur voluptatum porro tenetur, deleniti eius impedit? Excepturi assumenda
                iusto cupiditate facilis blanditiis?</div>
            <button class="close-modal">&#x2715;</button>
        </div>

    </div>

    <!-- Modal per la sezione "Esperienze" -->
    <div id="cards-modal" class="modal">
        <div class="modal-content">
            <h2>My Experiences Abroad</h2>
            <div class="cards">
                <div class="card">
                    <h3>Erasmus 2022</h3>
                    <p>I studied at University of Warsaw in Poland for 6 months</p>
                </div>
                <div class="card">
                    <h3>Erasmus 2018</h3>
                    <p>I spent a couples of weeks in Tallin in Estonia at MTÜ Kool 21.sajandil</p>
                </div>
                <div class="card">
                    <h3>Study trip</h3>
                    <p>I studied a couples of weeks in United State of America at William Paterson University of New
                        Jersey </p>
                </div>
                <!-- Altri card -->
            </div>
            <button class="close-modal">&#x2715;</button>
        </div>
    </div>

    <!-- Modal per la sezione "Competenze" -->
    <div id="skills-modal" class="modal">
        <div class="modal-content">
            <h2>Digital skills</h2>
            <div class="skills">
                <div class="skill-bar">
                    <span style="--skill-level: 90%;">Html</span>
                </div>
                <!-- Altri skill-bar -->
                <div class="skill-bar">
                    <span style="--skill-level: 60%;">Python</span>
                </div>
                <div class="skill-bar">
                    <span style="--skill-level: 90%;">Css</span>
                </div>
                <div class="skill-bar">
                    <span style="--skill-level: 40%;">Javascript</span>
                </div>
                <div class="skill-bar">
                    <span style="--skill-level: 90%;">Xml-Tei</span>
                </div>
                <div class="skill-bar">
                    <span style="--skill-level: 70%;">Php</span>
                </div>
                <div class="skill-bar">
                    <span style="--skill-level: 0%;"></span>
                </div>
            </div>
            <h2>language skilles</h2>
            <div class="languages">
                <div class="language-bar">
                    <span style="--skill-level: 100%;">Italian</span>
                </div>
                <div class="language-bar">
                    <span style="--skill-level: 60%;">汉语</span>
                </div>
                <div class="language-bar">
                    <span style="--skill-level: 60%;">اللغة العربية</span>
                </div>
                <div class="language-bar">
                    <span style="--skill-level: 30%;">Polish</span>
                </div>
                <div class="language-bar">
                    <span style="--skill-level: 30%;">Spanish</span>
                </div>

            </div>
            <button class="close-modal">&#x2715;</button>
        </div>
    </div>


    <!-- Modal per la sezione "Contatti" -->
    <div id="contact-modal" class="modal">
        <div class="modal-content">
            <h2>Contacts</h2>
            <p>Puoi contattarmi via email a: <a href="mailto:rebeccafebroniavalenti@gmail.com">rebeccafebroniavalenti@gmail.com</a></p>
            <button class="close-modal">&#x2715;</button>
        </div>
    </div>

    <div class="contenitore_map">
        <div id="map"></div>
    </div>




    <footer>
        <p>&copy; 2024 [Il Tuo Nome]. Tutti i diritti riservati.</p>
    </footer>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>

    <script>
        function toggleMenu() {
            //seleziono i tag e li rendo attivi
            const burger = document.querySelector('.burger');
            const navbar = document.querySelector('.navbar');
            burger.classList.toggle('active');
            navbar.classList.toggle('active');
        }

        //gestione dei modali, quindi gli elementi che hanno attributi data-modal
        //seleziona TUTTI gli elementi modal e i link  di navbar che hanno attributo data-modal ed id modal
        const modals = document.querySelectorAll('.modal');
        const links = document.querySelectorAll('.navbar a');

        //aggiungo un evento per ogni link 
        links.forEach((link) => {
            link.addEventListener('click', (e) => {
                //impedisce apertura predefinita in un altra pagina
                e.preventDefault(); 
                //ottiene attributo data-modal
                const modalId = link.getAttribute('data-modal');
                //seleziona l'elemento modal usando modalId
                const modal = document.getElementById(modalId);
                //mostra la finestra modale
                modal.style.display = 'block'; 
            });
        });
        //tutti gli elementi close-modal, per ogni bottone si chiude
        document.querySelectorAll('.close-modal').forEach((button) => {
            button.addEventListener('click', () => {
                const modal = button.closest('.modal');
                //chiude il modale e non si vede piu
                modal.style.display = 'none'; 
            });
        });

        //mappa con una view setteta
        var map = L.map('map').setView([47.971396, -5.912551], 3, 2);
        //si aggiunge openstreetmap con i radar delle img
        L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 20,
            attribution: '&copy; <a href="http://www.openstreetmap.org/copyright">OpenStreetMap</a>'
        }).addTo(map);

        //creare un marker e settare le coordinate + popup con link alla pagina
        marker = L.marker([40.71679690592448, -74.00995581343598]).addTo(map); /*New York*/
        marker.bindPopup("<a href=\"newyork.html\">newyork</a>");
        marker = L.marker([60.17265394145689, 24.95135003348366]).addTo(map);
        marker.bindPopup("<a href=\"helsinki.html\">helsinki</a>"); /*Helsinki*/
        marker = L.marker([40.41379230366006, -3.6912253563358743]).addTo(map); /*Madrid*/
        marker.bindPopup("<a href=\"madrid.html\">madrid</a>");
        marker = L.marker([59.44186474775398, 24.740968222218502]).addTo(map) /*Tallin*/
        marker.addTo(map).bindPopup("<a href=\"tallin.html\">Tallin:</a>");
        marker = L.marker([39.468653407023425, -0.38624652146341837]).addTo(map) /*Valencia*/
        marker.addTo(map).bindPopup("<a href=\"valencia.html\">Valencia</a>");
        marker = L.marker([45.463667285145426, 9.189058273651604]).addTo(map) /*Milano*/
        marker.addTo(map).bindPopup("<a href=\"milan.html\">Milan</a>");
        marker = L.marker([45.0693532776594, 7.681424034393729]).addTo(map) /*Torino*/
        marker.addTo(map).bindPopup("<a href=\"turin.html\"><b>Turin</b></a>");
        marker = L.marker([52.52059199662903, 13.39172388176558]).addTo(map) /*Berlin*/
        marker.addTo(map).bindPopup("<a href=\"berlin.html\">Berlin</a>");
        marker = L.marker([54.34931301338572, 18.651302630447105]).addTo(map) /*Danzica*/
        marker.addTo(map).bindPopup("<a href=\"gdanks.html\">Gdansk</a>");
        marker = L.marker([54.44153813840326, 18.558966444734576]).addTo(map) /*Sopot*/
        marker.addTo(map).bindPopup("<a href=\"sopot.html\">Sopot</a>");
        marker = L.marker([52.409308583064735, 16.931160243989627]).addTo(map) /*Poznan*/
        marker.addTo(map).bindPopup("<a href=\"poznan.html\">Poznan</a>");
        marker = L.marker([51.761867658012484, 19.443997493589112]).addTo(map) /*Łódź*/
        marker.addTo(map).bindPopup("<a href=\"lodz.html\">Łódź</a>");
        marker = L.marker([50.061331566868134, 19.944354297470575]).addTo(map) /*Cracovia*/
        marker.addTo(map).bindPopup("<a href=\"krakow.html\">Krakow</a>");
        marker = L.marker([50.03030236217889, 19.210173078041613]).addTo(map) /*Auschwitz*/
        marker.addTo(map).bindPopup("<a href=\"auschwitz.html\">Auschwitz</a>");
        marker = L.marker([39.95555229267592, -75.17640900435866]).addTo(map) /*Philadelphia*/
        marker.addTo(map).bindPopup("<a href=\"philadelphia.html\">Philadelphia</a>");
        marker = L.marker([38.90577583929659, -77.04786558251334]).addTo(map) /*Washington*/
        marker.addTo(map).bindPopup("<a href=\"washighton.html\">Washington</a>");
        marker = L.marker([45.44454867691633, 12.321357574905234]).addTo(map) /*Venezia*/
        marker.addTo(map).bindPopup("<a href=\"venice.html\">Venice</a>");
        marker = L.marker([43.77075616562215, 11.248517264183862]).addTo(map) /*Firenze*/
        marker.addTo(map).bindPopup("<a href=\"florence.html\">Florence</a>");
        marker = L.marker([43.54823016495974, 10.308800657799852]).addTo(map) /*Livorno*/
        marker.addTo(map).bindPopup("<a href=\"livorno.html\">Livorno</a>");
        marker = L.marker([45.81729806468677, 15.977395931811014]).addTo(map) /*Zagabria*/
        marker.addTo(map).bindPopup("<a href=\"zagreb.html\">Zabreb</a>");
        marker = L.marker([44.881194023810956, 15.621353368029522]).addTo(map) /*Pletvice*/
        marker.addTo(map).bindPopup("<a href=\"pletvice.html\">Pletvice</a>");
        marker = L.marker([41.32673213443675, 19.818852193315166]).addTo(map) /*Tirana*/
        marker.addTo(map).bindPopup("<a href=\"tirana.html\">Tirana</a>");
        marker = L.marker([35.38245109826617, 25.11291480000676]).addTo(map) /*Creta*/
        marker.addTo(map).bindPopup("<a href=\"crete.html\">Crete</a>");
        marker = L.marker([38.11589880804021, 13.359711032930104]).addTo(map) /*Palermo*/
        marker.addTo(map).bindPopup("<a href=\"palermo.html\">Palermo</a>");
        marker = L.marker([38.613272014904695, 14.785132771982992]).addTo(map) /*Isole Eolie*/
        marker.addTo(map).bindPopup("<a href=\"aeolian.html\">Aeolian Islands</a>");
        marker = L.marker([37.505663475718706, 15.07682723903786]).addTo(map) /*Catania*/
        marker.addTo(map).bindPopup("<a href=\"catania.html\">Catania</a>");
        marker = L.marker([36.927081308460274, 14.743976588487033]).addTo(map) /*Ibla*/
        marker.addTo(map).bindPopup("<a href=\"ragusaibla.html\">Ragusa Ibla</a>");
        marker = L.marker([37.85428422501036, 15.289016394976644]).addTo(map) /*Taormina*/
        marker.addTo(map).bindPopup("<a href=\"taormina.html\">Taormina</a>");
        marker = L.marker([39.29574974530575, -76.62394599197414]).addTo(map) /*Baltimore*/
        marker.addTo(map).bindPopup("<a href=\"baltimore.html\">Baltimore</a>");
        marker = L.marker([52.22917637586371, 20.99957243311185]).addTo(map) /*Warsaw*/
        marker.addTo(map).bindPopup("<a href=\"warsaw.html\">Warsaw</a>");
    
    
    //menu che scorre
        function toggleOffcanvas() {
            //seleziona elemento offcanvas
            var offcanvas = document.getElementById('offcanvasExample');
            //per mostrare o nascondere offcanvas
            offcanvas.classList.toggle('show');
        }
    </script>
    
    
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>

    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>

</html>