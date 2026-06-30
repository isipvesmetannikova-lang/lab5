<?php require_once 'header.php'; ?>

    <section class="page-header">
        <div class="container">
            <h1>Тренеры</h1>
            <p>Выберите своего персонального тренера и начните побеждать!</p>
        </div>
    </section>

    <section class="filters">
        <div class="container">
            <div class="filter-form">
                <select id="gameFilter">
                    <option value="all">Все игры</option>
                    <option value="Adopt Me">Adopt Me</option>
                    <option value="Blair">Blair</option>
                    <option value="Doors">Doors</option>
                </select>
                <select id="ratingFilter">
                    <option value="all">Все рейтинги</option>
                    <option value="4.5">4.5+</option>
                    <option value="4.0">4.0+</option>
                    <option value="3.5">3.5+</option>
                </select>
                <input type="text" id="searchInput" placeholder="Поиск по имени...">
                <button onclick="filterTrainers()">Найти</button>
            </div>
        </div>
    </section>

    <section class="trainers-list">
        <div class="container">
            <div class="trainers-grid">
                <div class="trainer-card" data-game="Adopt Me" data-rating="5.0">
                    <div class="trainer-photo">
                    <img src="photo/тренер1.jpg" alt="ProMax" class="trainer-avatar"></div>
                    <div class="trainer-info">
                        <h3>rabbit_aaaa3</h3>
                        <span class="trainer-game">Adopt Me</span>
                        <span class="trainer-rank">Ранг: Легенда</span>
                        <div class="trainer-rating">⭐ 5.0</div>
                        <div class="trainer-experience">Опыт: 3 года</div>
                        <p class="trainer-desc">"Научу выбивать легендарных петов"</p>
                        <a href="#" class="btn-small">Записаться</a>
                    </div>
                </div>
                <div class="trainer-card" data-game="Blair" data-rating="4.9">
                    <div class="trainer-photo">
                    <img src="photo/тренер2.jpg" alt="ProMax" class="trainer-avatar"></div>
                    <div class="trainer-info">
                        <h3>bobrkurv72</h3>
                        <span class="trainer-game">Blair</span>
                        <span class="trainer-rank">Ранг: Охотник</span>
                        <div class="trainer-rating">⭐ 4.9</div>
                        <div class="trainer-experience">Опыт: 2 года</div>
                        <p class="trainer-desc">"Научу определять любых призраков"</p>
                        <a href="#" class="btn-small">Записаться</a>
                    </div>
                </div>
                <div class="trainer-card" data-game="Doors" data-rating="4.8">
                    <div class="trainer-photo">
                    <img src="photo/тренер3.jpg" alt="ProMax" class="trainer-avatar"></div>
                    <div class="trainer-info">
                        <h3>CMETANKA8642</h3>
                        <span class="trainer-game">Doors</span>
                        <span class="trainer-rank">Ранг: Профи</span>
                        <div class="trainer-rating">⭐ 4.8</div>
                        <div class="trainer-experience">Опыт: 4 года</div>
                        <p class="trainer-desc">"Научу проходить этажи за 5 мин"</p>
                        <a href="#" class="btn-small">Записаться</a>
                    </div>
                </div>
                <div class="trainer-card" data-game="Adopt Me" data-rating="4.6">
                    <div class="trainer-photo">
                    <img src="photo/тренер4.jpg" alt="ProMax" class="trainer-avatar"></div>
                    <div class="trainer-info">
                        <h3>vi_pi04</h3>
                        <span class="trainer-game">Adopt Me</span>
                        <span class="trainer-rank">Ранг: Бог петов</span>
                        <div class="trainer-rating">⭐ 4.9</div>
                        <div class="trainer-experience">Опыт: 1 год</div>
                        <p class="trainer-desc">"Научу собирать легендарные команды"</p>
                        <a href="#" class="btn-small">Записаться</a>
                    </div>
                </div>
                <div class="trainer-card" data-game="Doors" data-rating="4.5">
                    <div class="trainer-photo">
                    <img src="photo/тренер5.jpg" alt="ProMax" class="trainer-avatar"></div>
                    <div class="trainer-info">
                        <h3>COLOHKA8642</h3>
                        <span class="trainer-game">Doors</span>
                        <span class="trainer-rank">Ранг: Легенда</span>
                        <div class="trainer-rating">⭐ 4.5</div>
                        <div class="trainer-experience">Опыт: 2 года</div>
                        <p class="trainer-desc">"Научу побеждать всех сущностей"</p>
                        <a href="#" class="btn-small">Записаться</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

<?php require_once 'footer.php'; ?>