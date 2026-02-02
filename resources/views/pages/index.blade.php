<x-layout>
    <x-slot:title>index</x-slot:title>
    <section class="slider-container">
        <h2>Новинки</h2>
        <input type="radio" name="slider" id="item1" checked hidden />
        <input type="radio" name="slider" id="item2" hidden/>
        <input type="radio" name="slider" id="item3" hidden/>

        <div class="slider-track">
            <div class="slider-item">
                <h2>Игра №1</h2>
                <p>Цена: 1999 рублей</p>
                <button class="details-btn">Подробнее</button>
            </div>
            <div class="slider-item">
                <h2>Игра №2</h2>
                <p>Цена: 2499 рублей</p>
                <button class="details-btn">Подробнее</button>
            </div>
            <div class="slider-item">
                <h2>Игра №3</h2>
                <p>Цена: 2999 рублей</p>
                <button class="details-btn">Подробнее</button>
            </div>
        </div>

        <div class="controls">
            <label for="item1" class="active"></label>
            <label for="item2"></label>
            <label for="item3"></label>
        </div>
    </section>
    <section class="search-section">
        <h2>Поиск по жанрам</h2>
        <form action="" method="GET">
            <input type="text" placeholder="Жанр игры..." class="search-input" name="genre"/>
            <button type="submit" class="search-button">Искать</button>
        </form>
    </section>
    <section class="infographic">
        <h2>Преимущества нашего маркетплейса</h1>
        <div class="advantage-block">
                <div class="advantage">
                    <img src="" alt="" class="icon"></img >
                    <div>
                        <h3 class="advantage-title">Привлекательные цены</h3>
                        <p class="advantage-text">Мы предлагаем самые выгодные условия покупки товаров онлайн!</p>
                    </div>
                </div>
                <div class="advantage">
                    <img src="" alt="" class="icon"></img >
                    <div>
                        <h3 class="advantage-title">Ежемесячные акции</h3>
                        <p class="advantage-text">Регулярные скидки и специальные предложения каждый месяц!</p>
                    </div>
                </div>                
                <div class="advantage">
                    <img src="" alt="" class="icon "></img >
                    <div>
                        <h3 class="advantage-title">Круглосуточная поддержка</h3>
                        <p class="advantage-text">Наши специалисты готовы прийти вам на помощь круглосуточно!</p>
                    </div>
                </div>
                <div class="advantage">
                    <img src="" alt="" class="icon i"></img >
                    <div>
                        <h3 class="advantage-title">Быстрая покупка</h3>
                        <p class="advantage-text">Минимальные усилия для совершения покупок прямо здесь и сейчас!</p>
                    </div>
                </div>                
        </div>
    </section>
    <section class="games">
        <h2>Популярные игры</h1>
        <div class="games-cards">
        <a href="#" class="card">
            <img src="game1.jpg" alt="Game 1" class="card-img">
            <div class="card-body">
                <h3 class="card-title">Игра №1</h3>
                <p class="card-subtitle">Экшен | Разработчик: GameDev Inc.</p>

                <p class="card-price">1999 ₽</p>
                <button class="btn-detail">Посмотреть подробнее</button>
            </div>
        </a>
        <a href="#" class="card">
            <img src="game2.jpg" alt="Game 2" class="card-img">
            <div class="card-body">
                <h3 class="card-title">Игра №2</h3>
                <p class="card-subtitle">Стратегия | Разработчик: Studio X</p>
                
                <p class="card-price">2499 ₽</p>
                <button class="btn-detail">Посмотреть подробнее</button>
            </div>
        </a>
        <a href="#" class="card">
            <img src="game3.jpg" alt="Game 3" class="card-img">
            <div class="card-body">
                <h3 class="card-title">Игра №3</h3>
                <p class="card-subtitle">Головоломка | Разработчик: PuzzleCraft</p>

                <p class="card-price">1499 ₽</p>
                <button class="btn-detail">Посмотреть подробнее</button>
            </div>
        </a>
        <a href="#" class="card">
            <img src="game4.jpg" alt="Game 4" class="card-img">
            <div class="card-body">
                <h3 class="card-title">Игра №4</h3>
                <p class="card-subtitle">Приключения | Разработчик: Adventure Team</p>
               
                <p class="card-price">2999 ₽</p>
                <button class="btn-detail">Посмотреть подробнее</button>
            </div>
        </a>
        <a href="#" class="card">
            <img src="game5.jpg" alt="Game 5" class="card-img">
            <div class="card-body">
                <h3 class="card-title">Игра №5</h3>
                <p class="card-subtitle">Спорт | Разработчик: SportsWorld</p>
                
                <p class="card-price">1999 ₽</p>
                <button class="btn-detail">Посмотреть подробнее</button>
            </div>
        </a>
        </div>
</section>

    <section class="partners-section">
        <h1 style="text-align:center;">Наши партнёры</h1>
        <div class="partner-logos">
            <img src="partner1.png" alt="Partner Logo 1" class="logo">
            <img src="partner2.png" alt="Partner Logo 2" class="logo">
            <img src="partner3.png" alt="Partner Logo 3" class="logo">
        </div>
    </section>
</x-layout>