@extends('layouts.app')

@section('content')
    <div class="container">
        <h2>Список заказов</h2>
        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif
        <table class="table table-bordered">
            <thead>
            <tr>
                <th>№</th>
                <th>Клиент</th>
                <th>Каталог</th>
                <th>Цвет</th>
                <th>Размеры</th>
                <th>Кол-во</th>
                <th>Статус</th>
                <th>Действия</th>
            </tr>
            </thead>
            <tbody>
            @foreach($orders as $order)
                <tr>
                    <td>{{ $order->number }}</td>
                    <td>{{ $order->customer->name }} {{ $order->customer->last_name }}</td>
                    <td>{{ $order->catalog_colors }}</td>
                    <td>{{ $order->number_colors }}</td>
                    <td>{{ $order->height }} x {{ $order->width }}</td>
                    <td>{{ $order->amt }}</td>
                    <td>{{ $order->status }}</td>
                    <td>
                        <a href="{{ route('orders.edit', $order) }}" class="btn btn-sm btn-warning">Редактировать</a>

                        <form action="{{ route('orders.destroy', $order) }}" method="POST"
                              style="display:inline-block;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger"
                                    onclick="return confirm('Удалить заказ?')">Удалить
                            </button>
                        </form>

                        <form action="{{ route('orders.process', $order->id) }}" method="POST">
                            @csrf
                            <button type="submit">Обработать</button>
                        </form>

                    </td>
                </tr>

            @endforeach
            </tbody>
        </table>
    </div>
@endsection
