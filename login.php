<?php
session_start();
require_once 'config/db.php';
require_once 'includes/header.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if ($email === '' || $password === '') {
        $message = 'Заполните все поля.';
    } else {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['user_role'] = $user['role'];

            header('Location: cabinet.php');
            exit;
        } else {
            $message = 'Неверный email или пароль.';
        }
    }
}
?>

<section class="info">
    <h2>Вход</h2>

    <?php if ($message): ?>
        <p><strong><?= htmlspecialchars($message) ?></strong></p>
    <?php endif; ?>

    <form method="POST" class="form-box">
        <p>
            <label>Email:</label><br>
            <input type="email" name="email" required>
        </p>

        <p>
            <label>Пароль:</label><br>
            <input type="password" name="password" required>
        </p>

        <p>
            <button type="submit" class="btn">Войти</button>
        </p>
    </form>
</section>

<?php require_once 'includes/footer.php'; ?>