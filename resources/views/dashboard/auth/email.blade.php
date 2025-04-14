@extends('userSite.layout')
@push("css")
  <style>
    h3 {
      position: absolute;
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%);
    }
  </style>
@endpush
@section("body")
<h3>open your email and verify your email, if you don't find it it maybe in spam section</h3>
@endsection