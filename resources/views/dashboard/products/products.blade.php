@extends('dashboard.layout')
@push('css')
    <link rel="stylesheet" href={{ asset('css/products.css') }}>
    <link rel="stylesheet" href={{ asset('css/paginate.css') }}>
    <link rel="stylesheet" href={{ asset('css/succesMessage.css') }}>
@endpush
@section('body')
    <div class="products">
        @if (session('success'))
            <div class="successDiv">
                <div class="success">{{ session('success') }}</div>
                <div class="opacity"></div>
            </div>
        @endif
        <header>
            <h2>Products</h2>
            <a href={{ url('dashboard/products/add') }}>add +</a>
        </header>
        <div class="content">
            <div class="productsHead">
                <h3>category</h3>
                <h3>name</h3>
                <h3>description</h3>
                <h3 class="img">image</h3>
                <h3>price</h3>
                <h3 class="discount">discount price</h3>
                <h3></h3>
            </div>
            @foreach ($products as $product)
                <div class="box">
                    <h3>{{ $product->category->name }}</h3>
                    <h4>{{ $product->name }}</h4>
                    <p class="description">{{ $product->description }}</p>
                    <img src={{ asset('storage/images/' . $product->images[0]->image) }} alt="">
                    <p>{{ $product->price }}</p>
                    <p>{{ $product->discount_price }}</p>
                    <div class="buttons">
                        <button class="deleteButton">delete</button>
                        <div class="deleteDiv">
                            <p>are you sure for delete this product</p>
                            <button>No</button>
                            <form action={{ Route('admin.products.delete', ['id' => $product->id]) }} method="post">
                                @csrf
                                @method("delete")
                                <input type="submit" value="delete" class="delete">
                            </form>
                        </div>
                        <a class="edit" href={{ Route('admin.products.edit.get', ['id' => $product->id]) }}>edit</a>
                    </div>
                </div>
            @endforeach
        </div>
        @if ($products->lastPage() !== 1)
        <div class="paginate">
            @if (!$products->onFirstPage())
                <a href={{ $products->previousPageUrl() }} class="previous">Previous</a>
            @endif
            <div class="pages">
                @foreach ($products->getUrlRange(1, $products->lastPage()) as $page => $url)
                    <a href="{{ $url }}" class="{{ $page == $products->currentPage() ? 'active' : '' }}">
                        {{ $page }}
                    </a>
                @endforeach
            </div>
            @if ($products->hasMorePages())
                <a href={{ $products->nextPageUrl() }} class="previous">next</a>
            @endif
        </div>
        @endif
    </div>
    <script src={{ asset('js/products.js') }}></script>
    <script src={{ asset('js/succesMessage.js') }}></script>
@endsection
