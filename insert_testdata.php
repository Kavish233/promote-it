<?php
// Dit script voegt testdata toe aan de tabellen in database.db
try {
    $db = new PDO('sqlite:' . __DIR__ . '/database.db');
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Voeg podia toe
    $db->exec("INSERT OR IGNORE INTO podia (id, naam, locatie) VALUES
        (1, 'Main Stage', 'Centraal veld'),
        (2, 'Sahara tent', 'Oostzijde'),
        (3, 'Yuma tent', 'Zuidzijde'),
        (4, 'Mojave stage', 'Noordveld'),
        (5, 'Outdoor theatre', 'Westzijde')");

    // Voeg artiesten toe
    $db->exec("INSERT OR IGNORE INTO artiesten (id, naam, genre, foto) VALUES
        (1, 'Taylor Swift', 'Pop', 'taylorswift.jpg'),
        (2, 'Travis Scott', 'Hip-hop', 'travisscott.jpg'),
        (3, 'Dua Lipa', 'Pop', 'dualipa.jpg'),
        (4, 'Bad Bunny', 'Latin', 'badbunny.jpg'),
        (5, 'Olivia Rodrigo', 'Pop', 'oliviarodrigo.jpg')");

    // Voeg festival toe
    $db->exec("INSERT OR IGNORE INTO festival (id, naam, locatie, datum_start, datum_eind, beschrijving) VALUES
        (1, 'Coachella 2026', 'Indio, Californië', '2026-04-10', '2026-04-19', 'Het grootste muziekfestival van de wereld.')");

    // Voeg optredens toe
    $db->exec("INSERT OR IGNORE INTO optreden (id, begin_tijd, eind_tijd, podium_id, artiest_id, festival_id) VALUES
        (1, '2026-04-10 13:00', '2026-04-10 13:45', 1, 1, 1),
        (2, '2026-04-10 13:50', '2026-04-10 14:35', 1, 2, 1),
        (3, '2026-04-10 14:40', '2026-04-10 15:25', 2, 3, 1),
        (4, '2026-04-10 15:30', '2026-04-10 16:15', 2, 4, 1),
        (5, '2026-04-10 16:20', '2026-04-10 17:05', 4, 5, 1)");

    echo '<h2>Testdata succesvol toegevoegd aan database.db!</h2>';
} catch (PDOException $e) {
    echo '<h2>Fout bij toevoegen testdata:</h2>';
    echo '<pre>' . htmlspecialchars($e->getMessage()) . '</pre>';
} 