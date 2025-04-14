@extends("userSite.layout")
@push("css")
  <link rel="stylesheet" href={{asset("css/user/products.css")}}>
@endpush
@section("body")
<main>
  <aside>
    @if (isset($data->categories[0]))
      <h3>sub categories</h3>
      <ul>
        @foreach ($data->categories as $category)
            <li><a href={{url("products/" . $category->id)}}>{{$category->name}}</a></li>
        @endforeach
      </ul>
    @endif
  </aside>
  <div class="products">
    @foreach ($data->products as $product)
    <a class="box" href={{url("product/" . $product->id)}}>
      <img src={{asset('storage/images/' . $product->images[0]->image)}} alt="product image">
      <div class="content">
      <h3>{{$product->name}}</h3>
      <p class="description">{{$product->description}}</p>
      <div class="price">
        <p style="text-decoration: {{$product->discount_price !== null ? "line-through" : ""}};">{{$product->price}}$</p>
        <p>{{$product->discount_price}}</p>
      </div>
      </div>
    </a>
  @endforeach
  </div>
</main>
@endsection