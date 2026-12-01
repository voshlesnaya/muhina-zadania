@props(['sort', 'status'])
<div class="flex gap-3 items-center mb-5">
                <span class="font-semibold text-gray-700">Сортировка по дате создания</span>

                <div class="flex flex-col gap-2">
                    <a class="text-blue-600 hover:underline"
                        href="{{ route('reports.index', ['sort' => 'desc', 'status'=>$status]) }}">
                        Сначала новые
                    </a>

                    <a class="text-blue-600 hover:underline"
                        href="{{ route('reports.index', ['sort' => 'asc', 'status'=>$status]) }}">
                        Сначала старые
                    </a>
                </div>
            </div>

            <div class="mb-5">
                <p class="font-semibold text-gray-700 mb-2">Фильтрация по статусу заявки</p>

                <ul class="flex gap-3 flex-wrap">
                    @foreach($statuses as $status)
                        <li>
                            <a class="bg-gray-100 hover:bg-gray-200 px-3 py-2 rounded text-gray-700"
                                href="{{ route('reports.index', ['sort'=>$sort,'status' => $status->id]) }}">
                                {{ $status->name }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>