<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Il Mio Blog</title>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
        integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" />

    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    
        
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            margin: 0;
            padding: 0;
            background-color: rgb(62, 154, 229);
            color: #333;
            display: flex;
            flex-direction: column;
        }

        header {
            background: rgba(255, 255, 255, 0.8);
            padding: 20px 0;
            text-align: center;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            position: relative;
            z-index: 1000;
        }

        header h1 {
            margin: 0;
            font-size: 2.5em;
            color: #ff2e2e;
        }

        .navbar {
            display: none;
            flex-direction: column;
            align-items: center;
        }

        .navbar a {
            text-decoration: none;
            color: #ff2e2e;
            padding: 10px;
            text-align: center;
            width: 100%;
            display: block;
        }

        .burger {
            display: block;
            cursor: pointer;
            position: absolute;
            top: 20px;
            right: 20px;
        }

        .burger div {
            width: 25px;
            height: 3px;
            background-color: #ff2e2e;
            margin: 5px;
            transition: all 0.3s;
        }

        .burger.active div:nth-child(1) {
            transform: rotate(-45deg) translate(-5px, 6px);
        }

        .burger.active div:nth-child(2) {
            opacity: 0;
        }

        .burger.active div:nth-child(3) {
            transform: rotate(45deg) translate(-5px, -6px);
        }

        .burger.active+.navbar {
            display: flex;
        }

        .content {
            max-width: 800px;
            margin: 20px auto;
            padding: 20px;
            background: rgba(255, 255, 255, 0.9);
            border-radius: 10px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .about-me h2,
        .blog-posts h2,
        .contact h2,
        .skills h2 {
            color: #ff2e2e;
            border-bottom: 2px solid #ff2e2e;
            padding-bottom: 10px;
        }

        .cards {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-around;
            gap: 20px;
        }

        .card {
            background: rgba(255, 255, 255, 0.9);
            border-radius: 10px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            padding: 20px;
            max-width: 250px;
            text-align: center;
            transition: transform 0.3s, box-shadow 0.3s;
        }

        .card:hover {
            transform: translateY(-10px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }

        .card h3 {
            color: #ff2e2e;
            margin-bottom: 10px;
        }

        .card p {
            font-size: 1.1em;
        }

        .post {
            margin-bottom: 20px;
        }

        .skills .skill-bar {
            background: #ddd;
            border-radius: 20px;
            margin: 10px 0;
            overflow: hidden;
            position: relative;
        }

        .skills .skill-bar span {
            display: block;
            height: 30px;
            line-height: 30px;
            color: #fff;
            text-align: right;
            padding-right: 10px;
            box-sizing: border-box;
            background: #ff2e2e;
            width: 0;
            animation: fillBar 2s forwards;
        }

        .languages .language-bar {
            background: #ddd;
            border-radius: 20px;
            margin: 10px 0;
            overflow: hidden;
            position: relative;

        }

        .languages .language-bar span {
            display: block;
            height: 30px;
            line-height: 30px;
            color: #fff;
            text-align: right;
            padding-right: 10px;
            box-sizing: border-box;
            background: #ff2e2e;
            width: 0;
            animation: fillBar 2s forwards;
        }

        #skills-modal {
            margin-bottom: 50px;

        }




        @keyframes fillBar {
            from {
                width: 0;
            }

            to {
                width: var(--skill-level);
            }
        }

        footer {
            padding: 10px 0;
            background: rgba(255, 255, 255, 0.8);
            box-shadow: 0 -2px 4px rgba(0, 0, 0, 0.1);
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
        }

        footer p {
            margin: 0;
            color: #ff2e2e;
            text-align: center;
        }

        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.8);
            z-index: 9999;
            margin-bottom: 50px;
        }

        .modal-content {
            max-height: 80vh;
            /* Limita l'altezza del contenuto del modal */
            overflow-y: auto;
            /* Aggiunge uno scrolling verticale se il contenuto è troppo lungo */
            background-color:rgb(95, 201, 109);
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
            width: 80%;
            margin: 40px auto;
        }


        .close-modal {
            background-color: #ff2e2e;
            color: #fff;
            border: none;
            padding: 10px 20px;
            font-size: 16px;
            cursor: pointer;
        }

        .close-modal:hover {
            background-color: #ff2e2e;
            color: #fff;
        }

        #map {
            height: 100%;
            width: 100%;
        }

        .contenitore_map {
            height: 400px;
            margin: 20px auto;
            width: 90%;
            border-radius: 20px;
            overflow: hidden;
        }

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
            <button class="close-modal">Chiudi</button>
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
            <button class="close-modal">Chiudi</button>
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
                    <span style="--skill-level: 40%;">Java</span>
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
            <button class="close-modal">Chiudi</button>
        </div>
    </div>


    <!-- Modal per la sezione "Contatti" -->
    <div id="contact-modal" class="modal">
        <div class="modal-content">
            <h2>Contacts</h2>
            <p>Puoi contattarmi via email a: <a
                    href="mailto:rebeccafebroniavalenti@gmail.com">rebeccafebroniavalenti@gmail.com</a></p>
            <button class="close-modal">Chiudi</button>
        </div>
    </div>

    <div class="contenitore_map">
        <div id="map"></div>
    </div>


    

    <footer>
        <p>&copy; 2024 [Il Tuo Nome]. Tutti i diritti riservati.</p>
    </footer>
    
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
        integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>

    <script>
        function toggleMenu() {
            const burger = document.querySelector('.burger');
            const navbar = document.querySelector('.navbar');
            burger.classList.toggle('active');
            navbar.classList.toggle('active');
        }

        const modals = document.querySelectorAll('.modal');
        const links = document.querySelectorAll('.navbar a');

        links.forEach((link) => {
            link.addEventListener('click', (e) => {
                e.preventDefault();
                const modalId = link.getAttribute('data-modal');
                const modal = document.getElementById(modalId);
                modal.style.display = 'block'; // Apri la finestra di dialogo
            });
        });

        document.querySelectorAll('.close-modal').forEach((button) => {
            button.addEventListener('click', () => {
                const modal = button.closest('.modal');
                modal.style.display = 'none'; // Chiudi la finestra di dialogo
            });
        });

        var map = L.map('map').setView([47.971396, -5.912551], 3, 2);
        L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 20,
            attribution: '&copy; <a href="http://www.openstreetmap.org/copyright">OpenStreetMap</a>'
        }).addTo(map);


    
        marker = L.marker([40.71679690592448, -74.00995581343598]).addTo(map); /*New York*/
        marker.bindPopup("<a href=\"newyork.html\">New York</a>");
        marker = L.marker([60.17265394145689, 24.95135003348366]).addTo(map);
        marker.bindPopup("<a href=\"helsinki.html\">Helsinki</a>"); /*Helsinki*/
        marker = L.marker([40.41379230366006, -3.6912253563358743]).addTo(map); /*Madrid*/
        marker.bindPopup("<a href=\"madrid.html\">Madrid</a>");
        marker = L.marker([59.44186474775398, 24.740968222218502]).addTo(map) /*Tallin*/
        marker.addTo(map).bindPopup("<a href=\"tallin.html\">Tallin:</a>");
        marker = L.marker([39.468653407023425, -0.38624652146341837]).addTo(map) /*Valencia*/
        marker.addTo(map).bindPopup("<a href=\"valencia.html\">Valencia</a>");
        marker = L.marker([45.463667285145426, 9.189058273651604]).addTo(map) /*Milano*/
        marker.addTo(map).bindPopup("<a href=\"milano.html\">Milan</a>");
        marker = L.marker([45.0693532776594, 7.681424034393729]).addTo(map) /*Torino*/
        marker.addTo(map).bindPopup("<a href=\"torino.html\"><b>Turin</b></a>");
        marker = L.marker([52.52059199662903, 13.39172388176558]).addTo(map) /*Berlin*/
        marker.addTo(map).bindPopup("<a href=\"berlin.html\">Berlin</a>");
        marker = L.marker([54.34931301338572, 18.651302630447105]).addTo(map) /*Danzica*/
        marker.addTo(map).bindPopup("<a href=\"danzica.html\">Gdansk</a>");
        marker = L.marker([54.44153813840326, 18.558966444734576]).addTo(map) /*Sopot*/
        marker.addTo(map).bindPopup("<a href=\"nuovobox.html\">Sopot</a>");
        marker = L.marker([52.409308583064735, 16.931160243989627]).addTo(map) /*Poznan*/
        marker.addTo(map).bindPopup("<a href=\"poznan.html\">Poznan</a>");
        marker = L.marker([51.761867658012484, 19.443997493589112]).addTo(map) /*Łódź*/
        marker.addTo(map).bindPopup("<a href=\"lodz.html\">Łódź</a>");
        marker = L.marker([50.061331566868134, 19.944354297470575]).addTo(map) /*Cracovia*/
        marker.addTo(map).bindPopup("<a href=\"cracovia.html\">Krakow</a>");
        marker = L.marker([50.03030236217889, 19.210173078041613]).addTo(map) /*Auschwitz*/
        marker.addTo(map).bindPopup("<a href=\"auschwitz.html\">Auschwitz</a>");
        marker = L.marker([58.377625494416336, 26.73048202339061]).addTo(map) /*Tartu*/
        marker.addTo(map).bindPopup("<a href=\"tartu.html\">Tartu</a>");
        marker = L.marker([39.95555229267592, -75.17640900435866]).addTo(map) /*Philadelphia*/
        marker.addTo(map).bindPopup("<a href=\"philadelphia.html\">Philadelphia</a>");
        marker = L.marker([38.90577583929659, -77.04786558251334]).addTo(map) /*Washington*/
        marker.addTo(map).bindPopup("<a href=\"washighton.html\">Washington</a>");
        marker = L.marker([45.44454867691633, 12.321357574905234]).addTo(map) /*Venezia*/
        marker.addTo(map).bindPopup("<a href=\"venezia.html\">Venice</a>");
        marker = L.marker([43.77075616562215, 11.248517264183862]).addTo(map) /*Firenze*/
        marker.addTo(map).bindPopup("<a href=\"firenze.html\">Florence</a>");
        marker = L.marker([43.722252710149185, 10.400355391414411]).addTo(map) /*Pisa*/
        marker.addTo(map).bindPopup("<a href=\"pisa.html\">Pisa</a>");
        marker = L.marker([43.54823016495974, 10.308800657799852]).addTo(map) /*Livorno*/
        marker.addTo(map).bindPopup("<a href=\"livorno.html\">Livorno</a>");
        marker = L.marker([45.81729806468677, 15.977395931811014]).addTo(map) /*Zagabria*/
        marker.addTo(map).bindPopup("<a href=\"zagabr.html\">Zagabr</a>");
        marker = L.marker([44.881194023810956, 15.621353368029522]).addTo(map) /*Pletvice*/
        marker.addTo(map).bindPopup("<a href=\"pletvice.html\">Pletvice</a>");
        marker = L.marker([43.31815190280008, -1.9852135444928418]).addTo(map) /*San Sebastian*/
        marker.addTo(map).bindPopup("<a href=\"sansebastian.html\">San Bebastian</a>");
        marker = L.marker([41.32673213443675, 19.818852193315166]).addTo(map) /*Tirana*/
        marker.addTo(map).bindPopup("<a href=\"tirana.html\">Tirana</a>");
        marker = L.marker([35.38245109826617, 25.11291480000676]).addTo(map) /*Creta*/
        marker.addTo(map).bindPopup("<a href=\"crete.html\">Crete</a>");
        marker = L.marker([38.11589880804021, 13.359711032930104]).addTo(map) /*Palermo*/
        marker.addTo(map).bindPopup("<a href=\"palermo.html\">Palermo</a>");
        marker = L.marker([38.613272014904695, 14.785132771982992]).addTo(map) /*Isole Eolie*/
        marker.addTo(map).bindPopup("<a href=\"eolie.html\">Aeolian Islands</a>");
        marker = L.marker([37.505663475718706, 15.07682723903786]).addTo(map) /*Catania*/
        marker.addTo(map).bindPopup("<a href=\"catania.html\">Catania</a>");
        marker = L.marker([36.927081308460274, 14.743976588487033]).addTo(map) /*Ibla*/
        marker.addTo(map).bindPopup("<a href=\"ibla.html\">Ragusa Ibla</a>");
        marker = L.marker([37.85428422501036, 15.289016394976644]).addTo(map) /*Taormina*/
        marker.addTo(map).bindPopup("<a href=\"taormina.html\">Taormina</a>");
        marker = L.marker([39.29574974530575, -76.62394599197414]).addTo(map) /*Baltimore*/
        marker.addTo(map).bindPopup("<a href=\"baltimore.html\">Baltimore</a>");
        

    </script>
</body>
</html>