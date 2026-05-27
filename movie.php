<?php
require_once 'config/db.php';
require_once 'includes/header.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$stmt = $pdo->prepare("SELECT * FROM movies WHERE id = ?");
$stmt->execute([$id]);
$movie = $stmt->fetch();
?>

<section class="info">
    <?php if ($movie): ?>
        <h2><?= htmlspecialchars($movie['title']) ?></h2>
        <p><strong>Описание:</strong> <?= htmlspecialchars($movie['description']) ?></p>
        <p><strong>Длительность:</strong> <?= htmlspecialchars($movie['duration']) ?> мин.</p>
        <p><strong>Возрастное ограничение:</strong> <?= htmlspecialchars($movie['age_rating']) ?></p>
        <p><strong>Дата выхода:</strong> <?= htmlspecialchars($movie['release_date']) ?></p>

        <p>
            <a href="poster.php" class="btn">Назад к афише</a>
        </p>
    <?php else: ?>
        <h2>Фильм не найден</h2>
        <p>Запись с таким id отсутствует.</p>
        <p>
            <a href="poster.php" class="btn">Вернуться к афише</a>
        </p>
    <?php endif; ?>
</section>

<?php require_once 'includes/footer.php'; ?>