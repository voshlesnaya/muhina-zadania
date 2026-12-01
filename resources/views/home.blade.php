<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>home</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <div class="header">
        <div class="logo">
            <x-application-logo></x-application-logo>
        </div>
        <ul>
            <li><a href="{{ route('home') }}">Главная страница</a></li>
            <li><a href="{{ route('array') }}">Массивы</a></li>
            <li><a href="{{route('reports.index')}}">ЗАявления</a>
        </ul>
    </div>
    <div class="content">
        <img src="{{ Vite::asset('resources/images/monk1.jpeg') }}" alt="">
        <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Quaerat quisquam excepturi nihil et nostrum debitis, ex doloremque dolores tempora quas magnam sequi facere aut consequatur velit inventore, ipsam eum. Magni?</p>
    </div>
    <div class="footer">
        <p>COPYRIGHT Абрамовских 2026</p>
    </div>
</body>
</html>