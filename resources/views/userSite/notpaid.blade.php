@extends("userSite.layout")
@push('css')
  <link rel="stylesheet" href={{asset("css/user/orders.css")}}>
  <link rel="stylesheet" href={{asset("css/paginate.css")}} />
@endpush
@section("body")
    <div class="orders">
    @if ($errors->any())
    <div class="error">
      <ul>
      @foreach ($errors->all() as $error)
      <li>{{ $error }}</li>
    @endforeach
      </ul>
    </div>
  @endif
    <header>
    <ul>
      <li>number of products</li>
      <li>price</li>
      <li>adress</li>
      <li>order at</li>
    </ul>
    </header>
    @foreach ($orders as $order)
    <ul class="box">
    <li>{{$order->num_of_products}}</li>
    <li>{{$order->total_price}}</li>
    <li>{{$order->adress->full_adress}}, {{$order->adress->unit_number}}</li>
    <li>{{$order->created_at->toDateString()}}</li>
    <li><a href={{url("order/confirmpayment/" . $order->id)}}>confirm payment</a></li>
    </ul>
    @endforeach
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
    <a href={{route("user.order.index")}}>orders paid</a>
@endsection