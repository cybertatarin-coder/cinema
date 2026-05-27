<?php
session_start();
require_once '../config/db.php';

// Проверка: авторизован ли пользователь
if (!isset($_SESSION['user_id'])) {
    header('Location: ../login.php');
    exit;
}

// Проверка: админ ли это
if ($_SESSION['user_role'] !== 'admin') {
    echo '<h2>Доступ запрещён</h2>';
    echo '<p>У вас нет прав администратора.</p>';
    echo '<a href="../index.php">Вернуться на главную</a>';
    exit;
}

// Запрос списка фильмов
$stmt = $pdo->query("SELECT id, title, duration, age_rating, release_date FROM movies ORDER BY release_date DESC");
$movies = $stmt->fetchAll();
?>

<?php require_once '../includes/header.php'; ?>

<section class="info">
    <h2>Административная панель</h2>
    <p><strong>Добро пожаловать, <?= htmlspecialchars($_SESSION['user_name']) ?></strong> (администратор)</p>
</section>

<section class="info">
    <h3>Список фильмов</h3>

    <p>
        <a href="add_movie.php" class="btn btn-primary">Добавить фильм</a>
    </p>

    <?php if ($movies): ?>
        <table class="booking-table">
            <tr>
                <th>ID</th>
                <th>Название</th>
                <th>Длительность</th>
                <th>Возраст</th>
                <th>Дата выхода</th>
                <th>Действия</th>
            </tr>
            <?php foreach ($movies as $movie): ?>
                <tr>
                    <td><?= htmlspecialchars($movie['id']) ?></td>
                    <td><?= htmlspecialchars($movie['title']) ?></td>
                    <td><?= htmlspecialchars($movie['duration']) ?> мин.</td>
                    <td><?= htmlspecialchars($movie['age_rating']) ?>+</td>
                    <td><?= htmlspecialchars($movie['release_date']) ?></td>
                    <td>
                        <a href="edit_movie.php?id=<?= $movie['id'] ?>" class="edit-btn">Редактировать</a>
                        <a 
                            href="delete_movie.php?id=<?= $movie['id'] ?>" 
                            class="delete-btn"
                            onclick="return confirm('Удалить фильм?');"
                        >
                            Удалить
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php else: ?>
        <p>Фильмов пока нет.</p>
    <?php endif; ?>
</section>

<?php require_once '../includes/footer.php'; ?>