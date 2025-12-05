<?php
// Dit script maakt de benodigde tabellen aan in de SQLite database
try {
    $db = new PDO('sqlite:' . __DIR__ . '/database.db'); // Pas eventueel de bestandsnaam aan als je een andere gebruikt
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $sql = <<<SQL
CREATE TABLE IF NOT EXISTS artiesten (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    naam TEXT NOT NULL,
    genre TEXT,
    foto TEXT NOT NULL
);

CREATE TABLE IF NOT EXISTS podia (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    naam TEXT NOT NULL,
    locatie TEXT
);

CREATE TABLE IF NOT EXISTS festival (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    naam TEXT NOT NULL,
    locatie TEXT NOT NULL,
    datum_start DATETIME NOT NULL,
    datum_eind DATETIME NOT NULL,
    beschrijving TEXT
);

CREATE TABLE IF NOT EXISTS optreden (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    begin_tijd DATETIME NOT NULL,
    eind_tijd DATETIME NOT NULL,
    podium_id INTEGER NOT NULL,
    artiest_id INTEGER NOT NULL,
    festival_id INTEGER NOT NULL,
    FOREIGN KEY (podium_id) REFERENCES podia(id),
    FOREIGN KEY (artiest_id) REFERENCES artiesten(id),
    FOREIGN KEY (festival_id) REFERENCES festival(id)
);

CREATE TABLE IF NOT EXISTS tickets (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    vip INTEGER NOT NULL,
    dagticket INTEGER NOT NULL,
    weekendticket INTEGER NOT NULL,
    geldig_vanaf DATETIME NOT NULL,
    geldig_tot DATETIME NOT NULL
);

CREATE TABLE IF NOT EXISTS tickets_bestel (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    ticket_id INTEGER NOT NULL,
    klant_id INTEGER NOT NULL,
    aantal_vip INTEGER NOT NULL,
    aantal_dagticket INTEGER NOT NULL,
    aantal_weekend INTEGER NOT NULL,
    besteld_op DATETIME NOT NULL,
    FOREIGN KEY (ticket_id) REFERENCES tickets(id)
);
SQL;

    $db->exec($sql);
    echo '<h2>Tabellen succesvol aangemaakt in database.db!</h2>';
} catch (PDOException $e) {
    echo '<h2>Fout bij aanmaken tabellen:</h2>';
    echo '<pre>' . htmlspecialchars($e->getMessage()) . '</pre>';
} 