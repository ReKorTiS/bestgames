<link rel="stylesheet" href="{{asset('css/pages/auth.css')}}">
<x-layout>
    <x-slot:title>Авторизация</x-slot:title>
    <section class="login-form">
        <h2>Вход в личный кабинет</h2>
        <form action="" method="POST">
            <input type="email" placeholder="E-mail" required/>
            <input type="password" placeholder="Пароль" required/>
            <button type="submit" class="submit-button">Войти</button>
        </form>
        <div class="forgot-password-link">
            <a href="">Забыли пароль?</a>
        </div>
    </section>
</x-layout>