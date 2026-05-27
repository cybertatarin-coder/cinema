<?php
require_once 'config/db.php';
require_once 'includes/header.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if ($name === '' || $email === '' || $password === '') {
        $message = 'Заполните все поля.';
    } else {
        $checkStmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $checkStmt->execute([$email]);
        $existingUser = $checkStmt->fetch();

        if ($existingUser) {
            $message = 'Пользователь с таким email уже существует.';
        } else {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $pdo->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
            $stmt->execute([$name, $email, $hashedPassword]);

            $message = 'Регистрация прошла успешно.';
        }
    }
}
?>

<section class="info">
    <h2>Регистрация</h2>

    <?php if ($message): ?>
        <p><strong><?= htmlspecialchars($message) ?></strong></p>
    <?php endif; ?>

    <form method="POST" class="form-box">
        <p>
            <label>Имя:</label><br>
            <input type="text" name="name" required>
        </p>

        <p>
            <label>Email:</label><br>
            <input type="email" name="email" required>
        </p>

        <p>
            <label>Пароль:</label><br>
            <input type="password" name="password" required>
        </p>

        <p>
            <button type="submit" class="btn">Зарегистрироваться</button>
        </p>
    </form>
</section>

<?php require_once 'includes/footer.php'; ?>