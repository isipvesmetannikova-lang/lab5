<?php
session_start();
require_once '../config.php';

// Проверка, что пользователь админ
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

// Получаем количество записей в каждой таблице
$tables = ['Пользователи', 'Игры', 'Тренеры', 'Отзывы', 'Тренировки', 'Абонементы'];
$counts = [];
foreach ($tables as $table) {
    $stmt = $pdo->query("SELECT COUNT(*) FROM $table");
    $counts[$table] = $stmt->fetchColumn();
}

// Получаем количество представлений
$views = ['Активные тренеры', 'Тренеры по игре', 'Активные абонементы', 'Тренеры высокого ранга', 'Популярные игры'];
$view_counts = [];
foreach ($views as $view) {
    try {
        $stmt = $pdo->query("SELECT COUNT(*) FROM $view");
        $view_counts[$view] = $stmt->fetchColumn();
    } catch (PDOException $e) {
        $view_counts[$view] = '—';
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Админ-панель - Sports Training Hub</title>
    <link rel="stylesheet" href="../style.css">
    <style>
        .admin-container { max-width: 1200px; margin: 0 auto; padding: 20px; }
        .admin-header { display: flex; justify-content: space-between; align-items: center; background: #1A0F2E; padding: 15px 30px; border-radius: 12px; border: 1px solid #6B21E5; margin-bottom: 30px; }
        .admin-header h1 { color: #00FFB2; font-size: 24px; }
        .admin-header a { color: #FF4444; text-decoration: none; }
        .admin-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 30px; }
        .admin-card { background: rgba(107, 33, 229, 0.1); border: 1px solid #6B21E5; border-radius: 12px; padding: 20px; text-align: center; transition: 0.3s; }
        .admin-card:hover { transform: translateY(-5px); box-shadow: 0 10px 30px rgba(107, 33, 229, 0.2); }
        .admin-card h3 { font-size: 14px; color: #888; margin-bottom: 5px; }
        .admin-card .number { font-size: 36px; font-weight: bold; color: #00FFB2; }
        .admin-card a { display: inline-block; margin-top: 10px; color: #00FFB2; font-size: 13px; }
        .admin-card.view-card { border-color: #00FFB2; }
        .admin-card.view-card .number { color: #FFD700; }
        .admin-nav { display: flex; flex-wrap: wrap; gap: 10px; padding: 15px 0; border-top: 1px solid #6B21E5; margin-top: 20px; }
        .admin-nav a { background: #1A0F2E; padding: 10px 20px; border-radius: 8px; color: #FFFFFF; text-decoration: none; border: 1px solid #6B21E5; transition: 0.3s; }
        .admin-nav a:hover { background: #6B21E5; }
        .admin-nav a.active { background: #6B21E5; }
    </style>
</head>
<body>
    <header>
        <div class="container header-container">
            <img src="лого1.png" alt="Логотип" class="logo-img">
            <div class="logo"><h1>Sports Training Hub</h1></div>
            <nav>
                <ul>
                    <li><a href="../index.php">На сайт</a></li>
                    <li><a href="../logout.php" class="btn-logout">Выйти</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <div class="admin-container">
        <div class="admin-header">
            <h1>Административная панель</h1>
            <p style="color:#888;">Привет, <?= htmlspecialchars($_SESSION['user_name']) ?>!</p>
        </div>

        <div class="admin-grid">
            <?php foreach ($tables as $table): ?>
            <div class="admin-card">
                <div class="number"><?= $counts[$table] ?></div>
                <div style="font-size:13px; color:#888;"><?= $table ?></div>
                <a href="table.php?table=<?= urlencode($table) ?>">Управлять →</a>
            </div>
            <?php endforeach; ?>
        </div>

        <h2 style="color:#00FFB2; margin-bottom:15px;">Представления</h2>
        <div class="admin-grid">
            <?php foreach ($views as $view): ?>
            <div class="admin-card view-card">
                <h3><?= $view ?></h3>
                <div class="number"><?= $view_counts[$view] ?></div>
                <a href="views.php?view=<?= urlencode($view) ?>">Просмотр →</a>
            </div>
            <?php endforeach; ?>
        </div>

        <div class="admin-nav">
            <a href="users.php">Пользователи</a>
            <a href="trainers.php">Тренеры</a>
            <a href="views.php" class="active">Представления</a>
        </div>
    </div>

    <footer>
        <div class="container footer-container">
            <div class="footer-col">
                <h3>Sports Training Hub</h3>
                <p>Административная панель</p>
            </div>
            <div class="footer-col">
                <h4>Навигация</h4>
                <a href="../index.php">На сайт</a>
                <a href="../logout.php">Выйти</a>
            </div>
        </div>
        <div class="footer-bottom">
            <p>© 2026 Sports Training Hub. Все права защищены.</p>
        </div>
    </footer>

    <script src="../script.js"></script>
</body>
</html>