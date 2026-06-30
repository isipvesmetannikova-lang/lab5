<?php
session_start();
require_once '../config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

$table = $_GET['table'] ?? 'Пользователи';

// Проверка существования таблицы
$allowed = ['Пользователи', 'Игры', 'Тренеры', 'Отзывы', 'Тренировки', 'Абонементы'];
if (!in_array($table, $allowed)) {
    die('Таблица не найдена');
}

// Определяем структуру таблицы (поля для форм)
$columns = [];
$stmt = $pdo->query("DESCRIBE $table");
$columns = $stmt->fetchAll(PDO::FETCH_COLUMN);

// Получаем данные
$data = $pdo->query("SELECT * FROM $table")->fetchAll(PDO::FETCH_ASSOC);

// Добавление
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add'])) {
    $fields = [];
    $values = [];
    $placeholders = [];
    foreach ($_POST as $key => $value) {
        if ($key != 'add' && $key != 'id') {
            $fields[] = $key;
            $values[] = $value;
            $placeholders[] = '?';
        }
    }
    if (!empty($fields)) {
        $sql = "INSERT INTO $table (" . implode(',', $fields) . ") VALUES (" . implode(',', $placeholders) . ")";
        $stmt = $pdo->prepare($sql);
        $stmt->execute($values);
        header("Location: table.php?table=" . urlencode($table));
        exit;
    }
}

// Удаление
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $id_column = $columns[0]; // первая колонка = id
    $stmt = $pdo->prepare("DELETE FROM $table WHERE $id_column = ?");
    $stmt->execute([$id]);
    header("Location: table.php?table=" . urlencode($table));
    exit;
}

// Редактирование
$edit_row = null;
if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $id_column = $columns[0];
    $stmt = $pdo->prepare("SELECT * FROM $table WHERE $id_column = ?");
    $stmt->execute([$id]);
    $edit_row = $stmt->fetch(PDO::FETCH_ASSOC);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update'])) {
    $id = $_POST['id'];
    $id_column = $columns[0];
    $set = [];
    $values = [];
    foreach ($_POST as $key => $value) {
        if ($key != 'update' && $key != 'id') {
            $set[] = "$key = ?";
            $values[] = $value;
        }
    }
    $values[] = $id;
    $sql = "UPDATE $table SET " . implode(',', $set) . " WHERE $id_column = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute($values);
    header("Location: table.php?table=" . urlencode($table));
    exit;
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $table ?> - Admin</title>
    <link rel="stylesheet" href="../style.css">
    <style>
        .admin-container { max-width: 1200px; margin: 0 auto; padding: 20px; }
        .admin-header { display: flex; justify-content: space-between; align-items: center; background: #1A0F2E; padding: 15px 25px; border-radius: 12px; border: 1px solid #6B21E5; margin-bottom: 25px; }
        .admin-header h1 { color: #00FFB2; font-size: 22px; }
        .table-wrapper { overflow-x: auto; background: rgba(107, 33, 229, 0.04); border: 1px solid #6B21E5; border-radius: 12px; padding: 10px; }
        .data-table { width: 100%; border-collapse: collapse; font-size: 14px; min-width: 500px; }
        .data-table th { background: #1A0F2E; padding: 10px; text-align: left; color: #00FFB2; border-bottom: 2px solid #6B21E5; }
        .data-table td { padding: 8px 10px; border-bottom: 1px solid rgba(107, 33, 229, 0.15); color: #DDDDDD; }
        .data-table tr:hover { background: rgba(107, 33, 229, 0.08); }
        .btn-edit, .btn-delete { border: none; padding: 4px 12px; border-radius: 6px; cursor: pointer; }
        .btn-edit { background: rgba(107, 33, 229, 0.2); color: #FFFFFF; }
        .btn-edit:hover { background: #6B21E5; }
        .btn-delete { background: rgba(255, 68, 68, 0.2); color: #FF4444; }
        .btn-delete:hover { background: #FF4444; color: #FFFFFF; }
        .btn-add { background: #6B21E5; border: none; color: #FFFFFF; padding: 8px 18px; border-radius: 8px; cursor: pointer; margin: 10px 0; }
        .btn-add:hover { background: #5A1BC4; }
        .btn-back { background: #1A0F2E; border: 1px solid #6B21E5; color: #FFFFFF; padding: 8px 18px; border-radius: 8px; text-decoration: none; display: inline-block; }
        .btn-back:hover { background: #6B21E5; }
        .form-modal { background: #1A0F2E; border: 1px solid #6B21E5; border-radius: 12px; padding: 20px; max-width: 500px; margin: 15px auto; }
        .form-modal input, .form-modal select, .form-modal textarea { width: 100%; padding: 8px; border-radius: 6px; border: 1px solid #6B21E5; background: #0F0B1A; color: #FFFFFF; margin-bottom: 8px; }
        .form-modal label { color: #888; display: block; margin-bottom: 3px; font-size: 13px; }
        .form-modal .btn-submit { background: #6B21E5; border: none; color: #FFFFFF; padding: 10px; border-radius: 8px; cursor: pointer; width: 100%; }
        .form-modal .btn-submit:hover { background: #5A1BC4; }
        .btn-cancel { display: block; text-align: center; margin-top: 8px; color: #888; font-size: 13px; }
        .admin-actions { display: flex; gap: 10px; flex-wrap: wrap; margin-bottom: 15px; }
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
            <h1><?= $table ?></h1>
            <a href="index.php" class="btn-back">← Назад</a>
        </div>

        <div class="admin-actions">
            <a href="?table=<?= urlencode($table) ?>&add_form=1" class="btn-add">+ Добавить</a>
        </div>

        <!-- Форма добавления -->
        <?php if (isset($_GET['add_form'])): ?>
        <div class="form-modal">
            <h3 style="color:#00FFB2; margin-bottom:10px;">Добавить в <?= $table ?></h3>
            <form method="POST">
                <?php foreach ($columns as $col): ?>
                    <?php if ($col != $columns[0]): // пропускаем ID ?>
                    <label><?= $col ?></label>
                    <input type="text" name="<?= $col ?>" placeholder="<?= $col ?>">
                    <?php endif; ?>
                <?php endforeach; ?>
                <button type="submit" name="add" class="btn-submit">Сохранить</button>
                <a href="?table=<?= urlencode($table) ?>" class="btn-cancel">Отмена</a>
            </form>
        </div>
        <?php endif; ?>

        <!-- Форма редактирования -->
        <?php if (isset($_GET['edit']) && $edit_row): ?>
        <div class="form-modal">
            <h3 style="color:#00FFB2; margin-bottom:10px;">Редактировать</h3>
            <form method="POST">
                <input type="hidden" name="id" value="<?= $edit_row[$columns[0]] ?>">
                <?php foreach ($columns as $col): ?>
                    <?php if ($col != $columns[0]): ?>
                    <label><?= $col ?></label>
                    <input type="text" name="<?= $col ?>" value="<?= htmlspecialchars($edit_row[$col] ?? '') ?>">
                    <?php endif; ?>
                <?php endforeach; ?>
                <button type="submit" name="update" class="btn-submit">Обновить</button>
                <a href="?table=<?= urlencode($table) ?>" class="btn-cancel">Отмена</a>
            </form>
        </div>
        <?php endif; ?>

        <!-- Таблица с данными -->
        <div class="table-wrapper">
            <table class="data-table">
                <thead>
                    <tr>
                        <?php foreach ($columns as $col): ?>
                            <th><?= $col ?></th>
                        <?php endforeach; ?>
                        <th>Действия</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($data) > 0): ?>
                        <?php foreach ($data as $row): ?>
                            <tr>
                                <?php foreach ($columns as $col): ?>
                                    <td><?= htmlspecialchars($row[$col] ?? '—') ?></td>
                                <?php endforeach; ?>
                                <td>
                                    <a href="?table=<?= urlencode($table) ?>&edit=<?= $row[$columns[0]] ?>" class="btn-edit">✏️</a>
                                    <a href="?table=<?= urlencode($table) ?>&delete=<?= $row[$columns[0]] ?>" onclick="return confirm('Удалить?')" class="btn-delete">🗑️</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="100%" style="text-align:center; color:#888; padding:20px;">Нет данных</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <footer>
        <div class="container footer-container">
            <div class="footer-col"><h3>Sports Training Hub</h3><p>Админ-панель</p></div>
        </div>
        <div class="footer-bottom"><p>© 2026 Sports Training Hub</p></div>
    </footer>
</body>
</html>