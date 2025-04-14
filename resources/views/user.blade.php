@extends(Route::currentRouteName() === "user.user" ? "userSite.layout" : "dashboard.layout")
@push("css")
<style>
    .home {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        text-align: center;
    }
    a {
        text-decoration: none;
        background-color: black;
        color: white;
        padding: 4px 6px;
    }
</style>
@endpush
@section('body')
    <div class="home">
        <h2>name: {{Auth::user()->name}}</h2>
        <p>email: {{Auth::user()->email}}</p>
        <p>phone: {{Auth::user()->phone}}</p>
        @if (!Auth::user()->hasVerifiedEmail())
            <a href={{route("verification.notice")}}>verification email</a>
        @endif
        <a href={{url("logout")}}>logout</a>
    </div>
@endsection
