<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
require 'db3.php';

// Haal alle artiesten op
$stmt = $db->query("SELECT * FROM artiesten");
$artiesten = $stmt->fetchAll(PDO::FETCH_ASSOC);

?><!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Artiesten</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="artiesten.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
<?php
require 'artiesten_view.php';
// ... eventueel afsluitende PHP code ...
?> 