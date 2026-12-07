<?= view('frontend/inc/header') ?>
    <main class="main-area fix">
        <!-- breadcrumb-area -->
   <section class="page-banner bg-image pt-130 pb-130 d-none" data-background="<?=base_url('public/assets/template/');?>assets/images/inner-banner.jpg">
            <div class="container">
                <h2 class="wow fadeInUp mb-15" data-wow-duration="1.1s" data-wow-delay=".1s">Checkout</h2>
                <div class="breadcrumb-list wow fadeInUp" data-wow-duration="1.3s" data-wow-delay=".3s">
                    <a href="#" class="primary-hover"><i class="fa-solid fa-house me-1"></i> Home <i
                            class="fa-regular text-white fa-angle-right"></i></a>
                    <a href="#" class="primary-hover">products <i
                            class="fa-regular text-white fa-angle-right"></i></a>
                    <span> Checkout</span>
                </div>
            </div>
        </section>

 <section class="checkout-area pt-150 pb-130 mt-10 ">
            <div class="container">
                <div class="shopping-cart radius-10 bor sub-bg pe-50">
                    <div class="row">
                <div class="col-lg-8  col-sm-12 order-2 order-lg-1">



                    <!--  -->
                    <div id="accordion">
                        <div class="card mb-3">
                            <button class="card-header border collapsed card-link bg-white d-flex align-items-center justify-content-between" data-toggle="collapse" data-target="#collapseaddress">

                                <b class="header-title float-left">
                                    Shipping Info
                                </b>
                                <i class="fa fa-plus float-right "></i>
                            </button>

                            <div id="collapseaddress" class="collapse show" data-parent="#accordion">
                                <div class="card-body p-0 p-md-3">
                                    <!-- create a form here user email address with shipping address -->
                                    <form action="" id="addShippingAddressForm2">
                                        <label class="d-flex justify-content-end logbtn"  data-toggle="modal" data-target="#loginModal">Login</label>

                                         <div class="checkout__item-left sub-bg">
                                            <h3 class="mb-40">Billing Details</h3>

                                            <div class="form-group">
                                                <label class="mb-10" for="name">Your Name *</label>
                                                <input class="mb-10" name="name" placeholder="Enter your name" id="name" type="text">
                                                <div class="text-danger" id="nameError"></div>
                                            </div>
                                            <div class="form-group">
                                                    <label class="mb-10 w-100" for="phone">Phone *</label>
                                                     <input type="text" class="form-control w-100" autocomplete="tel" id="shipping_phone" name="shipping_phone" placeholder="Phone Number" >
                                                    <div id="shipping_phoneError" class="text-danger invalid-feedback"></div>
                                            </div>
                                            
                                            <div class="form-group">
                                                <label class="mb-10" for="email">Email Address *</label>
                                                <input class="mb-10" name="email" placeholder="Enter your email" id="email" type="email">
                                                <div class="text-danger" id="emailError"></div>
                                            </div>

                                            <div class="form-group">
                                                <label class="mb-10" for="streetAddress">Street Address *</label>
                                                <input placeholder="Enter your shipping address" class="mb-10" id="streetAddress" name="streetAddress" type="text">
                                                <div class="text-danger" id="streetAddressError"></div>
                                            </div>
                                          
                                           
                                        <div class="row">
                                            <div class="col-sm-4">
                                                <div class="form-group">
                                                    <label class="mb-10" for="state">State *</label>
                                                    <input class="mb-10" placeholder="Enter your state" id="state" name="state" type="text">
                                                    <div class="text-danger" id="stateError"></div>
                                                </div>
                                            </div>
                                            <div class="col-sm-4">
                                                <div class="form-group">
                                                    <label class="mb-10" for="city">Town / City *</label>
                                                    <input class="mb-10" placeholder="Enter your city" id="city" name="city" type="text">
                                                    <div class="text-danger" id="cityError"></div>
                                                </div>
                                            </div>
                                            <div class="col-sm-4">
                                                <div class="form-group">
                                                    <label class="mb-10" for="zipCode">ZIP Code *</label>
                                                    <input class="mb-10" placeholder="Enter your zip code" id="zipCode" name="zipCode" type="number">
                                                    <div class="text-danger" id="zipCodeError"></div>
                                                </div>
                                            </div>
                                            <div class="col-sm-12">
                                                <div class="form-group">
                                                    <label class="mb-10" for="country">Country *</label>
                                                    <input class="mb-10" placeholder="Enter your Country" id="country" name="country" type="text">
                                                    <div class="text-danger" id="countryError"></div>
                                                </div>
                                            </div>
                                        </div>
                                            <div class="form-group">
                                                <label class="mb-10" for="phone">Order Notes (Optional)</label>
                                                <textarea placeholder="Note About Your Order . . ." name="notes" id="notes"></textarea>
                                            </div>
                                        
                       

                                        <div class="text-right d-flex align-items-center justify-content-between">
                                            <button type="submit" class="btn theme_btn btn-primary" id="saveAddress">
                                                Save Address
                                            </button>
                                            <button type="reset" class="btn theme_btn btn-secondary reset">
                                                Reset
                                            </button>
                                            
                                        </div>
                                    </div>
                                    </form>
                                    <div id="shippingAddress"></div>
                                </div>
                            </div>
                        </div>
                        <div class=" mb-3">
                            <button class="card-header  border collapsed card-link  d-flex align-items-center justify-content-between" data-toggle="collapse" data-target="#collapseTwo">

                                <div class="header-title float-left">
                                    <b class="header-title float-left">
                                        Shopping Cart
                                    </b>
                                </div>
                                <i class="fa fa-plus float-right "></i>
                            </button>

                            <div id="collapseTwo" class="collapse c-cart"
                                data-parent="#accordion">
                                <div class="card-body">
                                    <div class="course-terms cart" id="cartItems"></div> <!-- course terms -->
                                </div>
                            </div>
                        </div>

                    
                    </div>
                    <!--  -->
                </div>
                <div class="col-lg-4 col-sm-12 order-1 order-lg-2">
                    <div class="" id="cartSubtotal"> </div>
                </div>
            </div>
        </div>
        <!-- <h4 class="mb-4">Your Order</h4> -->
        
     
    </div>
</div>

</main>

    <!--  -->

    <?= view('modal/shippingAddressModal')?>
    <?= view('modal/loginModal')?>
    <?= view('frontend/inc/footerLink') ?>
    <!-- REQUIRED JS ORDER -->
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <script src="<?=base_url('public/assets/template/');?>assets/js/count.js"></script>
    <script src="<?=base_url('public/assets/template/');?>assets/js/auth.js"></script>
    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
    <script src="<?=base_url('public/assets/template/');?>assets/js/checkout.js"></script>

<script>
    mycart();

    function mycart(){
      
        $.ajax({
            url: "<?=base_url('cart/checkout-items');?>",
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

    // 
   $(document).on('submit','#cartForm', function (e) {
    e.preventDefault();
    const formData = $(this).serialize();
    $.ajax({
        url: App.getSiteurl() + "cart/update",
        method: 'POST',
        data: $(this).serialize(),
        success: function (data) {
            if (data.status) {
                toastr.success(data.message);
                cartNotification();
                mycart();
            } else {
                toastr.error(data.message);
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
            toastr.success(data.message);

            // remove item from UI
            document.querySelector(`.cart-item[data-id="${productId}"]`)?.remove();

            document.getElementById('cartCount').innerText = data.cartCount;
            cartNotification();
            mycart();
        } else {
            toastr.error(data.message);
        }
    }

});



</script>
<!-- intlTelInput CSS -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/css/intlTelInput.min.css" />
<!-- intlTelInput JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/intlTelInput.min.js"></script>
<!-- Utils (required for validation) -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/utils.js"></script>

<script>
$(document).ready(function () {
    const input = document.querySelector("#shipping_phone") ?? null;
    if (!input) return;
    // Initialize intlTelInput and store instance in `iti`
    // const iti = window.intlTelInput(input, {
    //     separateDialCode: true,
    //     initialCountry: "in",
    //     preferredCountries: ["in"],
    //     nationalMode: false,
    //     utilsScript: "https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/utils.js"
    // });

    const iti = window.intlTelInput(input, {
        separateDialCode: true,
        initialCountry: "in",
        preferredCountries: ["in", "ae", "us", "gb"],
        nationalMode: false,
        autoPlaceholder: "polite",
        utilsScript: "https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/utils.js"
    });

    const errorMsg = $("#error-msg");
    const validMsg = $("#valid-msg");

    function reset() {
        errorMsg.hide();
        validMsg.hide();
    }

function updateCountryCode() {
    const countryData = iti.getSelectedCountryData();
    $("#phone_country_code").val(countryData.dialCode);
}

// When typing
input.addEventListener("input", function () {
    iti.setNumber(input.value);
    updateCountryCode();
});

// When selecting from the dropdown
input.addEventListener("countrychange", updateCountryCode);

// Set initial value on page load
updateCountryCode();

    // input.addEventListener('blur', function () {
    //     reset();
    //     if (input.value.trim()) {
    //         if (iti.isValidNumber()) {
    //             const countryData = iti.getSelectedCountryData();
    //             if (countryData.iso2 === "in") {
    //                 validMsg.show();
    //                 $("#phone_country_code").val(countryData.dialCode);
    //             } else {
    //                 errorMsg.text("Only Indian (+91) numbers allowed.").show();
    //             }
    //         } else {
    //             errorMsg.text("Invalid number").show();
    //         }
    //     }
    // });

    input.addEventListener('change', reset);
    input.addEventListener('keyup', reset);
});

</script>