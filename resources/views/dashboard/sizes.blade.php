@extends('dashboard.layout')
@push('css')
    <link rel="stylesheet" href={{ asset('css/sizes.css') }}>
@endpush
@section('body')
    <div class="sizes">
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
        <form action={{ url('dashboard/sizes/add') }} method="POST" class="add">
            @csrf
            <input type="text" required placeholder="size" name="size">
            <input type="submit" value="save">
        </form>
        <div class="content">
            @foreach ($sizes as $size)
                <div class="box">
                    <p>{{ $size['size'] }}</p>
                    <form action={{ url('dashboard/sizes/delete') }} method="POST">
                        @method('delete')
                        @csrf
                        <input type="number" required name="id" value={{ $size['id'] }} hidden>
                        <input type="submit" value="delete">
                    </form>
                </div>
            @endforeach
        </div>
    </div>
    <script>
        // success message
        let success = document.querySelector(".successDiv");
        if (success) {
            setTimeout(() => {
                success.remove();
            }, 1500);
        }
    </script>
    <script src={{ asset('js/sessionStorage.js') }}></script>
@endsection
