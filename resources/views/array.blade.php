<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Array</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <a href="{{ route('home') }}">
            Главная
        </a>
        <div class="products">
    @foreach ($array as $item)
        <div class="product-card">
            <img src="{{Vite::asset('resources/images/'.$item['path'])}}" alt="{{$item['title']}}"></img>
            <h3>{{$item['title']}}</h3>
            <p>{{$item['price']}} &#8381;</p>
        </div>
    @endforeach
    </div>
    <h1>Каталог товаров</h1>

    <div class="functions">
        <a class="btn-shuffle" href="{{ route('array.shuffle') }}">Перемешать</a>
        <a class="btn-sort" href="{{ route('array.sort') }}">Сортировать</a>
        <a class="btn-filter" href="{{ route('array.filter') }}">Фильтр - дороже 1000 ₽</a>
        <a class="btn-all" href="{{ route('array') }}">Все товары</a>
        </div>
</body>
</html>