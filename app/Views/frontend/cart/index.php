<?= view('frontend/inc/header') ?>
    <main class="main-area fix">
      
   
    <!-- Breadcrumb End -->
<section class=" main-section bg-light-gray  breadcrumb__area breadcrumb__bg">
     <div class="cart-wrapper  section-padding fix pt-50 pb-50">
        <div class="container">
            <div class="row">
                 <div class="checkout-btn-fix cart__collaterals btn-neon w-100 text-center d-lg-none mb-20 p-10">
                        <a href="<?= base_url('checkout') ?>" class="theme-btn style6 checkoutBtn b-block tg-btn tg-btn-three black-btn w-100 text-black p-10">Proceed to
                            Checkout</a>
                    </div>
                    
               <div class="col-lg-8 col-md-8 col-sm-12 col-12" id="cartItems">
                   
                   
                </div>
                <div class="col-sm-12 col-lg-4 col-md-4 " id="cartSubtotal">
                </div>
            </div>
     
        </div>
    </div>
</section>
</main>
<?= view('frontend/inc/footerLink') ?>
<script src="<?=base_url('public/assets/template/');?>assets/js/count.js"></script>

<script>
   mycart();

    function mycart(){
      
        $.ajax({
            url: "<?=base_url('cart/getMyCartItems');?>",
            method: "POST",
            success: function (response) {
                $('#cartItems').html(response.res);
                $('#cartSubtotal').html(response.subtotal);
            }
        });
    }


    function updateCart() {

      $.ajax({
         url: App.getSiteurl() + "cart/update",
         type: "POST",
         data: $("#cartForm").serialize(),

         beforeSend: function () {
               $(".plus-minus-input button").prop("disabled", true);
         },

         success: function (data) {

               if (data.status) {
                  cartNotification();
                  mycart();      // Reload cart
                   toastr.success(data.message, '', {
                        timeOut: 1500,
                        extendedTimeOut: 500,
                        positionClass: 'toast-bottom-right'
                    });
               } else {
                  toastr.error(data.message, '', {
                        timeOut: 1500,
                        extendedTimeOut: 500,
                        positionClass: 'toast-bottom-right'
                    });
               }

         },

         complete: function () {
               $(".plus-minus-input button").prop("disabled", false);
         }

      });

   }


   function plusCartQty(btn){

    let input = $("#" + $(btn).data("field"));

    let qty = parseInt(input.val()) || 1;

    input.val(qty + 1);

    updateCart();

}


function minusCartQty(btn){

    let input = $("#" + $(btn).data("field"));

    let qty = parseInt(input.val()) || 1;

    if(qty > 1){

        input.val(qty - 1);

        updateCart();

    }

}



$(document).on("change", "input[name='quantity[]']", function(){

    let qty = parseInt($(this).val());

    if(qty < 1 || isNaN(qty)){
        $(this).val(1);
    }

    updateCart();

});



   $(document).on('submit','#cartForm', function (e) {
    e.preventDefault();
    const formData = $(this).serialize();
    $.ajax({
        url: App.getSiteurl() + "cart/update",
        method: 'POST',
        data: $(this).serialize(),
        success: function (data) {
            if (data.status) {
                toastr.success(data.message, '', {
                        timeOut: 1500,
                        extendedTimeOut: 500,
                        positionClass: 'toast-bottom-right'
                    });
                cartNotification();
                mycart();
            } else {
                 toastr.error(data.message, '', {
                        timeOut: 1500,
                        extendedTimeOut: 500,
                        positionClass: 'toast-bottom-right'
                    });
            }
        }
    });
});

document.addEventListener('click', async (e) => {

    /* ================= REMOVE FROM CART ================= */
    if (e.target.closest('.removeFromCart')) {
        const btn = e.target.closest('.removeFromCart');
        const productId = btn.dataset.id;

        const response = await fetch(App.getSiteurl() + "cart/remove", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-Requested-With": "XMLHttpRequest"
            },
            body: JSON.stringify({
                product_id: productId
            })
        });

        const data = await response.json();

        if (data.status) {
             toastr.success(data.message, '', {
                        timeOut: 1500,
                        extendedTimeOut: 500,
                        positionClass: 'toast-bottom-right'
                    });

            // remove item from UI
            document.querySelector(`.cart-item[data-id="${productId}"]`)?.remove();

            document.getElementById('cartCount').innerText = data.cartCount;
            cartNotification();
            mycart();
        } else {
            toastr.error(data.message, '', {
                        timeOut: 1500,
                        extendedTimeOut: 500,
                        positionClass: 'toast-bottom-right'
                    });
        }
    }

});



// def
$(document).ready(function () {

    var checkoutBtn = $('.checkout-btn-fix');
    var scrollPosition = 100;

    $(window).on('scroll', function () {

        if ($(window).scrollTop() >= scrollPosition) {
            checkoutBtn.addClass('is-fixed');
        } else {
            checkoutBtn.removeClass('is-fixed');
        }

    });

});
</script>
