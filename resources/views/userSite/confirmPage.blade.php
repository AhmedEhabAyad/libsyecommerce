@extends('userSite.layout')
@push('css')
  <link rel="stylesheet" href={{asset("css/user/confirm.css")}}>
@endpush
@section("body")
    <div class="payment">
    <p>total price: <span>{{$checkAccess["price"]}}</span></p>
    <p>number of items: <span>{{$checkAccess["quantity"]}}</span></p>
    <a href={{url("order/add")}}>confirm payment</a>
    </div>
@endsection