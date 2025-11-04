@extends('layouts.app')

@section('title', 'Каталог товаров')

@section('content')
<div class="row">
    <div class="col-md-3">
        <div class="card">
            <div class="card-header">
                <h5>Категории</h5>
            </div>
            <div class="card-body">
                <div class="list-group">
                    @foreach($categories as $category)
                        <a href="{{ route('products.index', ['category' => $category->id]) }}" 
                           class="list-group-item list-group-item-action {{ request('category') == $category->id ? 'active' : '' }}">
                            {{ $category->name }}
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-9">
        <div class="row mb-3">
            <div class="col-md-6">
                <form action="{{ route('products.index') }}" method="GET">
                    <div class="input-group">
                        <input type="text" name="search" class="form-control" 
                               placeholder="Поиск товаров..." value="{{ request('search') }}">
                        <button class="btn btn-outline-secondary" type="submit">Найти</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="row">
            @foreach($products as $product)
                <div class="col-md-4 mb-4">
                    <div class="card h-100">
                        <img src="{{ asset('storage/' . $product->image) }}" class="card-img-top" 
                             alt="{{ $product->name }}" style="height: 200px; object-fit: cover;">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title">{{ $product->name }}</h5>
                            <p class="card-text flex-grow-1">{{ Str::limit($product->description, 100) }}</p>
                            <p class="card-text"><strong>{{ number_format($product->price, 2, ',', ' ') }} ₽</strong></p>
                            <button type="button" class="btn btn-primary mt-auto" 
                                    data-bs-toggle="modal" data-bs-target="#productModal{{ $product->id }}">
                                Подробнее
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Модальное окно товара -->
                <div class="modal fade" id="productModal{{ $product->id }}" tabindex="-1">
                    <div class="modal-dialog modal-lg">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">{{ $product->name }}</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <img src="{{ asset('storage/' . $product->image) }}" 
                                             class="img-fluid" alt="{{ $product->name }}">
                                    </div>
                                    <div class="col-md-6">
                                        <p>{{ $product->description }}</p>
                                        <p><strong>Цена: {{ number_format($product->price, 2, ',', ' ') }} ₽</strong></p>
                                        
                                        <form action="{{ route('cart.add') }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                                            <div class="mb-3">
                                                <label for="quantity" class="form-label">Количество:</label>
                                                <input type="number" class="form-control" name="quantity" 
                                                       value="1" min="1" max="{{ $product->stock }}">
                                            </div>
                                            <button type="submit" class="btn btn-success">Добавить в корзину</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="d-flex justify-content-center mt-4">
            {{ $products->links() }}
        </div>
    </div>
</div>
@endsection