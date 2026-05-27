<?php
session_start();
require_once '../config/db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: ../login.php');
    exit;
}

if ($_SESSION['user_role'] !== 'admin') {
    header('Location: ../index.php');
    exit;
}

$stmt = $pdo->query("
    SELECT 
        sessions.id,
        sessions.session_datetime,
        sessions.price,
        movies.title AS movie_title,
        halls.name AS hall_name
    FROM sessions
    INNER JOIN movies ON sessions.movie_id = movies.id
    INNER JOIN halls ON sessions.hall_id = halls.id
    ORDER BY sessions.session_datetime DESC
");
$sessions = $stmt->fetchAll();
?>

<?php require_once '../includes/header.php'; ?>

<section class="info">
    <h2>Управление сеансами</h2>
    <p><a href="index.php">← Назад к фильмам</a></p>
</section>

<section class="info">
    <p>
        <a href="add_session.php" class="btn-primary">Добавить сеанс</a>
    </p>

    <?php if ($sessions): ?>
        <table class="booking-table">
            <tr>
                <th>ID</th>
                <th>Фильм</th>
                <th>Зал</th>
                <th>Дата и время</th>
                <th>Цена</th>
                <th>Действия</th>
            </tr>
            <?php foreach ($sessions as $session): ?>
                <tr>
                    <td><?= htmlspecialchars($session['id']) ?></td>
                    <td><?= htmlspecialchars($session['movie_title']) ?></td>
                    <td><?= htmlspecialchars($session['hall_name']) ?></td>
                    <td><?= htmlspecialchars($session['session_datetime']) ?></td>
                    <td><?= htmlspecialchars($session['price']) ?> ₽</td>
                    <td>
                        <a href="edit_session.php?id=<?= $session['id'] ?>" class="edit-btn">Редактировать</a>
                        <a href="delete_session.php?id=<?= $session['id'] ?>" class="delete-btn" onclick="return confirm('Удалить сеанс?');">Удалить</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php else: ?>
        <p>Сеансов пока нет.</p>
    <?php endif; ?>
</section>

<?php require_once '../includes/footer.php'; ?>