@extends("userSite.layout")
@push("css")
    <link rel="stylesheet" href={{asset("css/user/payment.css")}}>
    <script src="https://js.stripe.com/v3/"></script>
@endpush
@section("body")
  <form class="gateway">
  <div class="card"></div>
  <button class="submit">Pay</button>
  <p class="message"></p>
  </form>
  <script>
  let stripe = Stripe("{{config('stripe.stripe_key')}}")
  let cardElement = stripe.elements().create("card")
  cardElement.mount(".card")
  let form = document.querySelector("form")
  let message = document.querySelector("p")
  form.onsubmit = async (e) => {
    message.textContent = "payment in prograss..."
  e.preventDefault()
  let {token, error} = await stripe.createToken(cardElement)
  if (error) {
    message.textContent = "An error occurred, please make sure the card data is valid"
  } 
  else {
  fetch("{{route('user.gateway.post')}}", {
  method: "POST",
  headers: {
  "Content-type": "application/json",
  "X-CSRF-TOKEN": "{{csrf_token()}}"
  },
  body: JSON.stringify({token_id: token.id})
  }).then(res => res.json()).then((res => {
    if (res.message === "success") {
      window.location.href = "{{route('user.order.index')}}"
    } else {
      message.textContent = res.message
    }
  }))
  }
  }
  </script>
@endsection