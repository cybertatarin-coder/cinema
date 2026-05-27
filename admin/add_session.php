<?php
session_start();
require_once '../config/db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: ../login.php');
    exit;
}

if ($_SESSION['user_role'] !== 'admin') {
    header('Location: sessions.php');
    exit;
}

$errors = [];
$success = '';

$moviesStmt = $pdo->query("SELECT id, title FROM movies ORDER BY title ASC");
$movies = $moviesStmt->fetchAll();

$hallsStmt = $pdo->query("SELECT id, name FROM halls ORDER BY name ASC");
$halls = $hallsStmt->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $movie_id = (int)($_POST['movie_id'] ?? 0);
    $hall_id = (int)($_POST['hall_id'] ?? 0);
    $session_datetime = $_POST['session_datetime'] ?? '';
    $price = (float)($_POST['price'] ?? 0);

    if ($movie_id <= 0) {
        $errors[] = 'Выберите фильм.';
    }
    if ($hall_id <= 0) {
        $errors[] = 'Выберите зал.';
    }
    if ($session_datetime === '') {
        $errors[] = 'Укажите дату и время сеанса.';
    }
    if ($price <= 0) {
        $errors[] = 'Укажите корректную цену.';
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare("
            INSERT INTO sessions (movie_id, hall_id, session_datetime, price)
            VALUES (?, ?, ?, ?)
        ");
        $stmt->execute([$movie_id, $hall_id, $session_datetime, $price]);

        $success = 'Сеанс успешно добавлен.';
    }
}
?>

<?php require_once '../includes/header.php'; ?>

<section class="info">
    <h2>Добавить сеанс</h2>
    <p><a href="sessions.php">← Вернуться к списку сеансов</a></p>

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

    <form method="POST" action="add_session.php" style="max-width: 500px;">
        <div style="margin-bottom: 12px;">
            <label for="movie_id">Фильм *</label><br>
            <select name="movie_id" id="movie_id" required style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
                <option value="">Выберите фильм</option>
                <?php foreach ($movies as $movie): ?>
                    <option value="<?= $movie['id'] ?>"><?= htmlspecialchars($movie['title']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div style="margin-bottom: 12px;">
            <label for="hall_id">Зал *</label><br>
            <select name="hall_id" id="hall_id" required style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
                <option value="">Выберите зал</option>
                <?php foreach ($halls as $hall): ?>
                    <option value="<?= $hall['id'] ?>"><?= htmlspecialchars($hall['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div style="margin-bottom: 12px;">
            <label for="session_datetime">Дата и время *</label><br>
            <input type="datetime-local" id="session_datetime" name="session_datetime" required
                   style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
        </div>

        <div style="margin-bottom: 12px;">
            <label for="price">Цена *</label><br>
            <input type="number" step="0.01" id="price" name="price" min="1" required
                   style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
        </div>

        <button type="submit" class="btn-primary">Добавить сеанс</button>
    </form>
</section>

<?php require_once '../includes/footer.php'; ?>