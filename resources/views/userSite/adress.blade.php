@extends("userSite.layout")
@push('css')
    <link rel="stylesheet" href={{asset("css/user/adress.css")}}>
@endpush
@section('body')
  <div class="adress">
    @if ($errors->any())
    <div class="error">
    <ul>
      @foreach ($errors->all() as $error)
      <li>{{ $error }}</li>
    @endforeach
    </ul>
    </div>
  @endif
    <button>add adress</button>
    <form action={{route("user.adress.add")}} method="post" class="add">
    @csrf
    <input type="text" name="city" placeholder="city" required>
    <input type="text" name="full_adress" placeholder="full adress" required>
    <input type="text" name="unit_number" placeholder="unit number">
    <input type="submit" value="add">
    </form>
    <div class="list">
    @foreach ($adresses as $adress)
      <form action={{url("order/confirm/" . $adress->id)}} class="box">
        <p>{{$adress->full_adress}}</p>
        <p>{{$adress->unit_number}}</p>
        <input type="submit" value="select">
      </form>
    @endforeach
    </div>
  </div>
  <script>
    document.querySelector("button").onclick = () => {
      document.querySelector(".add").style.display = "flex"
    }
  </script>
@endsection