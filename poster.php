<?php
require_once 'config/db.php';
require_once 'includes/header.php';

$stmt = $pdo->query("SELECT * FROM movies ORDER BY id DESC");
$movies = $stmt->fetchAll();
?>

<section class="info">
    <h2>Афиша</h2>

    <?php if ($movies): ?>
        <div class="movies-list">
            <?php foreach ($movies as $movie): ?>
                <div class="movie-card">
                    <h3>
    <a href="movie.php?id=<?= $movie['id'] ?>">
        <?= htmlspecialchars($movie['title']) ?>
    </a>
</h3>
                    <p><strong>Описание:</strong> <?= htmlspecialchars($movie['description']) ?></p>
                    <p><strong>Длительность:</strong> <?= htmlspecialchars($movie['duration']) ?> мин.</p>
                    <p><strong>Возраст:</strong> <?= htmlspecialchars($movie['age_rating']) ?></p>
                    <p><strong>Дата выхода:</strong> <?= htmlspecialchars($movie['release_date']) ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <p>Фильмы пока не добавлены.</p>
    <?php endif; ?>
</section>

<?php require_once 'includes/footer.php'; ?>