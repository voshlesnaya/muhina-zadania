
<x-app-layout>
    <div class="max-w-7xl mx-auto px-6 py-8">
        <x-alert></x-alert>
        <div class="bg-white rounded-lg shadow-sm p-6 mb-6">
            @foreach ($reports as $report)
                <div class="product-card border border-gray-200 rounded-lg p-5 mb-4 shadow-sm">

                    <h3 class="text-xl font-semibold text-gray-800 mb-2">
                        Номер машины - {{ $report->number }}
                    </h3>

                    <p class="text-gray-600 mb-2">
                        Описание машины - {{ $report->description }}
                    </p>

                    <p class="text-sm text-gray-400 mb-2">
                        Дата создания: {{\Carbon\Carbon::parse($report->created_at)->translatedFormat('j F Y h:i');}}
                    </p>

                    <p class="text-sm font-medium text-blue-600 mb-4">
                        {{ $report->status->name }}
                    </p>
                    <x-status :type="$report->status->id">
                        {{$report->status->name}}
                    </x-status>
                    <div class="flex gap-3">
                        <form method="POST" action="{{ route('reports.destroy', $report->id) }}">
                            @method('delete')
                            @csrf
                            <input type="submit" value="Удалить"
                                class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded cursor-pointer">
                        </form>
                        
                        <form action="{{ route('reports.show', $report->id) }}">
                            <input type="submit" value="Редактировать"
                                class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded cursor-pointer">
                        </form>
                    </div>

                </div>
            @endforeach
            <x-filter :sort=$sort :status=$status></x-filter>
            
            <div class="mt-5">
                {{ $reports->appends(request()->query())->links() }}
            </div>
        </div>

        <button class="bg-green-600 hover:bg-green-700 text-black px-5 py-2 rounded">
            <a href="{{ route('reports.create') }}">Создать заявление</a>
        </button>

    </div>
</x-app-layout>
