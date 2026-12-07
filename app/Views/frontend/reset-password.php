<?= view('frontend/inc/header') ?>


    <main class="main-area fix">
      
    <!-- Login Section start  -->
     <section class="login__area breadcrumb__area">
 <section class="login__area breadcrumb__area">
           <div class="container p-5 mt-5">
               <div class="row gx-0">
                  <div class="form-wrapper">
                       <div class="login__form-wrap">

                            <div class="contact-content">
                                <h2 class="title text-center">Reset Password</h2>
                                <p class="subtg">Enter your new password</p>
                                <form id="resetPwdForm" method="POST" class="contact-form-items login__form ">
                                    <div class="row g-4 form__grp"> 
                                        <div class="col-lg-12 wow fadeInUp" data-wow-delay=".5s">
                                            <div class="form-clt">
                                               <span class="formIcon toggle-password" data-target="reset_password"><svg xmlns="http://www.w3.org/2000/svg" version="1.1" xmlns:xlink="http://www.w3.org/1999/xlink" width="25" height="25" x="0" y="0" viewBox="0 0 128 128" style="enable-background:new 0 0 512 512" xml:space="preserve" class=""><g><path d="m79.891 65.078 7.27-7.27C87.69 59.787 88 61.856 88 64c0 13.234-10.766 24-24 24-2.144 0-4.213-.31-6.192-.839l7.27-7.27a15.93 15.93 0 0 0 14.813-14.813m47.605-3.021c-.492-.885-7.47-13.112-21.11-23.474l-5.821 5.821c9.946 7.313 16.248 15.842 18.729 19.602C114.553 71.225 95.955 96 64 96c-4.792 0-9.248-.613-13.441-1.591l-6.573 6.573C50.029 102.835 56.671 104 64 104c41.873 0 62.633-36.504 63.496-38.057a4 4 0 0 0 0-3.886m-16.668-39.229-88 88C22.047 111.609 21.023 112 20 112s-2.047-.391-2.828-1.172a3.997 3.997 0 0 1 0-5.656l11.196-11.196C10.268 83.049 1.071 66.964.504 65.943a4 4 0 0 1 0-3.887C1.367 60.504 22.127 24 64 24c10.827 0 20.205 2.47 28.222 6.122l12.95-12.95c1.563-1.563 4.094-1.563 5.656 0s1.563 4.094 0 5.656M34.333 88.011 44.46 77.884C41.663 73.96 40 69.175 40 64c0-13.234 10.766-24 24-24 5.175 0 9.96 1.663 13.884 4.459l8.189-8.189C79.603 33.679 72.251 32 64 32 32.045 32 13.447 56.775 8.707 63.994c3.01 4.562 11.662 16.11 25.626 24.017m15.934-15.935 21.809-21.809C69.697 48.862 66.958 48 64 48c-8.822 0-16 7.178-16 16 0 2.958.862 5.697 2.267 8.076" fill="#000000" opacity="1" data-original="#000000" class=""></path></g></svg></span>
                                                <input type="password" name="reset_password" id="reset_password" placeholder="Enter your Password">
                                                <div class="invalid-feedback" id="reset_passwordError"></div>
                                                <input type="hidden" name="token" value="<?=$token ??''?>" />
                                            </div>
                                        </div>   
                                           <div class="col-lg-12 wow fadeInUp" data-wow-delay=".5s">
                                            <div class="form-clt">
                                                <span class="formIcon toggle-password" data-target="confirm_password"><svg xmlns="http://www.w3.org/2000/svg" version="1.1" xmlns:xlink="http://www.w3.org/1999/xlink" width="25" height="25" x="0" y="0" viewBox="0 0 128 128" style="enable-background:new 0 0 512 512" xml:space="preserve" class=""><g><path d="m79.891 65.078 7.27-7.27C87.69 59.787 88 61.856 88 64c0 13.234-10.766 24-24 24-2.144 0-4.213-.31-6.192-.839l7.27-7.27a15.93 15.93 0 0 0 14.813-14.813m47.605-3.021c-.492-.885-7.47-13.112-21.11-23.474l-5.821 5.821c9.946 7.313 16.248 15.842 18.729 19.602C114.553 71.225 95.955 96 64 96c-4.792 0-9.248-.613-13.441-1.591l-6.573 6.573C50.029 102.835 56.671 104 64 104c41.873 0 62.633-36.504 63.496-38.057a4 4 0 0 0 0-3.886m-16.668-39.229-88 88C22.047 111.609 21.023 112 20 112s-2.047-.391-2.828-1.172a3.997 3.997 0 0 1 0-5.656l11.196-11.196C10.268 83.049 1.071 66.964.504 65.943a4 4 0 0 1 0-3.887C1.367 60.504 22.127 24 64 24c10.827 0 20.205 2.47 28.222 6.122l12.95-12.95c1.563-1.563 4.094-1.563 5.656 0s1.563 4.094 0 5.656M34.333 88.011 44.46 77.884C41.663 73.96 40 69.175 40 64c0-13.234 10.766-24 24-24 5.175 0 9.96 1.663 13.884 4.459l8.189-8.189C79.603 33.679 72.251 32 64 32 32.045 32 13.447 56.775 8.707 63.994c3.01 4.562 11.662 16.11 25.626 24.017m15.934-15.935 21.809-21.809C69.697 48.862 66.958 48 64 48c-8.822 0-16 7.178-16 16 0 2.958.862 5.697 2.267 8.076" fill="#000000" opacity="1" data-original="#000000" class=""></path></g></svg></span>
                                                <input type="password" name="confirm_password" id="confirm_password" placeholder="Enter your Password">
                                                <div class="invalid-feedback" id="confirm_passwordError"></div>
                                            </div>
                                        </div>  

                                        <div class="col-lg-12 wow fadeInUp" data-wow-delay=".9s">
                                            <button type="submit" id="resetOtpBtn" class="w-100 tg-btn tg-btn-three btn-neon">
                                                Reset Password
                                            </button>
                                        </div>
                                    </div>
                                </form>

                              
                                <h5 class="contact-content__logtitle center">Forgot Password  <a href="<?=base_url('forgot-password') ;?>">Forgot Password</a> |</h5>
                             </div>
                       </div>
                    </div>
                    
                 
               </div>
            </div>
      
     </section>
    </main>

<?= view('frontend/inc/footerLink') ?>
<script src="<?=base_url('public/assets/template/');?>assets/js/auth.js"></script>
