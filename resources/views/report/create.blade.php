<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>создать заявление</title>
</head>
<body>
    <form method="POST" action="{{ route('reports.store') }}">
    @csrf

    <input type="text" name="number" placeholder="Номер авто">

    <textarea name="description" placeholder="Описание заявки"></textarea>

    <button type="submit">Создать</button>
</form>
</body>
</html>