<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tijdschema</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .timetable-grid {
            display: grid;
            grid-template-columns: 100px repeat(<?php echo count($podia); ?>, 1fr);
            grid-auto-rows: 50px;
            gap: 2px;
            background: #b6cfae;
            border-radius: 16px;
            margin: 40px auto;
            width: 90%;
            max-width: 1200px;
            box-shadow: 0 2px 12px rgba(0,0,0,0.08);
        }
        .timetable-header {
            background: #ffb6c1;
            font-weight: bold;
            text-align: center;
            padding: 10px 0;
            font-size: 1.1em;
        }
        .timetable-time {
            background: #fffbe6;
            text-align: right;
            padding: 10px;
            font-weight: bold;
        }
        .timetable-act {
            background: #ffe08a;
            border-radius: 8px;
            text-align: center;
            font-size: 1em;
            padding: 6px 2px;
            overflow: hidden;
            box-shadow: 0 1px 4px rgba(0,0,0,0.04);
        }
        .timetable-act.pop { background: #ffe08a; }
        .timetable-act.hiphop { background:rgb(87, 150, 65); }
        .timetable-act.electronic { background: #7ec8c9; }
        .timetable-act.rock { background: #e48c8c; }
        .timetable-act.other { background: #f3e6ff; }
        .timetable-title {
            text-align: center;
            font-size: 2em;
            margin-top: 40px;
            margin-bottom: 10px;
            font-weight: bold;
        }
        .timetable-date {
            text-align: center;
            font-size: 1.2em;
            margin-bottom: 20px;
        }
        .timetable-week2 {
            text-align: center;
            font-size: 1.5em;
            margin: 50px 0 30px 0;
            font-weight: bold;
            background: #fffbe6;
            border: 2px dashed #7ec8c9;
            border-radius: 12px;
            padding: 18px;
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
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
    <h1 class="timetable-title">Tijdschema</h1>
    <div class="timetable-date">
        Hieronder vind je het tijdschema van Coachella.<br>
        1: vrijdag 10 t/m zondag 12 april 2026<br>
        2: vrijdag 17 t/m zondag 19 april 2026
    </div>
    <!-- Week 1 timetable -->
    <div class="timetable-title" style="font-size:1.5em; margin-top:30px; margin-bottom:0;">Week 1: vrijdag 10 t/m zondag 12 april 2026</div>
    <?php foreach ($week1_dagen as $i => $dag): ?>
        <div class="timetable-title" style="font-size:1.2em; margin-top:20px; margin-bottom:0;"> <?= date('l d-m-Y', strtotime($dag)) ?> </div>
        <?php
        $optredens = $optredens_week1[$dag];
        $tijdslots = get_tijdslots($optredens);
        ?>
        <div class="timetable-grid">
            <div class="timetable-header"></div>
            <?php foreach ($podia as $podium): ?>
                <div class="timetable-header"><?= htmlspecialchars($podium) ?></div>
            <?php endforeach; ?>
            <?php foreach ($tijdslots as $tijdslot): ?>
                <div class="timetable-time"><?= $tijdslot ?></div>
                <?php foreach ($podia as $podium_id => $podium_naam): ?>
                    <?php
                    $act = '';
                    foreach ($optredens as $optreden) {
                        if ($optreden['tijdslot'] === $tijdslot && $optreden['podium_id'] == $podium_id) {
                            $genre = strtolower($optreden['genre']);
                            $genre_class = 'other';
                            if (strpos($genre, 'pop') !== false) $genre_class = 'pop';
                            if (strpos($genre, 'hip-hop') !== false || strpos($genre, 'hiphop') !== false) $genre_class = 'hiphop';
                            if (strpos($genre, 'electro') !== false || strpos($genre, 'electronic') !== false) $genre_class = 'electronic';
                            if (strpos($genre, 'rock') !== false) $genre_class = 'rock';
                            $act = "<div class='timetable-act $genre_class'><strong>" . htmlspecialchars($optreden['artiest_naam']) . "</strong><br><span style='font-size:0.9em;'>" . htmlspecialchars($optreden['genre']) . "</span></div>";
                        }
                    }
                    echo $act ?: "<div></div>";
                    ?>
                <?php endforeach; ?>
            <?php endforeach; ?>
        </div>
    <?php endforeach; ?>
    <!-- Week 2 timetable -->
    <div class="timetable-title" style="font-size:1.5em; margin-top:50px; margin-bottom:0;">Week 2: vrijdag 17 t/m zondag 19 april 2026</div>
    <?php foreach ($week2_dagen as $i => $dag): ?>
        <div class="timetable-title" style="font-size:1.2em; margin-top:20px; margin-bottom:0;"> <?= date('l d-m-Y', strtotime($dag)) ?> </div>
        <?php
        // Gebruik optredens van week 1 voor dezelfde dag van de week
        $optredens = $optredens_week1[$week1_dagen[$i]];
        $tijdslots = get_tijdslots($optredens);
        ?>
        <div class="timetable-grid">
            <div class="timetable-header"></div>
            <?php foreach ($podia as $podium): ?>
                <div class="timetable-header"><?= htmlspecialchars($podium) ?></div>
            <?php endforeach; ?>
            <?php foreach ($tijdslots as $tijdslot): ?>
                <div class="timetable-time"><?= $tijdslot ?></div>
                <?php foreach ($podia as $podium_id => $podium_naam): ?>
                    <?php
                    $act = '';
                    foreach ($optredens as $optreden) {
                        if ($optreden['tijdslot'] === $tijdslot && $optreden['podium_id'] == $podium_id) {
                            $genre = strtolower($optreden['genre']);
                            $genre_class = 'other';
                            if (strpos($genre, 'pop') !== false) $genre_class = 'pop';
                            if (strpos($genre, 'hip-hop') !== false || strpos($genre, 'hiphop') !== false) $genre_class = 'hiphop';
                            if (strpos($genre, 'electro') !== false || strpos($genre, 'electronic') !== false) $genre_class = 'electronic';
                            if (strpos($genre, 'rock') !== false) $genre_class = 'rock';
                            $act = "<div class='timetable-act $genre_class'><strong>" . htmlspecialchars($optreden['artiest_naam']) . "</strong><br><span style='font-size:0.9em;'>" . htmlspecialchars($optreden['genre']) . "</span></div>";
                        }
                    }
                    echo $act ?: "<div></div>";
                    ?>
                <?php endforeach; ?>
            <?php endforeach; ?>
        </div>
    <?php endforeach; ?>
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