@extends('dashboard.layout')
@push('css')
    <link rel="stylesheet" href={{ asset('css/colors.css') }}>
@endpush
@section('body')
    <div class="colors">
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
        <form action={{ url('dashboard/colors/add') }} method="POST" class="add">
            @csrf
            <input type="color" required name="color">
            <input type="submit" value="add">
        </form>
        <div class="colorsParent">
            @foreach ($colors as $color)
                <div class="box">
                    <div style="background-color: {{ $color['color'] }}"></div>
                    <form action={{ url('dashboard/colors/delete') }} method="POST">
                        @method('delete')
                        @csrf
                        <input type="number" required name="id" value={{ $color['id'] }} hidden>
                        <input type="submit" value="delete">
                    </form>
                </div>
            @endforeach
        </div>
    </div>
    <script src={{ asset('js/colors.js') }}></script>
@endsection
