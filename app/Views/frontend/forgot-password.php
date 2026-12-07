<?= view('frontend/inc/header') ?>
   <main class="main-area fix">

        <!-- login-area -->
       <section class="login__area breadcrumb__area">
           <div class="container p-5 mt-5">
               <div class="row gx-0">

                   <div class="form-wrapper">
                       <div class="login__form-wrap">

                    <div class="col-md-12">
                        <div class="login__left-side">
                            <div class="login__left-content">
                                <h4 class="title text-center pb-3">Forgot Password</h4>
                               <p class="subtg"> Enter your email address to reset your password </p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="login__form-wrap">
                          
                            <form id="forgotPasswordForm" method="POST" class="contact-form-items login__form">
                                    <div class="row g-4 form__grp"> 
                                        <div class="col-lg-12 wow fadeInUp" data-wow-delay=".5s">
                                            <div class="form-clt">
                                                <span class="formIcon"><svg xmlns="http://www.w3.org/2000/svg" version="1.1" xmlns:xlink="http://www.w3.org/1999/xlink" width="25" height="25" x="0" y="0" viewBox="0 0 512 512" style="enable-background:new 0 0 512 512" xml:space="preserve" class=""><g><path d="M392 458H120C53.832 458 0 404.168 0 338V174C0 107.832 53.832 54 120 54h272c66.168 0 120 53.832 120 120v164c0 66.168-53.832 120-120 120M120 94c-44.112 0-80 35.888-80 80v164c0 44.112 35.888 80 80 80h272c44.112 0 80-35.888 80-80V174c0-44.112-35.888-80-80-80zm209.286 197.406 98.855-75.512c8.778-6.705 10.458-19.256 3.753-28.034-6.706-8.778-19.256-10.458-28.034-3.753l-98.843 75.503c-28.541 21.769-68.4 21.785-96.96.055l-95.781-74.455c-8.721-6.78-21.287-5.205-28.065 3.516s-5.205 21.286 3.516 28.065l95.855 74.512.146.112c21.424 16.34 47.094 24.509 72.77 24.509s51.357-8.174 72.788-24.518" fill="#000000" opacity="1" data-original="#000000" class=""></path></g></svg></span>
                                                <input type="text" name="username" id="username" placeholder="Enter your email">
                                                <div class="invalid-feedback" id="usernameError"></div>
                                            </div>
                                        </div>                                       
                                        <div class="col-lg-12 wow fadeInUp" data-wow-delay=".9s">
                                            <button type="submit" id="forgotPasswordBtn" class="w-100 tg-btn tg-btn-three btn-neon">
                                                Send Reset Code
                                            </button>
                                        </div>
                                    </div>
                                </form>

                            <div class="account__switch">
                                <p>Have no account yet?<a href="<?=base_url('register');?>">Sign up</a></p>
                            </div>
                        </div>
                    </div>
                   </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- login-area-end -->


    </main>



<?= view('frontend/inc/footerLink') ?>
<script src="<?=base_url('public/assets/template/');?>assets/js/auth.js"></script>
