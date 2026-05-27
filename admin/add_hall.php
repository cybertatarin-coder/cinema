<?php
session_start();
require_once '../config/db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: ../login.php');
    exit;
}

if ($_SESSION['user_role'] !== 'admin') {
    header('Location: halls.php');
    exit;
}

$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $rows_count = (int)($_POST['rows_count'] ?? 0);
    $seats_per_row = (int)($_POST['seats_per_row'] ?? 0);
    $hall_type = trim($_POST['hall_type'] ?? '');

    if ($name === '') {
        $errors[] = 'Укажите название зала.';
    }
    if ($rows_count <= 0) {
        $errors[] = 'Укажите корректное количество рядов.';
    }
    if ($seats_per_row <= 0) {
        $errors[] = 'Укажите корректное количество мест в ряду.';
    }
    if ($hall_type === '') {
        $errors[] = 'Укажите тип зала.';
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare("
            INSERT INTO halls (name, rows_count, seats_per_row, hall_type)
            VALUES (?, ?, ?, ?)
        ");
        $stmt->execute([$name, $rows_count, $seats_per_row, $hall_type]);

        $success = 'Зал успешно добавлен.';
        $name = '';
        $rows_count = 0;
        $seats_per_row = 0;
        $hall_type = '';
    }
}
?>

<?php require_once '../includes/header.php'; ?>

<section class="info">
    <h2>Добавить зал</h2>
    <p><a href="halls.php">← Вернуться к списку залов</a></p>

    <?php if ($errors): ?>
        <div style="background: #ffebee; color: #c62828; padding: 12px; border-radius: 6px; margin-bottom: 16px;">
            <ul style="margin: 0; padding-left: 20px;">
                <?php foreach ($errors as $error): ?>
                    <li><?= htmlspecialchars($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <?php if ($success): ?>
        <div style="background: #e8f5e9; color: #2e7d32; padding: 12px; border-radius: 6px; margin-bottom: 16px;">
            <?= htmlspecialchars($success) ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="add_hall.php" style="max-width: 500px;">
        <div style="margin-bottom: 12px;">
            <label for="name">Название зала *</label><br>
            <input type="text" id="name" name="name" value="<?= htmlspecialchars($name ?? '') ?>" required
                   style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
        </div>

        <div style="margin-bottom: 12px;">
            <label for="rows_count">Количество рядов *</label><br>
            <input type="number" id="rows_count" name="rows_count" value="<?= htmlspecialchars($rows_count ?? '') ?>" min="1" required
                   style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
        </div>

        <div style="margin-bottom: 12px;">
            <label for="seats_per_row">Мест в ряду *</label><br>
            <input type="number" id="seats_per_row" name="seats_per_row" value="<?= htmlspecialchars($seats_per_row ?? '') ?>" min="1" required
                   style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
        </div>

        <div style="margin-bottom: 12px;">
            <label for="hall_type">Тип зала *</label><br>
            <input type="text" id="hall_type" name="hall_type" value="<?= htmlspecialchars($hall_type ?? '') ?>" required
                   style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
        </div>

        <button type="submit" class="btn-primary">Добавить зал</button>
    </form>
</section>

<?php require_once '../includes/footer.php'; ?>