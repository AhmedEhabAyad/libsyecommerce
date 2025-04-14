@extends('dashboard.layout')
@push('css')
    <link rel="stylesheet" href={{ asset('css/add&EditProduct.css') }}>
@endpush
@section('body')
    <div class="addProduct">
        @if ($errors->any())
            <div class="error">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        <form action={{ route('admin.products.add.post') }} method="post" enctype="multipart/form-data">
            @csrf
            <label>category <span>*</span></label>
            <select name="category_id" required>
                <option value=""></option>
                @foreach ($categories as $category)
                    <option value={{ $category->id }}>{{ $category->name }}</option>
                @endforeach
            </select>
            <label>name <span>*</span></label>
            <input type="text" required name="name" placeholder="name">
            <label>description <span>*</span></label>
            <input type="text" required name="description" placeholder="description">
            <div class="inputImg">
                <p class="imageP">image <span>*</span></p>
                <div class="images">
                    <div>
                        <label for="image">select</label>
                        <input id="image" required type="file" name="images[]" placeholder="image"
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
            <input type="number" step="0.01" min="0.01" required name="price" placeholder="price">
            <label>discount</label>
            <input type="number" step="0.01" min="0.01" name="discount_price" placeholder="discount price">
            <input type="submit" value="next">
        </form>
    </div>
    <script src={{ asset('js/addManyImages.js') }}></script>
    <script src={{ asset('js/sessionStorage.js') }}></script>
@endsection