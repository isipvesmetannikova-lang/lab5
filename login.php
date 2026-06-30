<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
require_once 'config.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        $error = "Заполните все поля";
    } else {
        $stmt = $pdo->prepare("SELECT * FROM пользователи WHERE почта = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['пароль'])) {
            $_SESSION['user_id'] = $user['id_пользователи'];
            $_SESSION['user_name'] = $user['ФИО'];
            $_SESSION['role'] = $user['роль'];
            header("Location: profile.php");
            exit;
        } else {
            $error = "Неверный email или пароль";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Вход - Sports Training Hub</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <div class="container header-container">
            <img src="photo/Лого.png" alt="Логотип" class="logo-img">
            <div class="logo"><h1>Sports Training Hub</h1></div>
            <nav>
                <ul>
                    <li><a href="index.php">Главная</a></li>
                    <li><a href="treners.php">Тренеры</a></li>
                    <li><a href="otzivi.php">Отзывы</a></li>
                    <li><a href="metodiki.php">Методики</a></li>
                    <li><a href="blog.php">Блог</a></li>
                    <li><a href="turnirs.php">Турниры</a></li>
                    <li><a href="registrazia.php">Регистрация</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <section class="auth-section">
        <div class="container auth-container">
            <div class="auth-box">
                <h2>Вход на сайт</h2>

                <?php if ($error): ?>
                    <div style="background:#FF4444;padding:15px;border-radius:8px;margin-bottom:15px;">
                        <p style="color:#fff;margin:0;"><?= htmlspecialchars($error) ?></p>
                    </div>
                <?php endif; ?>

                <form method="POST" class="auth-form">
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="email" placeholder="example@mail.ru" required>
                    </div>
                    <div class="form-group">
                        <label>Пароль</label>
                        <input type="password" name="password" placeholder="••••••••" required>
                    </div>
                    <button type="submit" class="btn btn-primary btn-full">Войти</button>
                </form>
                <div class="auth-links">
                    <a href="registrazia.php">Нет аккаунта? Зарегистрироваться</a>
                    <a href="#">Забыли пароль?</a>
                </div>
            </div>
        </div>
    </section>

    <footer>
        <div class="container footer-container">
            <div class="footer-col">
                <h3>Sports Training Hub</h3>
                <p>Платформа для киберспортивных тренировок</p>
            </div>
            <div class="footer-col">
                <h4>Навигация</h4>
                <a href="index.php">Главная</a>
                <a href="treners.php">Тренеры</a>
                <a href="otzivi.php">Отзывы</a>
                <a href="metodiki.php">Методики</a>
                <a href="blog.php">Блог</a>
                <a href="turnirs.php">Турниры</a>
            </div>
            <div class="footer-col">
                <h4>Контакты</h4>
                <p>support@esports-training.ru</p>
                <p>+7 (999) 123-45-67</p>
            </div>
        </div>
        <div class="footer-bottom">
            <p>© 2026 Sports Training Hub. Все права защищены.</p>
        </div>
    </footer>

    <script src="script.js"></script>
</body>
</html>