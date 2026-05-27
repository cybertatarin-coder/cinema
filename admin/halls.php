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

$stmt = $pdo->query("SELECT id, name, rows_count, seats_per_row, hall_type FROM halls ORDER BY id DESC");
$halls = $stmt->fetchAll();
?>

<?php require_once '../includes/header.php'; ?>

<section class="info">
    <h2>Административная панель</h2>
    <p><strong>Управление залами</strong></p>
    <p><a href="index.php">← Назад к фильмам</a></p>
</section>

<section class="info">
    <p>
        <a href="add_hall.php" class="btn-primary">Добавить зал</a>
    </p>

    <?php if ($halls): ?>
        <table class="booking-table">
            <tr>
                <th>ID</th>
                <th>Название</th>
                <th>Рядов</th>
                <th>Мест в ряду</th>
                <th>Тип зала</th>
		<th>Действия</th>
            </tr>
            <?php foreach ($halls as $hall): ?>
                <tr>
    <td><?= htmlspecialchars($hall['id']) ?></td>
    <td><?= htmlspecialchars($hall['name']) ?></td>
    <td><?= htmlspecialchars($hall['rows_count']) ?></td>
    <td><?= htmlspecialchars($hall['seats_per_row']) ?></td>
    <td><?= htmlspecialchars($hall['hall_type']) ?></td>
    <td>
        <a href="edit_hall.php?id=<?= $hall['id'] ?>" class="edit-btn">Редактировать</a>
        <a 
            href="delete_hall.php?id=<?= $hall['id'] ?>" 
            class="delete-btn"
            onclick="return confirm('Удалить зал?');"
        >
            Удалить
        </a>
    </td>
</tr>
            <?php endforeach; ?>
        </table>
    <?php else: ?>
        <p>Залов пока нет.</p>
    <?php endif; ?>
</section>

<?php require_once '../includes/footer.php'; ?>