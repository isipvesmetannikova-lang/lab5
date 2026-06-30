<?php
session_start();
require_once '../config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

// Добавление пользователя
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add'])) {
    $fio = trim($_POST['fio']);
    $email = trim($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $_POST['role'];
    
    $stmt = $pdo->prepare("INSERT INTO Пользователи (ФИО, почта, пароль, роль) VALUES (?, ?, ?, ?)");
    $stmt->execute([$fio, $email, $password, $role]);
    header("Location: users.php");
    exit;
}

// Удаление пользователя
if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM Пользователи WHERE id_пользователи = ?");
    $stmt->execute([$_GET['delete']]);
    header("Location: users.php");
    exit;
}

// Получение данных для редактирования
$edit_user = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM Пользователи WHERE id_пользователи = ?");
    $stmt->execute([$_GET['edit']]);
    $edit_user = $stmt->fetch(PDO::FETCH_ASSOC);
}

// Обновление пользователя
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update'])) {
    $id = $_POST['id'];
    $fio = trim($_POST['fio']);
    $email = trim($_POST['email']);
    $role = $_POST['role'];
    
    $stmt = $pdo->prepare("UPDATE Пользователи SET ФИО = ?, почта = ?, роль = ? WHERE id_пользователи = ?");
    $stmt->execute([$fio, $email, $role, $id]);
    header("Location: users.php");
    exit;
}

$users = $pdo->query("SELECT * FROM Пользователи ORDER BY id_пользователи DESC")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Управление пользователями - Admin</title>
    <link rel="stylesheet" href="../style.css">
    <style>
        .admin-container { max-width: 1200px; margin: 0 auto; padding: 20px; }
        .admin-header { display: flex; justify-content: space-between; align-items: center; background: #1A0F2E; padding: 15px 30px; border-radius: 12px; border: 1px solid #6B21E5; margin-bottom: 30px; }
        .admin-header h1 { color: #00FFB2; font-size: 24px; }
        .admin-header a { color: #FF4444; text-decoration: none; }
        .table-wrapper { overflow-x: auto; background: rgba(107, 33, 229, 0.04); border: 1px solid #6B21E5; border-radius: 12px; padding: 10px; }
        .data-table { width: 100%; border-collapse: collapse; font-size: 14px; min-width: 600px; }
        .data-table th { background: #1A0F2E; padding: 12px; text-align: left; color: #00FFB2; border-bottom: 2px solid #6B21E5; }
        .data-table td { padding: 10px 12px; border-bottom: 1px solid rgba(107, 33, 229, 0.15); color: #DDDDDD; }
        .data-table tr:hover { background: rgba(107, 33, 229, 0.08); }
        .btn-edit { background: rgba(107, 33, 229, 0.2); border: none; color: #FFFFFF; padding: 5px 12px; border-radius: 8px; cursor: pointer; }
        .btn-edit:hover { background: #6B21E5; }
        .btn-delete { background: rgba(255, 68, 68, 0.2); border: none; color: #FF4444; padding: 5px 12px; border-radius: 8px; cursor: pointer; }
        .btn-delete:hover { background: #FF4444; color: #FFFFFF; }
        .btn-add { background: #6B21E5; border: none; color: #FFFFFF; padding: 10px 20px; border-radius: 8px; cursor: pointer; margin: 15px 0; }
        .btn-add:hover { background: #5A1BC4; }
        .btn-back { background: #1A0F2E; border: 1px solid #6B21E5; color: #FFFFFF; padding: 10px 20px; border-radius: 8px; cursor: pointer; text-decoration: none; display: inline-block; }
        .btn-back:hover { background: #6B21E5; }
        .form-modal { background: #1A0F2E; border: 1px solid #6B21E5; border-radius: 12px; padding: 30px; max-width: 500px; margin: 20px auto; }
        .form-modal input, .form-modal select { width: 100%; padding: 10px; border-radius: 8px; border: 1px solid #6B21E5; background: #0F0B1A; color: #FFFFFF; margin-bottom: 10px; }
        .form-modal label { color: #888; display: block; margin-bottom: 5px; }
        .form-modal .btn-submit { background: #6B21E5; border: none; color: #FFFFFF; padding: 12px; border-radius: 8px; cursor: pointer; width: 100%; }
        .form-modal .btn-submit:hover { background: #5A1BC4; }
        .role-admin { color: #FF6B6B; font-weight: bold; }
        .role-user { color: #A8A8A8; }
        .role-trainer { color: #4ECDC4; font-weight: bold; }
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
            <h1>Управление пользователями</h1>
            <a href="index.php">← Назад</a>
        </div>

        <a href="?add_form=1" class="btn-add">+ Добавить пользователя</a>

        <?php if (isset($_GET['add_form'])): ?>
        <div class="form-modal">
            <h3 style="color:#00FFB2; margin-bottom:15px;">Добавить пользователя</h3>
            <form method="POST">
                <label>ФИО</label>
                <input type="text" name="fio" required>
                <label>Email</label>
                <input type="email" name="email" required>
                <label>Пароль</label>
                <input type="password" name="password" required>
                <label>Роль</label>
                <select name="role">
                    <option value="user">Пользователь</option>
                    <option value="trainer">Тренер</option>
                    <option value="admin">Администратор</option>
                </select>
                <button type="submit" name="add" class="btn-submit">Сохранить</button>
                <a href="users.php" style="display:block; text-align:center; margin-top:10px; color:#888;">Отмена</a>
            </form>
        </div>
        <?php endif; ?>

        <?php if (isset($_GET['edit'])): ?>
        <div class="form-modal">
            <h3 style="color:#00FFB2; margin-bottom:15px;">Редактировать пользователя</h3>
            <form method="POST">
                <input type="hidden" name="id" value="<?= $edit_user['id_пользователи'] ?>">
                <label>ФИО</label>
                <input type="text" name="fio" value="<?= htmlspecialchars($edit_user['ФИО']) ?>" required>
                <label>Email</label>
                <input type="email" name="email" value="<?= htmlspecialchars($edit_user['почта']) ?>" required>
                <label>Роль</label>
                <select name="role">
                    <option value="user" <?= $edit_user['роль'] == 'user' ? 'selected' : '' ?>>Пользователь</option>
                    <option value="trainer" <?= $edit_user['роль'] == 'trainer' ? 'selected' : '' ?>>Тренер</option>
                    <option value="admin" <?= $edit_user['роль'] == 'admin' ? 'selected' : '' ?>>Администратор</option>
                </select>
                <button type="submit" name="update" class="btn-submit">Обновить</button>
                <a href="users.php" style="display:block; text-align:center; margin-top:10px; color:#888;">Отмена</a>
            </form>
        </div>
        <?php endif; ?>

        <div class="table-wrapper">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>ФИО</th>
                        <th>Email</th>
                        <th>Роль</th>
                        <th>Действия</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $user): ?>
                    <tr>
                        <td><?= $user['id_пользователи'] ?></td>
                        <td><?= htmlspecialchars($user['ФИО']) ?></td>
                        <td><?= htmlspecialchars($user['почта']) ?></td>
                        <td>
                            <?php if ($user['роль'] == 'admin'): ?>
                                <span class="role-admin">Администратор</span>
                            <?php elseif ($user['роль'] == 'trainer'): ?>
                                <span class="role-trainer">Тренер</span>
                            <?php else: ?>
                                <span class="role-user">Пользователь</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <a href="?edit=<?= $user['id_пользователи'] ?>" class="btn-edit">✏️</a>
                            <a href="?delete=<?= $user['id_пользователи'] ?>" onclick="return confirm('Удалить пользователя?')" class="btn-delete">🗑️</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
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