<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <meta name="description" content={{$setting->description}}>
  <link rel="stylesheet" href={{asset("css/user/layout.css")}}>
  @stack("css")
  <title>{{$setting->name}}</title>
  <link rel="icon" href={{asset($setting->logo)}}>
</head>
<body>
  <div class="top">
    <h1><a href={{route("user.home")}}>Libsy</a></h1>
    <ul class="links">
      <li><a href={{url("cart")}}><img src="https://img.icons8.com/ios-glyphs/50/FFFFFF/shopping-cart.png" alt="shopping cart"/></a></li>
      <li><a href={{url("user")}}><img src="https://img.icons8.com/forma-regular-filled/24/FFFFFF/guest-male.png" alt="account"/></a></li>
      <li><a href={{url("order")}}>My Orders</a></li>
    </ul>
  </div>
  <section>
    @yield('body')
  </section>
</body>
</html>