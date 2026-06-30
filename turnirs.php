<?php
session_start();
$token = 'RWcOpxN5ypzNtIZSxSLlKBttDRFtzqFXbYfX_FP5bOMGrmpsJEM';

$url = 'https://api.pandascore.co/videogames?token=' . $token;

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Accept: application/json']);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
$response = curl_exec($ch);
curl_close($ch);

$games = json_decode($response, true);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Турниры - Sports Training Hub</title>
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
                    <li><a href="turnirs.php" class="active">Турниры</a></li>
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <li><a href="profile.php"><?= htmlspecialchars($_SESSION['user_name'] ?? 'Профиль') ?></a></li>
                        <li><a href="logout.php" class="btn-logout">Выйти</a></li>
                    <?php else: ?>
                        <li><a href="login.php" class="btn-login">Войти</a></li>
                        <li><a href="registrazia.php" class="btn-register">Регистрация</a></li>
                    <?php endif; ?>
                </ul>
            </nav>
        </div>
    </header>

    <section class="tournaments-list">
        <div class="container">
            <h2 class="section-title">Игры из PandaScore API</h2>

            <?php if (is_array($games) && count($games) > 0 && !isset($games['error'])): ?>
                <div class="games-grid" style="grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));">
                    <?php 
                    $count = 0;
                    foreach ($games as $game): 
                        if ($count >= 12) break;
                        $count++;

                        $icons = [
                            'League of Legends' => '🏆',
                            'Counter-Strike' => '🎯',
                            'Dota' => '⚔️',
                            'Valorant' => '🔫',
                            'Mobile Legends' => '📱',
                            'Overwatch' => '🛡️',
                            'Fortnite' => '🎮',
                            'Rainbow Six' => '🎯',
                            'Call of Duty' => '💥',
                            'PUBG' => '🪂'
                        ];
                        $icon = '🎮';
                        foreach ($icons as $key => $emoji) {
                            if (stripos($game['name'], $key) !== false) {
                                $icon = $emoji;
                                break;
                            }
                        }
                    ?>
                    <div class="game-card" style="padding: 20px; text-align: center;">
                        <div class="game-icon" style="font-size: 40px;"><?= $icon ?></div>
                        <h3 style="font-size: 16px; margin-top: 10px;"><?= htmlspecialchars($game['name']) ?></h3>
                        <p style="font-size: 12px; color: #888;">ID: <?= $game['id'] ?></p>
                        <p style="font-size: 12px; color: #666;"><?= htmlspecialchars($game['slug']) ?></p>
                        <?php if (isset($game['leagues']) && count($game['leagues']) > 0): ?>
                            <p style="font-size: 11px; color: #00FFB2; margin-top: 5px;">🏆 <?= count($game['leagues']) ?> лиг</p>
                        <?php endif; ?>
                    </div>
                    <?php endforeach; ?>
                </div>
                <p style="text-align:center; color:#00FFB2; margin-top:20px; font-size:14px;">
                    Данные загружены из PandaScore API (<?= count($games) ?> игр)
                </p>
            <?php else: ?>
                <p style="text-align:center; color:#FF4444;">Не удалось загрузить данные из API</p>
                <?php if (isset($games['error'])): ?>
                    <p style="text-align:center; color:#888;">Ошибка: <?= htmlspecialchars($games['error']) ?></p>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </section>

    <section class="past-tournaments">
        <div class="container">
            <h2 class="section-title">Прошедшие турниры</h2>
            <div class="past-item">
                <div class="past-info">
                    <span class="past-game">👻 Blair</span>
                    <span class="past-date">10.06.2026</span>
                    <span class="past-winner">🏆 Победитель: GhostHunter</span>
                    <span class="past-prize">Приз — 5000 Robux</span>
                </div>
            </div>
            <div class="past-item">
                <div class="past-info">
                    <span class="past-game">🚪 Doors</span>
                    <span class="past-date">05.06.2026</span>
                    <span class="past-winner">🏆 Победитель: SpeedRunner</span>
                    <span class="past-prize">Приз — 3000 Robux</span>
                </div>
            </div>
            <div class="past-item">
                <div class="past-info">
                    <span class="past-game">🐶 Adopt Me</span>
                    <span class="past-date">01.06.2026</span>
                    <span class="past-winner">🏆 Победитель: PetMaster</span>
                    <span class="past-prize">Приз — 2000 Robux</span>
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