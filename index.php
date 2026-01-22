<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Интернет-магазин | DigitalPlay </title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <!-- Шапка -->
    <header class="header">
        <div class="container">
            <div class="logo">
                <div class="logo-img">
                    <img style="width: 100px;height: 100px;"; src="картинка\cf46d9d80674fb5140342ae0d9f74850-no-bg-preview (carve.photos).png">
                </div>
                <h1>Digital<span>Play</span></h1>
                <div class="shap">
                <a href="catalog.php">каталог</a>
                </div>
            </div>
        </div>
    </header>

    <!-- Слайдер акций и новинок -->
    <section class="slider-main">
        <div class="container">
            <h2><span class="neon-text green">Акции и новинки</span></h2>
            <div class="slider">
                <div class="slide blue-gradient">🔥 Новинка 1</div>
                <div class="slide purple-gradient">⚡ Акция 1</div>
                <div class="slide green-gradient">🎁 Новинка 2</div>
                <div class="slide blue-gradient">💥 Акция 2</div>
            </div>
        </div>
    </section>

    <!-- Слайдер категорий -->
    <section class="categories">
        <div class="container">
            <h2><span class="neon-text purple">Категории товаров</span></h2>
            <div class="slider">
                <div class="category cyan-border">🎮 Выживание</div>
                <div class="category purple-border">🎮 Стратегия</div>
                <div class="category green-border">🎮 Экшен</div>
                <div class="category blue-border">🎮 Кооператив</div>
                <div class="category cyan-border">🎮 Строительство и колонизация</div>
                <div class="category purple-border">🎮 Научная фантастика</div>
                <div class="category green-border">🎮 Ролевые</div>
                <div class="category blue-border">🎮 Хоррор</div>
                <div class="category cyan-border">🎮 Симулятор</div>
                <div class="category purple-border">🎮 Открытый мир</div>
                <div class="category green-border">🎮 Визуальные новеллы</div>
                <div class="category blue-border">🎮 Шутеры</div>
            </div>
        </div>
    </section>

    <!-- Слайдер скидок и мероприятий -->
    <section class="discounts">
        <div class="container">
            <h2><span class="neon-text blue">Скидки и мероприятия</span></h2>
            <div class="slider">
                <div class="discount discount-green">🎯 Скидка 50%</div>
                <div class="discount discount-purple">✨ Акция недели</div>
                <div class="discount discount-cyan">🔥 Распродажа</div>
                <div class="discount discount-blue">⚡ Спецпредложение</div>
            </div>
        </div>
    </section>

    <!-- Три блока товаров -->
    <section class="product-sections">
        <div class="container">
            <div class="product-block block-green">
                <h3><i class="fas fa-fire neon-green"></i> <span class="neon-text green">Популярные</span></h3>
                <div class="products">
                    <div class="product product-hover">🔥 Популярный товар 1</div>
                    <div class="product product-hover">🔥 Популярный товар 2</div>
                    <div class="product product-hover">🔥 Популярный товар 3</div>
                </div>
            </div>
            
            <div class="product-block block-purple">
                <h3><i class="fas fa-star neon-purple"></i> <span class="neon-text purple">Лучшие по оценкам</span></h3>
                <div class="products">
                    <div class="product product-hover">⭐ Высокооцененный товар 1</div>
                    <div class="product product-hover">⭐ Высокооцененный товар 2</div>
                    <div class="product product-hover">⭐ Высокооцененный товар 3</div>
                </div>
            </div>
            
            <div class="product-block block-blue">
                <h3><i class="fas fa-heart neon-blue"></i> <span class="neon-text blue">Лидеры списков желаемого</span></h3>
                <div class="products">
                    <div class="product product-hover">❤️ Желанный товар 1</div>
                    <div class="product product-hover">❤️ Желанный товар 2</div>
                    <div class="product product-hover">❤️ Желанный товар 3</div>
                </div>
            </div>
        </div>
    </section>

<!-- Email оповещение на фоновой картинке -->
    <section class="email-subscription">
        <div class="dark-overlay"></div>
        <div class="container">
            <h2><span class="neon-text cyan">Подпишитесь на наши новости</span></h2>
            <p>Будьте в курсе акций и новых поступлений</p>
            <form action="subscribe.php" method="POST" class="subscribe-form">
                <input type="email" name="email" placeholder="Введите ваш email" required>
                <button type="submit" class="neon-btn">Подписаться <i class="fas fa-paper-plane"></i></button>
            </form>
        </div>
    </section>

    <!-- Подвал -->
    <footer class="footer">
        <div class="container">
            <div class="footer-logo">
                <div class="logo-img">
                    <img style="width: 100px;height: 100px;"; src="картинка\cf46d9d80674fb5140342ae0d9f74850-no-bg-preview (carve.photos).png">
                </div>
                <h2>Digital<span>Play</span></h2>
            </div>
            <div class="footer-info">
                <p><i class="fas fa-copyright"></i> 2023 Все права защищены</p>
                <p><i class="fas fa-envelope"></i> example@mail.ru | <i class="fas fa-phone"></i> +7 (XXX) XXX-XX-XX</p>
                <p><i class="fas fa-map-marker-alt"></i> г. Москва, ул. Примерная, д. 1</p>
            </div>
            <div class="social-icons">
                <div class="social-icon cyan"><i class="fab fa-vk"></i></div>
                <div class="social-icon purple"><i class="fab fa-telegram"></i></div>
                <div class="social-icon green"><i class="fab fa-whatsapp"></i></div>
                <div class="social-icon blue"><i class="fab fa-instagram"></i></div>
            </div>
        </div>
    </footer>
</body>
</html>
