// ===== МЕНЮ ДЛЯ МОБИЛЬНЫХ =====
document.addEventListener('DOMContentLoaded', function() {
    const menuToggle = document.getElementById('menuToggle');
    const nav = document.querySelector('nav ul');

    if (menuToggle) {
        menuToggle.addEventListener('click', function() {
            nav.classList.toggle('open');
        });
    }

    // ===== ЗВЁЗДЫ В ОТЗЫВАХ =====
    const stars = document.querySelectorAll('.star-rating span');
    let selectedRating = 0;

    stars.forEach((star, index) => {
        star.addEventListener('click', function() {
            selectedRating = index + 1;
            stars.forEach((s, i) => {
                s.style.color = i < selectedRating ? '#FFD700' : '#444';
            });
        });

        star.addEventListener('mouseenter', function() {
            stars.forEach((s, i) => {
                s.style.color = i <= index ? '#FFD700' : '#444';
            });
        });

        star.addEventListener('mouseleave', function() {
            stars.forEach((s, i) => {
                s.style.color = i < selectedRating ? '#FFD700' : '#444';
            });
        });
    });

    // ===== ВКЛАДКИ В ПРОФИЛЕ =====
    const tabBtns = document.querySelectorAll('.tab-btn');
    const tabContents = document.querySelectorAll('.tab-content');

    tabBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            const tabId = this.dataset.tab;

            tabBtns.forEach(b => b.classList.remove('active'));
            tabContents.forEach(c => c.classList.remove('active'));

            this.classList.add('active');
            document.getElementById(tabId).classList.add('active');
        });
    });

    // ===== ФИЛЬТР ТРЕНЕРОВ =====
    window.filterTrainers = function() {
        const game = document.getElementById('gameFilter').value;
        const rating = document.getElementById('ratingFilter').value;
        const search = document.getElementById('searchInput').value.toLowerCase();

        const cards = document.querySelectorAll('.trainer-card');

        cards.forEach(card => {
            const cardGame = card.dataset.game;
            const cardRating = parseFloat(card.dataset.rating);
            const cardName = card.querySelector('h3').textContent.toLowerCase();

            let show = true;

            if (game !== 'all' && cardGame !== game) show = false;
            if (rating !== 'all' && cardRating < parseFloat(rating)) show = false;
            if (search && !cardName.includes(search)) show = false;

            card.style.display = show ? 'flex' : 'none';
        });
    };

    // ===== ПЛАВНАЯ ПРОКРУТКА =====
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                e.preventDefault();
                target.scrollIntoView({ behavior: 'smooth' });
            }
        });
    });

    // ===== ПОКАЗАТЬ/СКРЫТЬ ПАРОЛЬ =====
    document.querySelectorAll('.show-password').forEach(el => {
        el.addEventListener('click', function() {
            const input = this.parentElement.querySelector('input');
            if (input) {
                input.type = input.type === 'password' ? 'text' : 'password';
            }
        });
    });

    console.log('🚀 eSports Training Hub загружен!');
});