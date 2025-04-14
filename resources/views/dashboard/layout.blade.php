<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="description" content={{$setting->description}}>
    <link rel="stylesheet" href={{ asset('css/layout.css') }}>
    @stack('css')
    <title>{{$setting->name}}</title>
    <link rel="icon" href={{asset($setting->logo)}}>
</head>

<body>
    <div class="parent">
        <aside>
            <div class="bars"></div>
            <ul>
                <li><a href={{ url('dashboard') }}>home</a></li>
                <li><a href={{ url('dashboard/settings') }}>Settings</a></li>
                <li><a href={{ url('dashboard/category') }}>Category</a></li>
                <li><a href={{ url('dashboard/products') }}>Products</a></li>
                <li><a href={{ url('dashboard/colors') }}>Colors</a></li>
                <li><a href={{ url('dashboard/sizes') }}>Sizes</a></li>
                <li><a href={{ url('dashboard/orders') }}>Orders</a></li>
            </ul>
        </aside>
        <section>
            @yield('body')
        </section>
        <script>
            document.querySelector(".bars").onclick = () => {
                document.querySelector("aside ul").classList.toggle("active")
            }
        </script>
    </div>
</body>

</html>
