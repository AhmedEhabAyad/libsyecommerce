
<?php $__env->startPush("css"); ?>
    <link rel="stylesheet" href=<?php echo e(asset("css/user/payment.css")); ?>>
    <script src="https://js.stripe.com/v3/"></script>
<?php $__env->stopPush(); ?>
<?php $__env->startSection("body"); ?>
  <form class="gateway">
  <div class="card"></div>
  <button class="submit">Pay</button>
  <p class="message"></p>
  </form>
  <script>
  let stripe = Stripe("<?php echo e(config('stripe.stripe_key')); ?>")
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
  fetch("<?php echo e(route('user.gateway.post')); ?>", {
  method: "POST",
  headers: {
  "Content-type": "application/json",
  "X-CSRF-TOKEN": "<?php echo e(csrf_token()); ?>"
  },
  body: JSON.stringify({token_id: token.id})
  }).then(res => res.json()).then((res => {
    if (res.message === "success") {
      window.location.href = "<?php echo e(route('user.order.index')); ?>"
    } else {
      message.textContent = res.message
    }
  }))
  }
  }
  </script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make("userSite.layout", \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\first-project\resources\views/userSite/gateway.blade.php ENDPATH**/ ?>