<!DOCTYPE html>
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
    <h1>Artiesten</h1>
    <div class="artiesten-grid">
        <?php foreach ($artiesten as $index => $artiest): ?>
            <div class="artiest-card<?= $index > 3 ? ' hidden' : '' ?>" data-index="<?= $index ?>">
                <img src="img/<?= htmlspecialchars($artiest['foto']) ?>" alt="<?= htmlspecialchars($artiest['naam']) ?>">
                <div class="artiest-info">
                    <h2><?= htmlspecialchars($artiest['naam']) ?></h2>
                    <p>Genre: <?= htmlspecialchars($artiest['genre']) ?></p>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
    <button class="view-more" onclick="showNextArtiesten()">VIEW All</button>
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
    <script>
    let shown = 4;
    const total = document.querySelectorAll('.artiest-card').length;
    function showNextArtiesten() {
        const cards = document.querySelectorAll('.artiest-card');
        for (let i = shown; i < total; i++) {
            cards[i].classList.remove('hidden');
        }
        shown = total;
        document.querySelector('.view-more').style.display = 'none';
    }
    </script>
</body>
</html> 