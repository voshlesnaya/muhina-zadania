<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Admin</title>
</head>
@include('layouts.flash-messages')
<body>
    <x-app-layout>
    <h1 class="text-5xl flex justify-self-center">Административная панель</h1>

    <div class="max-w-7xl mx-auto py-8 px-4">
        <h2 class="text-2xl font-bold mb-6">Все заявки</h2>

        <div class="overflow-x-auto bg-white rounded-lg shadow">
            <table class="w-full text-left border-collapse">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="p-3 border">ФИО</th>
                        <th class="p-3 border">Текст заявления</th>
                        <th class="p-3 border">Номер автомобиля</th>
                        <th class="p-3 border">Статус</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($reports as $report)
                        <tr class="hover:bg-gray-50">
                            <td class="p-3 border">
                                {{ $report->user?->lastname }}
                                {{ $report->user?->name }}
                                {{ $report->user?->middlename }}
                            </td>
                            <td class="p-3 border">{{ $report->description }}</td>
                            <td class="p-3 border">{{ $report->number}}</td>
                            <td class="p-3 border">
                                @if($report->status?->name === 'Новая')
                                <form action="{{ route('admin.reports.status', $report->id) }}" method="POST">
                                    @csrf
                                    @method('PATCH')

                                    <select name="status_id">
                                        @foreach($statuses as $status)
                                            <option value="{{ $status->id }}">
                                                {{ $status->name }}
                                            </option>
                                         @endforeach
                                    </select>

                                     <button type="submit" class="bg-blue-500 text-white px-3 py-2 rounded">
                                         Изменить
                                     </button>
                                </form>
                                @else
                                {{ $report->status?->name }}
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    </x-app-layout>
</body>
</html>