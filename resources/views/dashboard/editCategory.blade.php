@extends('dashboard.layout')
@push('css')
    <link rel="stylesheet" href={{ asset('css/editcategory.css') }}>
@endpush
@section('body')
    <div class="editCategory">
        <form action={{ route('admin.category.edit.post') }} method="POST" enctype="multipart/form-data">
            @csrf
            @method('put')
            <input type="hidden" required name="id" value={{ $cat->id }}>
            <input type="text" required name="name" placeholder="name" value={{ $cat->name }}>
            <label for="image">add +</label>
            <input type="file" required id="image" name="image" accept=".jpeg, .png, .jpg, .gif, .svg">
            <img src="" alt="choosen image" class="imgView">
            @if ($cat->parent_id !== null)
                <select name="parent_id" required>
                    <option value="" class="main">- main section</option>
                    @foreach ($parents as $parent)
                        <option value={{ $parent->id }}>- {{ $parent->name }}</option>
                    @endforeach
                </select>
            @endif
            <input type="submit" value="save" class="save">
            <a href={{ url('dashboard/category') }}>Go back</a>
            @if ($errors->any())
                <ul class="error">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            @endif
        </form>
    </div>
    <script src={{ asset('js/image.js') }}></script>
    <script src={{ asset('js/sessionStorage.js') }}></script>
@endsection
