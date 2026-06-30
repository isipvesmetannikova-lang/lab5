<?php
session_start();
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sports Training Hub</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <div class="container header-container">
            <div class="logo">
                <img src="photo/Лого.png" alt="Логотип" class="logo-img">
                <h1>Sports Training Hub</h1>
            </div>
            <nav>
                <ul>
                    <li><a href="index.php">Главная</a></li>
                    <li><a href="treners.php">Тренеры</a></li>
                    <li><a href="otzivi.php">Отзывы</a></li>
                    <li><a href="metodiki.php">Методики</a></li>
                    <li><a href="blog.php">Блог</a></li>
                    <li><a href="turnirs.php">Турниры</a></li>

                    <?php if (isset($_SESSION['user_id'])): ?>
                        <li><a href="profile.php" class="user-name"> <?= htmlspecialchars($_SESSION['user_name'] ?? 'Профиль') ?></a></li>
                        <li><a href="logout.php" class="btn-logout">Выйти</a></li>
                    <?php else: ?>
                        <li><a href="login.php" class="btn-login">Войти</a></li>
                        <li><a href="registrazia.php" class="btn-register">Регистрация</a></li>
                    <?php endif; ?>
                </ul>
            </nav>
        </div>
    </header>