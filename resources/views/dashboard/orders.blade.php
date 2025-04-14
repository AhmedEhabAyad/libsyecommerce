@extends('dashboard/layout')
@push('css')
    <link rel="stylesheet" href={{asset("css/order.css")}} />
    <link rel="stylesheet" href={{asset("css/paginate.css")}} />
@endpush
@section('body')
    <div class="orders">
    <h2>orders paid and not delivered</h2>
    <div class="content">
    <ul>
      <li>user name</li>
      <li>number of products</li>
      <li>total price</li>
      <li>payment id</li>
    </ul>
    @foreach ($orders as $order)
    <div class="box">
    <h3>{{$order->user->name}}</h3>
    <p>{{$order->num_of_products}}</p>
    <p>{{$order->total_price}}</p>
    <p>{{$order->payment_id}}</p>
    <div class="info">
      <button class="infoClose">x</button>
      <ul>
      <li>name</li>
      <li>size</li>
      <li>color</li>
      <li>quantity</li>
      </ul>
    @foreach ($order->details as $detail)
    <div class="detail">
      <p>{{$detail->product->name}}</p>
      <p>{{$detail->product_color_size->products_sizes->size}}</p>
      <p style="background-color: {{$detail->product_color_size->products_colors->color}}" class="color"></p>
      <p>{{$detail->quantity}}</p>
      </div>
    @endforeach
    </div>
    <div class="user">
      <button class="userClose">x</button>
    <p><span>name: </span>{{$order->user->name}}</p>
    <p><span>email: </span>{{$order->user->email}}</p>
    <p><span>phone: </span>{{$order->user->phone}}</p>
    <p><span>city: </span>{{$order->adress->city}}</p>
    <p><span>full adress: </span>{{$order->adress->full_adress}}</p>
    <p><span>unit number: </span>{{$order->adress->unit_number}}</p>
    </div>
    <div class="buttons">
    <button class="infoButton">show more info</button>
    <button class="userButton">show more about user</button>
    <button class="deliveredButton">the order delivered</button>
    </div>
    <form action={{ route("admin.orders.delivered") }} method="POST" class="checkDelivered">
      @csrf
      @method("patch")
      <p>are you sure the order was delivered?</p>
      <button class="checkClose">no</button>
      <input type="number" value={{$order->id}} name="id" required hidden>
      <input type="submit" value="yes">
    </form>
    </div>
  @endforeach
    </div>
    <a href={{url("dashboard/orders/other")}}>other orders</a>
    @if ($orders->lastPage() !== 1)
    <div class="paginate">
            @if (!$orders->onFirstPage())
                <a href={{ $orders->previousPageUrl() }} class="previous">Previous</a>
            @endif
            <div class="pages">
                @foreach ($orders->getUrlRange(1, $orders->lastPage()) as $page => $url)
                    <a href="{{ $url }}" class="{{ $page == $orders->currentPage() ? 'active' : '' }}">
                        {{ $page }}
                    </a>
                @endforeach
            </div>
            @if ($orders->hasMorePages())
                <a href={{ $orders->nextPageUrl() }} class="previous">next</a>
            @endif
        </div>
      @endif
    </div>
    <script src={{asset("js/order.js")}}></script>
@endsection