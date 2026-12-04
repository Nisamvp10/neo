<?= view('frontend/inc/header') ?>
   <!-- Breadcumb Section Start -->
      
    <!-- main-area -->
    <main class="main-area fix">

        <!-- login-area -->
        <section class="login__area breadcrumb__area">
            <div class="container p-5 mt-5">
                <div class="row gx-0">
                    
                    <div class="form-wrapper">
                        <div class="login__form-wrap">
                            <h3 class="title text-center pb-3">welcome to <?=getappdata('company_name');?></h3>
                            <p class="subtg"> Neon Stories is more than just a signage brand — we are creators of light, emotion and identity. We design and craft custom neon signs that bring brands, spaces and stories to life. </p>

                            <?php if (session()->getFlashdata('auth_error')): ?>
                                <div class="alert alert-danger py-2 px-3 small mb-3" role="alert">
                                    <?= esc(session()->getFlashdata('auth_error')) ?>
                                </div>
                            <?php endif; ?>

                            <div class="login__form-social">
                                <div id="googleSignInContainer"
                                     class="google-signin-box"
                                     data-client-id="<?= esc($googleClientId ?? '') ?>"
                                     data-token-url="<?= base_url('auth/google-token') ?>"
                                     data-redirect-url="<?= base_url('auth/google') ?>"
                                     data-redirect-enabled="<?= !empty($googleRedirectEnabled) ? '1' : '0' ?>">
                                    <div id="googleSignInBtn" class="google-gsi-slot"></div>
                                    <a href="<?= !empty($googleRedirectEnabled) ? base_url('auth/google') : '#google-signin' ?>"
                                       id="googleFallbackBtn"
                                       class="google-custom-btn">
                                        <svg width="20" height="20" viewBox="0 0 48 48" aria-hidden="true">
                                            <path fill="#EA4335" d="M24 9.5c3.54 0 6.71 1.22 9.21 3.6l6.85-6.85C35.9 2.38 30.47 0 24 0 14.62 0 6.51 5.38 2.56 13.22l7.98 6.19C12.43 13.72 17.74 9.5 24 9.5z"/>
                                            <path fill="#4285F4" d="M46.98 24.55c0-1.57-.15-3.09-.38-4.55H24v9.02h12.94c-.58 2.96-2.26 5.48-4.78 7.18l7.73 6c4.51-4.18 7.09-10.36 7.09-17.65z"/>
                                            <path fill="#FBBC05" d="M10.53 28.59c-.48-1.45-.76-2.99-.76-4.59s.27-3.14.76-4.59l-7.98-6.19C.92 16.46 0 20.12 0 24c0 3.88.92 7.54 2.56 10.78l7.97-6.19z"/>
                                            <path fill="#34A853" d="M24 48c6.48 0 11.93-2.13 15.89-5.81l-7.73-6c-2.15 1.45-4.92 2.3-8.16 2.3-6.26 0-11.57-4.22-13.47-9.91l-7.98 6.19C6.51 42.62 14.62 48 24 48z"/>
                                        </svg>
                                        <span>Continue with Google</span>
                                    </a>
                                    <div id="googleAuthStatus" class="google-auth-status d-none">
                                        <span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>
                                        Signing you in with Google...
                                    </div>
                                    <div id="googleAuthError" class="alert alert-danger py-2 px-3 small mt-2 mb-0 d-none" role="alert"></div>
                                </div>

                                <div class="login-or-divider">
                                    <span>or sign in with email</span>
                                </div>
                            </div>
                            <!-- <span class="divider">Enter your Credentials to access your account</span> -->
                            <form action="#" class="login__form" id="loginForm" method="POST">
                                <div class="form__grp">
                                    <span class="formIcon"><svg xmlns="http://www.w3.org/2000/svg" version="1.1" xmlns:xlink="http://www.w3.org/1999/xlink" width="25" height="25" x="0" y="0" viewBox="0 0 512 512" style="enable-background:new 0 0 512 512" xml:space="preserve" class=""><g><path d="M392 458H120C53.832 458 0 404.168 0 338V174C0 107.832 53.832 54 120 54h272c66.168 0 120 53.832 120 120v164c0 66.168-53.832 120-120 120M120 94c-44.112 0-80 35.888-80 80v164c0 44.112 35.888 80 80 80h272c44.112 0 80-35.888 80-80V174c0-44.112-35.888-80-80-80zm209.286 197.406 98.855-75.512c8.778-6.705 10.458-19.256 3.753-28.034-6.706-8.778-19.256-10.458-28.034-3.753l-98.843 75.503c-28.541 21.769-68.4 21.785-96.96.055l-95.781-74.455c-8.721-6.78-21.287-5.205-28.065 3.516s-5.205 21.286 3.516 28.065l95.855 74.512.146.112c21.424 16.34 47.094 24.509 72.77 24.509s51.357-8.174 72.788-24.518" fill="#000000" opacity="1" data-original="#000000" class=""></path></g></svg></span>
                                    <input type="email" placeholder="Your email" name="username" id="username">
                                    <div class="invalid-feedback" id="usernameError"></div>
                                </div>
                                <div class="form__grp">
                                    <span class="formIcon toggle-password" data-target="password"><svg xmlns="http://www.w3.org/2000/svg" version="1.1" xmlns:xlink="http://www.w3.org/1999/xlink" width="25" height="25" x="0" y="0" viewBox="0 0 128 128" style="enable-background:new 0 0 512 512" xml:space="preserve" class=""><g><path d="m79.891 65.078 7.27-7.27C87.69 59.787 88 61.856 88 64c0 13.234-10.766 24-24 24-2.144 0-4.213-.31-6.192-.839l7.27-7.27a15.93 15.93 0 0 0 14.813-14.813m47.605-3.021c-.492-.885-7.47-13.112-21.11-23.474l-5.821 5.821c9.946 7.313 16.248 15.842 18.729 19.602C114.553 71.225 95.955 96 64 96c-4.792 0-9.248-.613-13.441-1.591l-6.573 6.573C50.029 102.835 56.671 104 64 104c41.873 0 62.633-36.504 63.496-38.057a4 4 0 0 0 0-3.886m-16.668-39.229-88 88C22.047 111.609 21.023 112 20 112s-2.047-.391-2.828-1.172a3.997 3.997 0 0 1 0-5.656l11.196-11.196C10.268 83.049 1.071 66.964.504 65.943a4 4 0 0 1 0-3.887C1.367 60.504 22.127 24 64 24c10.827 0 20.205 2.47 28.222 6.122l12.95-12.95c1.563-1.563 4.094-1.563 5.656 0s1.563 4.094 0 5.656M34.333 88.011 44.46 77.884C41.663 73.96 40 69.175 40 64c0-13.234 10.766-24 24-24 5.175 0 9.96 1.663 13.884 4.459l8.189-8.189C79.603 33.679 72.251 32 64 32 32.045 32 13.447 56.775 8.707 63.994c3.01 4.562 11.662 16.11 25.626 24.017m15.934-15.935 21.809-21.809C69.697 48.862 66.958 48 64 48c-8.822 0-16 7.178-16 16 0 2.958.862 5.697 2.267 8.076" fill="#000000" opacity="1" data-original="#000000" class=""></path></g></svg></span>
                                    <input type="password" placeholder="Password" name="password" id="password">
                                    <div class="invalid-feedback" id="passwordError"></div>
                                </div>
                                <div class="account__check">
                                    <div class="account__check-remember d-none">
                                        <input type="checkbox" class="form-check-input" value="" id="terms-check">
                                    </div>
                                    <div class="account__check-forgot">
                                        <a href="<?=base_url('forgot-password');?>">Forgot Password?</a>
                                    </div>
                                </div>
                                <button type="submit" class="tg-btn tg-btn-three btn-neon">Log in</button>
                            </form>
                            <div class="account__switch">
                                <p>Have no account yet?<a href="<?=base_url('register');?>">Sign up</a></p>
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
<?php if (!empty($googleClientId)): ?>
<script src="https://accounts.google.com/gsi/client" async defer></script>
<?php endif; ?>
<script src="<?=base_url('public/assets/template/');?>assets/js/google-auth.js"></script>
<script>


</script>
