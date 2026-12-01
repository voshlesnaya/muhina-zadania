<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>заявления</title>
</head>
<body>
    <div class="products">
    @foreach ($reports as $report)
        <div class="product-card">
            <h3>Номер машины - {{$report->number}}</h3>
            <p>Описание машины - {{$report->description}}</p>
            <p>Дата создания: {{ $report->created_at->format('d.m.Y H:i') }}</p>
            <p>{{$report->status->name}}</p>
            <form method="POST" action="{{route('reports.destroy', $report->id)}}">
                @method('delete')
                @csrf
                <input type="submit" value="Удалить"></form>
            </form>
            <form action="{{route('reports.show', $report->id)}}">
                <input type="submit" value="Редактировать"></input>
       
            </form>
        
    @endforeach
    <div>
    <span>Сортировка по дате создания</span>

    <a href="{{ route('reports.index', ['sort' => 'desc', 'status'=>$status]) }}">
        Сначала новые
    </a>

    <a href="{{ route('reports.index', ['sort' => 'asc', 'status'=>$status]) }}">
        Сначала старые
    </a>
</div>
    <div> 
        <p>фильтрация по статусу заявки</p>
        <ul>
            @foreach($statuses as $status)
            <li>
                <a href = "{{route('reports.index', ['sort'=>$sort,'status' => $status->id]) }}">
                    {{$status->name}}
                </a>
            </li>
            @endforeach
        </ul>
    </div>
    {{$reports->appends(request()->query())->links()}}
    </div>
    <a href="{{route('reports.create')}}">Создать заявление</a>
</div>
</body>
</html>