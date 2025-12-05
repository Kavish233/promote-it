<?php
// Dit script voegt alle artiesten toe aan de tabel artiesten in database.db
try {
    $db = new PDO('sqlite:' . __DIR__ . '/database.db');
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $artiesten = [
        [1, 'Taylor Swift', 'Pop', 'taylorswift.jpg'],
        [2, 'Travis Scott', 'Hip-hop', 'travisscott.jpg'],
        [3, 'Dua Lipa', 'Pop/Dance', 'dualipa.jpg'],
        [4, 'Bad Bunny', 'Reggaeton/Trap', 'badbunny.jpg'],
        [5, 'Olivia Rodrigo', 'Pop/Rock', 'oliviarodrigo.jpg'],
        [6, 'Trisha Paytas', 'pop, rock', 'trishapaytas.jpg'],
        [7, 'SZA', 'R&B/Alternative', 'sza.jpg'],
        [8, 'Billie Eilish', 'Alt Pop', 'billieeilish.jpg'],
        [9, 'Tyler, The Creator', 'Hip-hop/Alt', 'tylerthecreator.jpg'],
        [10, 'RAYE', 'R&B/Soul/Pop', 'raye.jpg'],
        [11, 'Peso Pluma', 'Latin/Trap', 'pesopluma.jpg'],
        [12, 'Kaytranada', 'Electro-Funk', 'kaytranada.jpg'],
        [13, 'Jung Kook', 'K-pop', 'jungkook.jpg'],
        [14, 'Rema', 'Afrobeats', 'rema.jpg'],
        [15, 'Ice Spice', 'Hip-hop', 'icespice.jpg'],
        [16, 'Zach Bryan', 'Americana', 'zachbryan.jpg'],
        [17, 'Tyla', 'Amapiano/Pop', 'tyla.jpg'],
        [18, 'Skrillex', 'Dubstep', 'skrillex.jpg'],
        [19, 'Bicep', 'Electronic', 'bicep.jpg'],
        [20, 'Rosalía', 'Flamenco Pop', 'rosalia.jpg'],
        [21, 'Doja Cat', 'Pop/Hip-hop', 'dojacat.jpg'],
        [22, 'The Weeknd', 'R&B/Pop', 'theweeknd.jpg'],
        [23, 'Paramore', 'Rock/Alt', 'paramore.jpg'],
        [24, 'Calvin Harris', 'EDM/Pop', 'calvinharris.jpg'],
        [25, 'Phoebe Bridgers', 'Indie Folk', 'phoebebridgers.jpg'],
        [26, 'Karol G', 'Reggaeton', 'karolg.jpg'],
        [27, 'Jungle', 'Neo-Soul/Funk', 'jungle.jpg'],
        [28, 'Arca', 'Experimental/Electro', 'arca.jpg'],
        [29, 'Dominic Fike', 'Alt Pop', 'dominicfike.jpg'],
        [30, 'Tame Impala', 'Psych Rock', 'tameimpala.jpg'],
        [31, 'Grimes', 'Synthpop', 'grimes.jpg'],
        [32, 'Peggy Gou', 'House/Techno', 'peggygou.jpg'],
        [33, 'The 1975', 'Alt Rock/Pop', 'the1975.jpg'],
        [34, 'Charli XCX', 'Hyperpop', 'charlixcx.jpg'],
        [35, 'Black Coffee', 'Deep House', 'blackcoffee.jpg'],
        [36, 'Burna Boy', 'Afrofusion', 'burnaboy.jpg'],
        [37, 'Lil Nas X', 'Hip-hop/Pop', 'lilnasx.jpg'],
        [38, 'Sampha', 'Soul/Electronica', 'sampha.jpg'],
        [39, 'PinkPantheress', 'Jungle/Pop', 'pinkpantheress.jpg'],
        [40, 'Caroline Polachek', 'Art Pop', 'carolinepolachek.jpg'],
        [41, 'Steve Lacy', 'Funk/R&B', 'stevelacy.jpg'],
        [42, 'Megan Thee Stallion', 'Hip-hop', 'megantheestallion.jpg'],
        [43, 'Yves Tumor', 'Experimental Rock', 'yvestumor.jpg'],
        [44, 'The Strokes', 'Garage Rock', 'thestrokes.jpg'],
        [45, 'Jamie xx', 'Electronica', 'jamiexx.jpg'],
        [46, 'Laufey', 'Jazz/Pop', 'laufey.jpg'],
        [47, 'FKA twigs', 'Avant-Pop', 'fkatwigs.jpg'],
        [48, 'Girl in Red', 'Indie Pop', 'girlinred.jpg'],
        [49, 'Becky G', 'Latin Pop', 'beckyg.jpg'],
        [50, 'Fred again...', 'Electronic', 'fredagain.jpg'],
    ];

    $stmt = $db->prepare("INSERT OR IGNORE INTO artiesten (id, naam, genre, foto) VALUES (?, ?, ?, ?)");
    $count = 0;
    foreach ($artiesten as $artiest) {
        if ($stmt->execute($artiest)) {
            $count++;
        }
    }
    echo '<h2>' . $count . ' artiesten toegevoegd aan database.db!</h2>';
} catch (PDOException $e) {
    echo '<h2>Fout bij toevoegen artiesten:</h2>';
    echo '<pre>' . htmlspecialchars($e->getMessage()) . '</pre>';
} 