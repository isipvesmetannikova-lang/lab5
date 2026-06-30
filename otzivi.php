<?php require_once 'header.php'; ?>
    <section class="page-header">
        <div class="container">
            <h1>Отзывы</h1>
            <p>Что говорят наши пользователи о платформе и тренерах</p>
        </div>
    </section>

    <section class="rating-summary">
        <div class="container">
            <div class="rating-card">
                <div class="rating-big">⭐ 4.8</div>
                <p>на основе 127 отзывов</p>
            </div>
        </div>
    </section>

    <section class="reviews-list">
        <div class="container">
            <div class="review-item">
                <div class="review-header">
                    <div class="review-user">NoobMaster</div>
                    <div class="review-rating">⭐⭐⭐⭐⭐ 5.0</div>
                    <div class="review-date">12.06.2026</div>
                </div>
                <div class="review-body">
                    <p>"Тренер rabbit_aaaa3 научил меня выбивать легендарных петов за 3 дня! Очень рекомендую!"</p>
                    <span class="review-trainer">Тренер: rabbit_aaaa3</span>
                </div>
            </div>

            <div class="review-item">
                <div class="review-header">
                    <div class="review-user">GhostSlayer</div>
                    <div class="review-rating">⭐⭐⭐⭐⭐ 5.0</div>
                    <div class="review-date">10.06.2026</div>
                </div>
                <div class="review-body">
                    <p>"bobrkurv72 — лучший тренер по Blair! Научил определять всех призраков за неделю. Теперь я прохожу этажи без проблем!"</p>
                    <span class="review-trainer">Тренер: bobrkurv72</span>
                </div>
            </div>

            <div class="review-item">
                <div class="review-header">
                    <div class="review-user">gamer228</div>
                    <div class="review-rating">⭐⭐⭐⭐ 4.5</div>
                    <div class="review-date">08.06.2026</div>
                </div>
                <div class="review-body">
                    <p>"Хороший сайт, удобно искать тренеров. Цены адекватные. Тренируюсь по Doors и Adopt Me. Всё нравится!"</p>
                </div>
            </div>

            <div class="review-item">
                <div class="review-header">
                    <div class="review-user">NoobKiller</div>
                    <div class="review-rating">⭐⭐⭐⭐⭐ 5.0</div>
                    <div class="review-date">05.06.2026</div>
                </div>
                <div class="review-body">
                    <p>"Турнир по Blair был огонь! Организация супер, призы выдали сразу. Победа — 5000 Robux на счёт!"</p>
                    <span class="review-trainer">Тренер: vi_pi04</span>
                </div>
            </div>
        </div>
    </section>

    <section class="add-review">
        <div class="container">
            <h3>Оставить отзыв</h3>
            <form class="review-form">
                <div class="form-row">
                    <select required>
                        <option value="">Выберите тренера</option>
                        <option>rabbit_aaaa3</option>
                        <option>bobrkurv72</option>
                        <option>vi_pi04</option>
                        <option>CMETANKA8642</option>
                    </select>
                    <div class="star-rating">
                        <span>⭐</span>
                        <span>⭐</span>
                        <span>⭐</span>
                        <span>⭐</span>
                        <span>⭐</span>
                    </div>
                </div>
                <textarea placeholder="Напишите ваш отзыв..." rows="4"></textarea>
                <button type="submit" class="btn btn-primary">Опубликовать</button>
            </form>
            <p class="note">* Только для авторизованных пользователей</p>
        </div>
    </section>
<?php require_once 'footer.php'; ?>