<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Кинотеатр</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <header class="site-header">
        <div class="container">
            <h1 class="logo">Кинотеатр</h1>

            <nav class="nav">
                <a href="index.php">Главная</a>
                <a href="poster.php">Афиша</a>
                <a href="schedule.php">Расписание</a>

                <?php if (isset($_SESSION['user_id'])): ?>
                    <a href="cabinet.php">Личный кабинет</a>
                    <a href="logout.php">Выход</a>
                    <span class="user-name">Привет, <?= htmlspecialchars($_SESSION['user_name']) ?></span>
                <?php else: ?>
                    <a href="login.php">Вход</a>
                    <a href="register.php">Регистрация</a>
                <?php endif; ?>
            </nav>
        </div>
    </header>
    <main class="container">