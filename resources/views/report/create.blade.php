<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>создать заявление</title>
</head>
@include('layouts.flash-messages')
<body>
    <x-app-layout>
        <form method="POST" action="{{ route('reports.store') }}" class="mt-7 max-w-lg mx-auto bg-white p-6 rounded-xl space-y-5">
    @csrf
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">Номер автомобиля</label>
        <input type="text" name="number" placeholder="Номер авто"
        class="w-full border border-gray-300 rounded-lg px-4 py-3 outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">
            Описание заявки
        </label>
        <textarea
            name="description"
            rows="4"
            placeholder="Введите описание заявки..."
            class="w-full border border-gray-300 rounded-lg px-4 py-3 outline-none resize-y focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
        ></textarea>
    </div>

    <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-medium py-3 rounded-lg transition">Создать</button>
</form>
    </x-app-layout>
    
</body>
</html>