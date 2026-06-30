<?php require_once 'header.php'; ?>

    <section class="banner">
        <div class="container">
            <div class="banner-text">
                <h2>ИГРАЙ КАЖДЫЙ ДЕНЬ — <span>СТАНЬ ЛЕГЕНДОЙ!</span></h2>
            </div>
            <div class="banner-comparison">
                <div class="player-card noob">
                    <img src="photo/главная1.jpg" alt="Новичок" class="player-card-bg">
                    <div class="player-info">
                        <h3>НОВИЧОК 1 LVL</h3>
                        <p>❌ нет скина</p>
                        <p>❌ простой пет</p>
                        <p>❌ 0 достижений</p>
                    </div>
                </div>
                <div class="banner-arrow">
                    <p>Всего несколько тренировок<br>отделяют тебя от этого!</p>
                    <div class="arrow-icon">-></div>
                </div>
                <div class="player-card pro">
                    <img src="photo/главная2.png" alt="Профи" class="player-card-bg">
                    <div class="player-info">
                        <h3>СИГМА 9999 LVL</h3>
                        <p>✅ легендарный скин</p>
                        <p>✅ крутой пет</p>
                        <p>✅ 999 достижений</p>
                    </div>
                </div>
            </div>
            <div class="banner-buttons">
                <a href="treners.php" class="btn btn-primary">Найти тренера</a>
                <a href="#games" class="btn btn-secondary">Выбрать игру</a>
            </div>
        </div>
    </section>

    <section id="games" class="games">
        <div class="container">
            <h2 class="section-title">Популярные дисциплины</h2>
            <div class="games-grid">
                <div class="game-card">
                    <div class="game-icon">🐶</div>
                    <h3>Adopt Me</h3>
                    <p>Тренируйся быстрее качать петов!</p>
                    <a href="treners.php?game=Adopt+Me" class="btn-small">Начать</a>
                </div>
                <div class="game-card">
                    <div class="game-icon">👻</div>
                    <h3>Blair</h3>
                    <p>Узнай всех призраков!</p>
                    <a href="treners.php?game=Blair" class="btn-small">Начать</a>
                </div>
                <div class="game-card">
                    <div class="game-icon">🚪</div>
                    <h3>Doors</h3>
                    <p>Пройди все этажи и стань лучшим!</p>
                    <a href="treners.php?game=Doors" class="btn-small">Начать</a>
                </div>
            </div>
        </div>
    </section>

    <section class="news">
        <div class="container">
            <h2 class="section-title">Новости платформы</h2>
            <div class="news-list">
                <div class="news-item">
                    <span class="news-date">12.07.2026</span>
                    <h3>🔥 Открыт набор на турнир по Blair! Приз — 5000 Robux</h3>
                    <p>Регистрируйся скорее! Турнир состоится 20 июня...</p>
                </div>
                <div class="news-item">
                    <span class="news-date">10.06.2026</span>
                    <h3>📢 Новый тренер по Adopt Me: Легендарный CMETANKA8642!</h3>
                    <p>Опыт 3 года, рейтинг 5.0. Записывайся на тренировку...</p>
                </div>
                <div class="news-item">
                    <span class="news-date">08.06.2026</span>
                    <h3>🏆 Итоги турнира по Doors. Победитель — SpeedRunner!</h3>
                    <p>Поздравляем победителя с заслуженной победой...</p>
                </div>
            </div>
        </div>
    </section>

    <section class="top-trainers">
        <div class="container">
            <h2 class="section-title">Топ тренеров недели</h2>
            <div class="top-trainers-list">
                <div class="top-item">rabbit_aaaa3 — Adopt Me ⭐ 5.0</div>
                <div class="top-item">bobrkurv72 — Blair ⭐ 4.9</div>
                <div class="top-item">CMETANKA8642 — Doors ⭐ 4.8</div>
            </div>
            <div class="trainers-link">
                <a href="treners.php">Смотреть всех тренеров →</a>
            </div>
        </div>
    </section>

<?php require_once 'footer.php'; ?>