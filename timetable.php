<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
require 'db3.php';

// Week 1 en week 2 dagen
$week1_dagen = [
    '2026-04-10', // vrijdag
    '2026-04-11', // zaterdag
    '2026-04-12', // zondag
];
$week2_dagen = [
    '2026-04-17', // vrijdag
    '2026-04-18', // zaterdag
    '2026-04-19', // zondag
];

// Haal alle podia op
$podia = [];
$stmt = $db->query("SELECT id, naam FROM podia ORDER BY id");
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $podia[$row['id']] = $row['naam'];
}

function get_optredens_per_dag($db, $dag) {
    $sql = "SELECT o.*, a.naam AS artiest_naam, a.genre, p.naam AS podium_naam
            FROM optreden o
            JOIN artiesten a ON o.artiest_id = a.id
            JOIN podia p ON o.podium_id = p.id
            WHERE date(o.begin_tijd) = ?
            ORDER BY o.begin_tijd, o.podium_id";
    $stmt = $db->prepare($sql);
    $stmt->execute([$dag]);
    $optredens = [];
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $tijdslot = date('H:i', strtotime($row['begin_tijd'])) . ' – ' . date('H:i', strtotime($row['eind_tijd']));
        $row['tijdslot'] = $tijdslot;
        $optredens[] = $row;
    }
    return $optredens;
}

function get_tijdslots($optredens) {
    $tijdslots = [];
    foreach ($optredens as $optreden) {
        if (!in_array($optreden['tijdslot'], $tijdslots)) {
            $tijdslots[] = $optreden['tijdslot'];
        }
    }
    return $tijdslots;
}

// Haal optredens van week 1 één keer op (voor week 2 hergebruik)
$optredens_week1 = [];
foreach ($week1_dagen as $dag) {
    $optredens_week1[$dag] = get_optredens_per_dag($db, $dag);
}
?><!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tijdschema</title>
    <link rel="stylesheet" href="timetable.css">
    <link rel="stylesheet" href="artiesten.css">
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
<?php
require 'timetable_view.php';
?> 