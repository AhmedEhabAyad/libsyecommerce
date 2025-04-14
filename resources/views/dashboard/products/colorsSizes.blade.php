@extends('dashboard.layout')
@push('css')
    <link rel="stylesheet" href={{ asset('css/colorsSizes.css') }}>
@endpush
@section('body')
@if ($errors->any())
    <div class="error">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
@if (session('success'))
    <div class="successDiv">
        <div class="success">{{ session('success') }}</div>
        <div class="opacity"></div>
    </div>
@endif
<div class="colorsSizesDiv">
    <form action={{url("dashboard/products/colorsize/add")}} method="POST" class="colorsAndSizes">
            @csrf
            <input type="number" required name="id" value={{ $id }} hidden>
            <select name="color" required>
                <option value="null"></option>
                @foreach ($colors as $color)
                    <option value={{$color["id"]}} style="background-color: {{$color["color"]}}">{{$color["color"]}}</option>
                @endforeach
            </select>
            @foreach ($sizes as $size)
                <div class="size">
                    <label for="sizes">{{$size["size"]}}</label>
                    <input type="checkbox" name="sizes[]" value={{$size["id"]}}>
                    <input type="number" min="1" name="quantity[]" class="quantity">
                </div>
            @endforeach
            <div class="links">
                <input type="submit" value="save&next">
                <a href={{url("dashboard/products")}}>get out</a>
            </div>
    </form>
    <script src={{ asset('js/sessionStorage.js') }}></script>
    <script src={{asset("js/colorSize.js")}}></script>
</div>
@endsection