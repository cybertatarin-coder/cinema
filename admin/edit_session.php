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

$sessionId = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($sessionId <= 0) {
    echo '<h2>Ошибка</h2><p>Неверный ID сеанса.</p><a href="sessions.php">← Назад</a>';
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM sessions WHERE id = ?");
$stmt->execute([$sessionId]);
$session = $stmt->fetch();

if (!$session) {
    echo '<h2>Ошибка</h2><p>Сеанс не найден.</p><a href="sessions.php">← Назад</a>';
    exit;
}

$moviesStmt = $pdo->query("SELECT id, title FROM movies ORDER BY title ASC");
$movies = $moviesStmt->fetchAll();

$hallsStmt = $pdo->query("SELECT id, name FROM halls ORDER BY name ASC");
$halls = $hallsStmt->fetchAll();

$errors = [];
$success = '';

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
            UPDATE sessions
            SET movie_id = ?, hall_id = ?, session_datetime = ?, price = ?
            WHERE id = ?
        ");
        $stmt->execute([$movie_id, $hall_id, $session_datetime, $price, $sessionId]);

        $success = 'Сеанс успешно обновлён.';

        $session['movie_id'] = $movie_id;
        $session['hall_id'] = $hall_id;
        $session['session_datetime'] = $session_datetime;
        $session['price'] = $price;
    }
}
?>

<?php require_once '../includes/header.php'; ?>

<section class="info">
    <h2>Редактировать сеанс</h2>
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

    <form method="POST" action="edit_session.php?id=<?= $sessionId ?>" style="max-width: 500px;">
        <div style="margin-bottom: 12px;">
            <label for="movie_id">Фильм *</label><br>
            <select name="movie_id" id="movie_id" required style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
                <?php foreach ($movies as $movie): ?>
                    <option value="<?= $movie['id'] ?>" <?= $movie['id'] == $session['movie_id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($movie['title']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div style="margin-bottom: 12px;">
            <label for="hall_id">Зал *</label><br>
            <select name="hall_id" id="hall_id" required style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
                <?php foreach ($halls as $hall): ?>
                    <option value="<?= $hall['id'] ?>" <?= $hall['id'] == $session['hall_id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($hall['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div style="margin-bottom: 12px;">
            <label for="session_datetime">Дата и время *</label><br>
            <input type="datetime-local" id="session_datetime" name="session_datetime"
                   value="<?= date('Y-m-d\TH:i', strtotime($session['session_datetime'])) ?>" required
                   style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
        </div>

        <div style="margin-bottom: 12px;">
            <label for="price">Цена *</label><br>
            <input type="number" step="0.01" id="price" name="price" min="1"
                   value="<?= htmlspecialchars($session['price']) ?>" required
                   style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
        </div>

        <button type="submit" class="btn-primary">Сохранить изменения</button>
    </form>
</section>

<?php require_once '../includes/footer.php'; ?>