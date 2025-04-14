<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href={{asset("css/auth.css")}}>
    <title>login | ecommerce</title>
</head>
<body>
<div class="auth">
<form action="/postlogin" method="POST">
    <input type="text" required name="email" placeholder="email">
    <input type="password" required name="password" placeholder="password">
    @csrf
    @if ($errors->any())
        <div class="alert alert-danger error">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    <div class="buttons">
        <input type="submit" class="submit" value="login">
        <a href="/register">don't have account?</a>
    </div>
</form>
</div>
</body>
</html>
