@extends('dashboard.layout')
@push('css')
    <link rel="stylesheet" href={{ asset('css/add&EditProduct.css') }}>
@endpush
@section('body')
    <div class="editProduct">
        <form action={{ route('admin.products.edit.put') }} method="post" enctype="multipart/form-data">
            @csrf
            @method('put')
            <input type="number" required name="id" hidden value={{ $product->id }}>
            <label>category <span>*</span></label>
            <select name="category" required>
                @foreach ($categories as $category)
                    @if ($category->id === $product->category_id)
                        <option selected value={{ $category->id }}>{{ $category->name }}</option>
                    @else
                        <option value={{ $category->id }}>{{ $category->name }}</option>
                    @endif
                @endforeach
            </select>
            <label>name <span>*</span></label>
            <input type="text" required value={{ $product->name }} name="name" placeholder="name">
            <label>description <span>*</span></label>
            <input type="text" required value={{ $product->description }} name="description" placeholder="description">
            <div class="inputImg">
                <p class="imageP">image <span>*</span></p>
                <div class="images">
                    <div>
                        <label for="image">select</label>
                        <input id="image" type="file" name="images[]" placeholder="image"
                            accept=".jpeg, .png, .jpg, .gif, .svg">
                        <div class="previewPhoto">
                            <img class="imgView" src="" alt="selected image" />
                            <button class="deleteImg">delete</button>
                        </div>
                    </div>
                </div>
                <button class="addImg">+</button>
            </div>
            <label>price <span>*</span></label>
            <input type="number" step="0.01" min="0.01" required value="{{ $product->price }}"" name="price" placeholder="price">
            <label>discount</label>
            <input type="number" step="0.01" min="0.01" value="{{ $product->discount_price }}" name="discount" placeholder="discount price">
            <input type="submit" value="Save">
            <a href={{url("dashboard/products/colorsize/$product->id")}} class="colorsize">add color</a>
        </form>
    </div>
    <script src={{ asset('js/addManyImages.js') }}></script>
    <script src={{ asset('js/sessionStorage.js') }}></script>
@endsection
