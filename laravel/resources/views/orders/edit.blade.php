@extends('layouts.app')

@section('content')
    <div class="container">
        <h2>Редактировать заказ</h2>
        <form action="{{ route('orders.update', $order) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="customer_id" class="form-label">Клиент</label>
                <select name="customer_id" id="customer_id" class="form-select" required>
                    @foreach($customers as $customer)
                        <option value="{{ $customer->id }}" {{ $customer->id == $order->customer_id ? 'selected' : '' }}>
                            {{ $customer->name }} {{ $customer->last_name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label for="number" class="form-label">Номер заказа</label>
                <input type="text" name="number" id="number" class="form-control" value="{{ $order->number }}" required>
            </div>

            <div class="mb-3">
                <label for="catalog_colors" class="form-label">Каталог</label>
                <input type="text" name="catalog_colors" id="catalog_colors" class="form-control" value="{{ $order->catalog_colors }}">
            </div>

            <div class="mb-3">
                <label for="number_colors" class="form-label">Цвет</label>
                <input type="text" name="number_colors" id="number_colors" class="form-control" value="{{ $order->number_colors }}">
            </div>

            <div class="mb-3">
                <label for="height" class="form-label">Высота</label>
                <input type="number" name="height" id="height" class="form-control" value="{{ $order->height }}">
            </div>

            <div class="mb-3">
                <label for="width" class="form-label">Ширина</label>
                <input type="number" name="width" id="width" class="form-control" value="{{ $order->width }}">
            </div>

            <div class="mb-3">
                <label for="amt" class="form-label">Количество</label>
                <input type="number" name="amt" id="amt" class="form-control" value="{{ $order->amt }}">
            </div>

            <div class="form-group">
                <label for="status">Статус</label>
                <input type="text" name="status" value="{{ $order->status }}" class="form-control" readonly>
            </div>


            <button type="submit" class="btn btn-primary">Сохранить изменения</button>
        </form>
    </div>
@endsection
