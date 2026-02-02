<link rel="stylesheet" href="{{asset('css/app.css')}}">
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{$title}}</title>
</head>
<body>
    <header>
            <a href="{{route('index')}}">
                <div>
                    <img src="" alt="">                    
                </div>

               <h1>BestGames</h1>   
            </a>
            <nav>
                <a href="">Поиск</a>
                <a href="">Личный кабинет</a>
                <a href="">Каталог</a>

            </nav>
            <div>
                <a href="{{route('auth')}}">Авторизация</a>
                <a href="">Выйти</a>                
                <a href="">Светлая тема</a>                
            </div>

    </header>

    <main>{{$slot}}</main>
    <footer>
        <div>
            <span>Телефон (8-800-999-55-99)</span>
            <span>e-mail: best@games.ru</span>
            <a href="">Клиентам</a>
            <a href="">Партнерам</a>
            <a href="">О нас</a>
            <a href="">Контакты</a>
        </div>
        <div>
            <nav>
                <a href="{{route('index')}}">Главная</a>
                <a href="{{route('auth')}}">Авторизация</a>
                <a href="">Регистрация</a>
                <a href="">Личный кабинет</a>
                <a href="">Поиск</a>                
            </nav>
        </div>

    </footer>
</body>
</html>