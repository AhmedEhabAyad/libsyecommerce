@extends('userSite.layout')
@push('css')
  <link rel="stylesheet" href={{asset("css/user/cart.css")}}>
@endpush
@section("body")
  <div class="cart">
    @if ($errors->any())
    <div class="error">
    <ul>
      @foreach ($errors->all() as $error)
      <li>{{ $error }}</li>
    @endforeach
    </ul>
    </div>
  @endif
  <div class="products">
  @foreach ($products->products as $product)
  <div class="product">
    <a href={{url("product/" . $product->products->id)}}>
    <img src={{asset("storage/images/" . $product->image)}} alt="image of product">
    </a>
    <div class="content">
    <h3 class="name">{{$product->products->name}}</h3>
    <p class="description">{{$product->products->description}}</p>
    <div class="colorSize">
    <div class="color" style="background-color: {{$product->colorSize->products_colors->color}}"></div>
    <p class="size">Size: {{$product->colorSize->products_sizes->size}}</p>
    </div>
    <p class="price">{{$product->total_price}}$</p>
    <form action={{route("user.cart.edit")}} method="POST" class="edit">
    @csrf
    @method("patch")
    <input type="number" required hidden name="id" value={{$product->id}}>
    <div class="quantity">
    <button class="decrease">-</button>
    <input type="number" class="quantityInput" name="newQuantity" max={{$product->colorSize->quantity}} readonly required value={{$product->quantity}}>
    <button class="increase">+</button>
    <input type="submit" hidden>
    </div>
    </form>
    <form action={{route("user.cart.delete")}} method="POST">
    @csrf
    @method("delete")
    <input type="number" name="id" required hidden value={{$product->id}}>
    <input type="submit" class="delete" value="remove">
    </form>
    </div>
    </div>
  @endforeach
  </div>
  @if (isset($products->products[0]))
    <div class="purchase">
  <p class="total">Subtotal<span>({{count($products->products)}}item)</span>: <span class="totalPrice">{{$products->price}}$</span></p>
  <div class="buttons">
    <button class="deleteAll">Empty the cart</button>
    <form action={{route("user.cart.deleteAll")}} method="post" class="deleteAllForm">
    @csrf
    @method("delete")
    <p>are you sure?</p>
    <button class="cancel">no</button>
    <input type="submit" value="yes">
    </form>
    <a href={{url("adress")}} class="confirm">Confirm purchase</a>
  </div>
  </div>
  @endif
  </div>
  <script src={{asset("js/user/cart.js")}}></script>
@endsection