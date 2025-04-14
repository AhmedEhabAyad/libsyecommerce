@extends('userSite.layout')
@push('css')
    <link rel="stylesheet" href={{asset("css/user/product.css")}}>
    <link rel="stylesheet" href={{ asset('css/succesMessage.css') }}>
@endpush
@section("body")
@if ($errors->any())
  <div>
    <ul>
      @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
      @endforeach
    </ul>
  </div>
@endif
@if (session("failed"))
  <ul>
    <li>{{session("failed")}}</li>
    </ul>
@endif
@if (session('success'))
  <div class="successDiv">
    <div class="success">{{ session('success') }}</div>
    <div class="opacity"></div>
  </div>
@endif
<div class="product">
  <ul class="img">
    @foreach ($data["product"]->images as $image)
      <li><img src={{asset("storage/images/" . $image->image)}} alt="image of product"></li>
    @endforeach
    <button class="prev">Previous</button>
    <button class="next">Next</button>
  </ul>
  <div class="content">
    <div class="info">
      <h2>{{$data["product"]->name}}</h2>
      <p class="desc">{{$data["product"]->description}}</p>
      <div class="price">
        <p style="text-decoration: {{$data["product"]->discount_price !== null ? "line-through" : ""}};">{{$data["product"]->price}}$</p>
        <p>{{$data["product"]->discount_price}}</p>
      </div>
    </div>
    <ul class="colors">
      @foreach ($data["colorsSizes"] as $color)
      <li>
      <span class="color" style="background-color: {{$color[0]->products_colors->color}}"></span>
      <div class="sizes">
      @foreach ($color as $size)
      <div class="size">
      <form action={{route("user.cart.add")}} method="post">
      @csrf
      <div class="sizeValue">
      <label for={{$size->products_size_id}}>{{$size->products_sizes->size}}</label>
      <input type="checkbox" id={{$size->products_size_id}}>
      </div>
      <input type="number" name="products_id" required hidden value={{$data["product"]->id}}>
      <input type="number" name="product_color_sizes_id" required hidden value={{$size->id}}>
      <input type="number"  name="price" required hidden value={{$data["product"]->discount_price !== null ? $data["product"]->discount_price : $data["product"]->price}}>
      <input class="quantity" placeholder="quantity" type="number" required name="quantity" min="1" max={{$size->quantity - $size->reserved_quantity}}>
      <input type="submit" class="add" value="add to cart">
      </form>
      </div>
    @endforeach
      </div>
      </li>
    @endforeach
    </ul>
  </div>
</div>
<script src={{asset("js/user/product.js")}}></script>
<script src={{asset("js/sessionStorage.js")}}></script>
<script src={{ asset('js/succesMessage.js') }}></script>
@endsection