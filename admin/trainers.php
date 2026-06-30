<?php
session_start();
require_once '../config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

$available_views = [
    'Активные тренеры' => 'Тренеры с рейтингом >= 4.0',
    'Тренеры по игре' => 'Тренеры по игре Blair',
    'Активные абонементы' => 'Студенты с активными абонементами',
    'Тренеры высокого ранга' => 'Тренеры с рейтингом >= 4.5',
    'Популярные игры' => 'Игры по количеству тренеров'
];

$selected_view = $_GET['view'] ?? key($available_views);
$view_data = [];

if (isset($available_views[$selected_view])) {
    try {
        $stmt = $pdo->query("SELECT * FROM $selected_view");
        $view_data = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        $view_data = [];
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Представления - Admin</title>
    <link rel="stylesheet" href="../style.css">
    <style>
        .admin-container { max-width: 1200px; margin: 0 auto; padding: 20px; }
        .admin-header { display: flex; justify-content: space-between; align-items: center; background: #1A0F2E; padding: 15px 30px; border-radius: 12px; border: 1px solid #6B21E5; margin-bottom: 30px; }
        .admin-header h1 { color: #00FFB2; font-size: 24px; }
        .admin-header a { color: #FF4444; text-decoration: none; }
        .view-selector { display: flex; flex-wrap: wrap; gap: 10px; margin-bottom: 20px; }
        .view-selector a { background: #1A0F2E; padding: 10px 20px; border-radius: 8px; color: #FFFFFF; text-decoration: none; border: 1px solid #6B21E5; transition: 0.3s; }
        .view-selector a:hover { background: #6B21E5; }
        .view-selector a.active { background: #6B21E5; }
        .table-wrapper { overflow-x: auto; background: rgba(107, 33, 229, 0.04); border: 1px solid #6B21E5; border-radius: 12px; padding: 10px; }
        .data-table { width: 100%; border-collapse: collapse; font-size: 14px; min-width: 600px; }
        .data-table th { background: #1A0F2E; padding: 12px; text-align: left; color: #FFD700; border-bottom: 2px solid #6B21E5; }
        .data-table td { padding: 10px 12px; border-bottom: 1px solid rgba(107, 33, 229, 0.15); color: #DDDDDD; }
        .data-table tr:hover { background: rgba(107, 33, 229, 0.08); }
        .view-desc { color: #888; font-style: italic; margin-bottom: 15px; }
        .no-data { color: #888; text-align: center; padding: 30px; }
    </style>
</head>
<body>
    <header>
        <div class="container header-container">
            <img src="лого1.png" alt="Логотип" class="logo-img">
            <div class="logo"><h1>Sports Training Hub</h1></div>
            <nav>
                <ul>
                    <li><a href="index.php">Админ-панель</a></li>
                    <li><a href="../logout.php" class="btn-logout">Выйти</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <div class="admin-container">
        <div class="admin-header">
            <h1>Представления (VIEW)</h1>
            <a href="index.php">← Назад</a>
        </div>

        <div class="view-selector">
            <?php foreach ($available_views as $view_name => $desc): ?>
                <a href="?view=<?= urlencode($view_name) ?>" class="<?= $selected_view == $view_name ? 'active' : '' ?>">
                    <?= $view_name ?>
                </a>
            <?php endforeach; ?>
        </div>

        <h2 style="color:#00FFB2;"><?= $selected_view ?></h2>
        <p class="view-desc"><?= $available_views[$selected_view] ?></p>

        <div class="table-wrapper">
            <?php if (count($view_data) > 0): ?>
                <table class="data-table">
                    <thead>
                        <tr>
                            <?php foreach (array_keys($view_data[0]) as $column): ?>
                                <th><?= htmlspecialchars($column) ?></th>
                            <?php endforeach; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($view_data as $row): ?>
                            <tr>
                                <?php foreach ($row as $value): ?>
                                    <td><?= htmlspecialchars($value ?? '—') ?></td>
                                <?php endforeach; ?>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p class="no-data">Нет данных в представлении <?= $selected_view ?></p>
            <?php endif; ?>
        </div>
    </div>

    <footer>
        <div class="container footer-container">
            <div class="footer-col">
                <h3>Sports Training Hub</h3>
                <p>Административная панель</p>
            </div>
        </div>
        <div class="footer-bottom">
            <p>© 2026 Sports Training Hub. Все права защищены.</p>
        </div>
    </footer>
</body>
</html>