<?php
session_start();
require_once 'config/db.php';
require_once 'includes/header.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$stmt = $pdo->prepare("
    SELECT 
        bookings.id,
        bookings.booking_time,
        sessions.session_datetime,
        sessions.hall_name,
        sessions.price,
        movies.title
    FROM bookings
    INNER JOIN sessions ON bookings.session_id = sessions.id
    INNER JOIN movies ON sessions.movie_id = movies.id
    WHERE bookings.user_id = ?
    ORDER BY bookings.booking_time DESC
");
$stmt->execute([$_SESSION['user_id']]);
$bookings = $stmt->fetchAll();
?>

<section class="info">
    <h2>Личный кабинет</h2>
    <p><strong>Имя:</strong> <?= htmlspecialchars($_SESSION['user_name']) ?></p>
    <p><strong>Email:</strong> <?= htmlspecialchars($_SESSION['user_email']) ?></p>
    <p><strong>Роль:</strong> <?= htmlspecialchars($_SESSION['user_role']) ?></p>
</section>

<section class="info">
    <h3>Мои бронирования</h3>

    <?php if ($bookings): ?>
        <table class="booking-table">
            <tr>
                <th>ID брони</th>
                <th>Фильм</th>
                <th>Дата сеанса</th>
                <th>Зал</th>
                <th>Цена</th>
                <th>Дата брони</th>
		<th>Действие</th>
            </tr>
            <?php foreach ($bookings as $booking): ?>
                <tr>
    <td><?= htmlspecialchars($booking['id']) ?></td>
    <td><?= htmlspecialchars($booking['title']) ?></td>
    <td><?= htmlspecialchars($booking['session_datetime']) ?></td>
    <td><?= htmlspecialchars($booking['hall_name']) ?></td>
    <td><?= htmlspecialchars($booking['price']) ?> ₽</td>
    <td><?= htmlspecialchars($booking['booking_time']) ?></td>
    <td>
        <a 
            href="delete_booking.php?id=<?= $booking['id'] ?>" 
            class="delete-btn"
            onclick="return confirm('Удалить бронирование?');"
        >
            Удалить
        </a>
    </td>
</tr>
            <?php endforeach; ?>
        </table>
    <?php else: ?>
        <p>У вас пока нет бронирований.</p>
    <?php endif; ?>
</section>

<?php require_once 'includes/footer.php'; ?>