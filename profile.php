<?php
session_start();
require_once 'config.php';
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
$user_id = $_SESSION['user_id'];
$stmt = $pdo->prepare("SELECT * FROM пользователи WHERE id_пользователи = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();
$stmt = $pdo->prepare("SELECT * FROM тренировки WHERE id_пользователи = ?");
$stmt->execute([$user_id]);
$trainings = $stmt->fetchAll();
?>
<?php require_once 'header.php'; ?>
    <section class="page-header">
        <div class="container">
            <h1>Личный кабинет</h1>
            <p>Привет, <?= htmlspecialchars($user['ФИО']) ?>!</p>
        </div>
    </section>
    <section class="profile-content">
        <div class="container">
            <div class="profile-tabs">
                <button class="tab-btn active" data-tab="trainings">Мои тренировки</button>
                <button class="tab-btn" data-tab="progress">Мой прогресс</button>
            </div>
            <div class="tab-content active" id="trainings">
                <?php if (count($trainings) > 0): ?>
                    <?php foreach ($trainings as $training): ?>
                        <div class="training-item">
                            <div class="training-header"><h3><?= htmlspecialchars($training['название']) ?></h3><span class="training-status progress">⏳ В процессе</span></div>
                            <button class="btn-small">Отметить как выполненное</button>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p style="color:#888;">У вас пока нет тренировок</p>
                <?php endif; ?>
            </div>
            <div class="tab-content" id="progress">
                <div class="stats-grid">
                    <div class="stat-card"><h4>Завершено</h4><p class="stat-number">0</p><p>тренировок</p></div>
                    <div class="stat-card"><h4>В процессе</h4><p class="stat-number"><?= count($trainings) ?></p><p>тренировок</p></div>
                </div>
                <div class="profile-info">
                    <h3>Информация</h3>
                    <p>Последний вход: <?= date('d.m.Y', strtotime($user['created_at'] ?? 'now')) ?></p>
                </div>
            </div>
        </div>
    </section>
<?php require_once 'footer.php'; ?>