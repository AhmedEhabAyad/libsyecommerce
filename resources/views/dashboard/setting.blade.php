@extends('dashboard.layout')
@push('css')
    <link rel="stylesheet" href={{ asset('css/setting.css') }}>
@endpush
@section('body')
    <div class="settings">
        @if ($errors->any())
            <div class="messagecd">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        @if (session('success'))
            <div class="message">
                {{ session('success') }}
            </div>
        @endif
        <h2>website Setting</h2>
        <form action={{ Route('admin.settings.Post') }} method="POST" enctype="multipart/form-data">
            @method('put')
            @csrf
            <input type="text" required name="name" placeholder="name of website" value={{ $setting->name }}>
            <textarea name="description" required placeholder="description" cols="30" rows="10">{{ $setting->description }}</textarea>
            <label for="logo">choose logo +</label>
            <input type="file" id="logo" name="logo" placeholder="logo" value={{ $setting->logo }}
                accept=".jpeg, .png, .jpg, .gif, .svg">
            <img src={{(asset($setting->logo))}} alt="choosen logo" class="imgView">
            <input type="number" required name="id" hidden value={{ $setting->id }}>
            <input type="submit" value="save">
        </form>
    </div>
    <script src={{ asset('js/image.js') }}></script>
    <script src={{ asset('js/sessionStorage.js') }}></script>
@endsection
