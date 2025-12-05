<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Plattegrond</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .main-content {
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: flex-start;
            margin-bottom: 40px;
        }
        .plattegrond-title {
            text-align: center;
            font-size: 3em;
            margin-top: 40px;
            margin-bottom: 30px;
        }
        .plattegrond-container {
            position: relative;
            display: inline-block;
            max-width: 90vw;
            max-height: 65vh;
        }
        .plattegrond-img {
            width: 100%;
            height: auto;
            max-height: 60vh;
            border-radius: 16px;
            box-shadow: 0 2px 12px rgba(0,0,0,0.08);
        }
        .hotspot {
            position: absolute;
            border-radius: 50%;
            width: 60px;
            height: 60px;
            background: rgba(255,0,0,0.15); /* tijdelijk zichtbaar voor test */
            border: 2px solid #e48c8c;
            cursor: pointer;
            transition: background 0.2s, border 0.2s;
        }
        .hotspot:hover, .hotspot:focus {
            outline: 2px solid #e48c8c;
            background: rgba(255, 255, 255, 0.25);
            border: 2px solid #222;
        }
        .tooltip {
            position: absolute;
            left: 50%;
            top: -40px;
            transform: translateX(-50%);
            background: #fffbe6;
            color: #222;
            padding: 8px 18px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            font-size: 1.1em;
            font-weight: bold;
            white-space: nowrap;
            pointer-events: none;
            opacity: 0;
            transition: opacity 0.2s;
            z-index: 10;
        }
        .hotspot:hover .tooltip, .hotspot:focus .tooltip {
            opacity: 1;
        }
    </style>
</head>
<body>
    <nav>
        <ul>
            <a href="./home.html">home</a>
            <a href="./informatie.html">informatie</a>
            <a href="./artiesten.php">artiesten</a>
            <a href="./timetable.php">tijdschema</a>
            <a href="./plattegrond.php">plattegrond</a>
            <a href="./bestellen.html">bestellen</a>
        </ul>
    </nav>
    <div class="main-content">
        <div class="plattegrond-title">Plattegrond</div>
        <div class="plattegrond-container">
            <img src="img/image 17.png" alt="Plattegrond" class="plattegrond-img">
            <!-- Hotspots: de percentages zijn bepaald op basis van de bijlage -->
            <div class="hotspot" style="left: 13%; top: 70%;" tabindex="0">
                <span class="tooltip">Sahara</span>
            </div>
            <div class="hotspot" style="left: 19%; top: 32%;" tabindex="0">
                <span class="tooltip">Yuma</span>
            </div>
            <div class="hotspot" style="left: 60%; top: 80%;" tabindex="0">
                <span class="tooltip">Mojave</span>
            </div>
            <div class="hotspot" style="left: 75%; top: 60%;" tabindex="0">
                <span class="tooltip">Gobi</span>
            </div>
            <div class="hotspot" style="left: 65%; top: 40%;" tabindex="0">
                <span class="tooltip">Sonora</span>
            </div>
            <div class="hotspot" style="left: 50%; top: 60%;" tabindex="0">
                <span class="tooltip">Quasar</span>
            </div>
            <div class="hotspot" style="left: 55%; top: 15%;" tabindex="0">
                <span class="tooltip">Coachella Stage</span>
            </div>
            <div class="hotspot" style="left: 85%; top: 15%;" tabindex="0">
                <span class="tooltip">Outdoor Theatre</span>
            </div>
        </div>
    </div>
    <footer>
        <div class="footer-content">
            <div class="footer-left">
                <p><i class="fas fa-map-marker-alt"></i> Empire Polo Club, Indio, Californië</p>
                <p><i class="fas fa-envelope"></i> info@coachella.com</p>
                <p>© 2025 Goldenvoice</p>
            </div>
            <div class="footer-right">
                <a href="https://www.facebook.com/coachella" target="_blank"><i class="fab fa-facebook"></i></a>
                <a href="https://www.instagram.com/coachella" target="_blank"><i class="fab fa-instagram"></i></a>
                <a href="https://twitter.com/coachella" target="_blank"><i class="fa-brands fa-x-twitter"></i></a>
                <a href="https://open.spotify.com/user/coachella" target="_blank"><i class="fab fa-spotify"></i></a>
            </div>
        </div>
    </footer>
</body>
</html> 