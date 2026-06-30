<?php
session_start();
require_once 'config.php';

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $surname = trim($_POST['surname'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $game_nick = trim($_POST['game_nick'] ?? '');
    $main_game = trim($_POST['main_game'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';

    if (strlen($name) < 2) $errors[] = "Имя должно быть не менее 2 символов";
    if (strlen($surname) < 2) $errors[] = "Фамилия должна быть не менее 2 символов";
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Введите корректный email";
    if (strlen($password) < 6) $errors[] = "Пароль должен быть не менее 6 символов";
    if ($password !== $confirm) $errors[] = "Пароли не совпадают";

    if (empty($errors)) {
        $stmt = $pdo->prepare("SELECT * FROM пользователи WHERE почта = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $errors[] = "Пользователь с таким email уже существует";
        }
    }

    if (empty($errors)) {
        $hashed = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("INSERT INTO пользователи (ФИО, почта, пароль, роль) VALUES (?, ?, ?, 'user')");
        $stmt->execute([$name . ' ' . $surname, $email, $hashed]);
        header("Location: login.php?registered=1");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Регистрация - Sports Training Hub</title>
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
                    <li><a href="login.php">Войти</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <section class="auth-section">
        <div class="container auth-container">
            <div class="auth-box">
                <h2>Регистрация на платформе</h2>

                <?php if (!empty($errors)): ?>
                    <div style="background:#FF4444;padding:15px;border-radius:8px;margin-bottom:15px;">
                        <?php foreach ($errors as $error): ?>
                            <p style="color:#fff;margin:0;"><?= htmlspecialchars($error) ?></p>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <form method="POST" class="auth-form">
                    <div class="form-row-2">
                        <div class="form-group">
                            <label>Имя *</label>
                            <input type="text" name="name" placeholder="Иван" required>
                        </div>
                        <div class="form-group">
                            <label>Фамилия *</label>
                            <input type="text" name="surname" placeholder="Петров" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Email *</label>
                        <input type="email" name="email" placeholder="example@mail.ru" required>
                    </div>
                    <div class="form-group">
                        <label>Телефон</label>
                        <input type="tel" name="phone" placeholder="+7 (___) ___-__-__">
                    </div>
                    <div class="form-group">
                        <label>Игровой ник</label>
                        <input type="text" name="game_nick" placeholder="NoobMaster">
                    </div>
                    <div class="form-group">
                        <label>Основная игра</label>
                        <select name="main_game">
                            <option value="">Выберите игру</option>
                            <option>Adopt Me</option>
                            <option>Blair</option>
                            <option>Doors</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Пароль *</label>
                        <input type="password" name="password" placeholder="не менее 6 символов" required>
                    </div>
                    <div class="form-group">
                        <label>Подтверждение пароля *</label>
                        <input type="password" name="confirm_password" placeholder="••••••••" required>
                    </div>
                    <button type="submit" class="btn btn-primary btn-full">Зарегистрироваться</button>
                </form>
                <div class="auth-links">
                    <a href="login.php">Уже есть аккаунт? Войти</a>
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