<?php
require_once 'config/db.php';
require_once 'includes/header.php';

$sql = "
    SELECT 
        sessions.id,
        sessions.session_datetime,
        sessions.hall_name,
        sessions.price,
        movies.title
    FROM sessions
    INNER JOIN movies ON sessions.movie_id = movies.id
    ORDER BY sessions.session_datetime ASC
";

$stmt = $pdo->query($sql);
$sessions = $stmt->fetchAll();
?>

<section class="info">
    <h2>Расписание сеансов</h2>

    <?php if ($sessions): ?>
        <div class="movies-list">
            <?php foreach ($sessions as $session): ?>
                <div class="movie-card">
                    <h3><?= htmlspecialchars($session['title']) ?></h3>
                    <p><strong>Дата и время:</strong> <?= htmlspecialchars($session['session_datetime']) ?></p>
                    <p><strong>Зал:</strong> <?= htmlspecialchars($session['hall_name']) ?></p>
                    <p><strong>Цена:</strong> <?= htmlspecialchars($session['price']) ?> ₽</p>
<p>
    <a href="book_ticket.php?session_id=<?= $session['id'] ?>" class="btn">Забронировать</a>
</p>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <p>Сеансы пока не добавлены.</p>
    <?php endif; ?>
</section>

<?php require_once 'includes/footer.php'; ?>