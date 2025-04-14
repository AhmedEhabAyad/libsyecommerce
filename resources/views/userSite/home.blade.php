@extends('userSite.layout')
@push('css')
    <link rel="stylesheet" href={{asset("css/user/home.css")}}>
@endpush
@section("body")
<div class="categories">
  @foreach ($categories as $category)
  <div class="box">
    <a href={{url("products/" . $category->id)}}>
      <img src={{asset('storage/images/' . $category->image) }} alt="category image">
      <h4>{{$category->name}}</h4>
    </a>
  </div>
  @endforeach
</div>
@endsection