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
    header('Location: index.php');
    exit;
}

$errors = [];
$success = '';

// Обработка формы при отправке
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title       = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $duration    = (int)($_POST['duration'] ?? 0);
    $age_rating  = (int)($_POST['age_rating'] ?? 0);
    $release_date = $_POST['release_date'] ?? '';

    // Валидация
    if ($title === '') {
        $errors[] = 'Укажите название фильма.';
    }
    if ($duration <= 0) {
        $errors[] = 'Укажите корректную длительность (в минутах).';
    }
    if ($age_rating < 0) {
        $errors[] = 'Укажите корректный возрастной рейтинг.';
    }
    if ($release_date === '') {
        $errors[] = 'Укажите дату выхода фильма.';
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare("
            INSERT INTO movies (title, description, duration, age_rating, release_date)
            VALUES (?, ?, ?, ?, ?)
        ");
        $stmt->execute([$title, $description, $duration, $age_rating, $release_date]);

        $success = 'Фильм успешно добавлен.';

        // Очистка формы
        $title = '';
        $description = '';
        $duration = 0;
        $age_rating = 0;
        $release_date = '';
    }
}
?>

<?php require_once '../includes/header.php'; ?>

<section class="info">
    <h2>Административная панель</h2>
    <p><strong>Добро пожаловать, <?= htmlspecialchars($_SESSION['user_name']) ?></strong> (администратор)</p>
</section>

<section class="info">
    <h3>Добавить фильм</h3>

    <p><a href="index.php">← Вернуться к списку фильмов</a></p>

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

    <form method="POST" action="add_movie.php" style="max-width: 500px;">
        <div style="margin-bottom: 12px;">
            <label for="title">Название фильма *</label><br>
            <input 
                type="text" 
                id="title" 
                name="title" 
                value="<?= htmlspecialchars($title ?? '') ?>" 
                required
                style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;"
            >
        </div>

        <div style="margin-bottom: 12px;">
            <label for="description">Описание</label><br>
            <textarea 
                id="description" 
                name="description" 
                rows="4"
                style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;"
            ><?= htmlspecialchars($description ?? '') ?></textarea>
        </div>

        <div style="margin-bottom: 12px;">
            <label for="duration">Длительность (мин) *</label><br>
            <input 
                type="number" 
                id="duration" 
                name="duration" 
                value="<?= htmlspecialchars($duration ?? '') ?>" 
                min="1"
                required
                style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;"
            >
        </div>

        <div style="margin-bottom: 12px;">
            <label for="age_rating">Возрастной рейтинг (0+) *</label><br>
            <input 
                type="number" 
                id="age_rating" 
                name="age_rating" 
                value="<?= htmlspecialchars($age_rating ?? '') ?>" 
                min="0"
                required
                style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;"
            >
        </div>

        <div style="margin-bottom: 12px;">
            <label for="release_date">Дата выхода *</label><br>
            <input 
                type="date" 
                id="release_date" 
                name="release_date" 
                value="<?= htmlspecialchars($release_date ?? '') ?>" 
                required
                style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;"
            >
        </div>

        <div style="margin-top: 16px;">
            <button 
                type="submit" 
                class="btn btn-primary"
                style="padding: 10px 18px; background: #c62828; color: white; border: none; border-radius: 6px; cursor: pointer;"
            >
                Добавить фильм
            </button>
        </div>
    </form>
</section>

<?php require_once '../includes/footer.php'; ?>