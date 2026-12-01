<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
@include('layouts.flash-messages')
<h2>Редактирование заявления</h2>

<form method="POST" action="{{ route('reports.update', $report->id) }}">
    @csrf
    @method('PUT')

    <input
        type="text"
        name="number"
        value="{{ $report->number }}"
    >

    <textarea name="description">{{ $report->description }}</textarea>

    <button type="submit">Обновить</button>
</form>
</body>
</html>