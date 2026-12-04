<?php
namespace App\Controllers;
use App\Models\UsersregistrationsModel;
use App\Models\PasswordresetModel;
use App\Services\CartService;
use Config\GoogleAuth;
class AuthController extends BaseController
{
    protected $usersregistrationsModel;
    protected $passwordresetModel;
    function __construct() {
        $this->usersregistrationsModel = new UsersregistrationsModel();
        $this->passwordresetModel = new PasswordresetModel(); 
    }
    public function userLogin() {
        $googleConfig          = new GoogleAuth();
        $page                  = 'Login';
        $googleClientId        = $googleConfig->clientId;
        $googleRedirectEnabled = $googleConfig->isOAuthRedirectConfigured();
        return view('frontend/login', compact('page', 'googleClientId', 'googleRedirectEnabled'));
    }
     public function createAccount() {
        $page ='Create New Account';
        return view('frontend/register',compact('page'));
    }
    public function register()
    {
        if(!$this->request->isAJAX()){
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Invalid request',
            ]);
        }
        $rules = [
            'name' => 'required|min_length[2]',
            'email' => [
                'rules' =>  'required|valid_email|is_unique[usersregistrations.email]',
                'errors' => [
                        'required' => 'Email is required.',
                        'valid_email' => 'Please enter a valid email address.',
                        'is_unique' => 'This email address already exists.'
                    ]
            ],
            'phone' => [ 
                'rules' => 'required|numeric|exact_length[10]|is_unique[usersregistrations.phone]',
                    'errors' => [
                        'required' => 'Phone number is required.',
                        'numeric' => 'Phone number must contain only numbers.',
                        'exact_length' => 'Phone number must be exactly 10 digits.',
                        'is_unique' => 'This phone number already exists.'
                    ]

            ],
            'password' => 'required|min_length[6]|max_length[50]',
            'reviewcheck'   => 'required'
        ];
        if(!$this->validate($rules)){
            return $this->response->setJSON([
                'success' => false,
                'errors' => $this->validator->getErrors(),
            ]);
        }

        $data = [
            'name' => $this->request->getPost('name'),
            'email' => $this->request->getPost('email'),
            'phone' => $this->request->getPost('phone'),
            'password' => password_hash($this->request->getPost('password'),PASSWORD_DEFAULT)
        ];
        $userModel = new UsersregistrationsModel();
        if($userModel->insert($data)){
            session()->set('user', [
                'isLoggedIn' => true,
                'userId' => $userModel->insertID(),
                'name' => $data['name'],
                'email' => $data['email'],
                'phone' => $data['phone'],
            ]);
            //check ani items in his cart 

            return $this->response->setJSON([
                'success' => true,
                'message' => 'User registered successfully',
                'url' => base_url('checkout')
            ]);
        }
        return $this->response->setJSON([
            'success' => false,
            'message' => 'User registration failed',
        ]);
    }
    public function login()
    {
        if(!$this->request->isAJAX()){
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Invalid request',
            ]);
        }
        $rules = [
            'username' => 'required',
            'pwd' => 'required|min_length[6]|max_length[50]',
        ];
        if(!$this->validate($rules)){
            return $this->response->setJSON([
                'success' => false,
                'errors' => $this->validator->getErrors(),
            ]);
        }
        $userModel = new UsersregistrationsModel();
        $user = $userModel->where('email', $this->request->getPost('username'))->orWhere('phone', $this->request->getPost('username'))->first();
        if($user){
            if(password_verify($this->request->getPost('pwd'), $user['password'])){
                if($user['status'] ==0) {
                    return $this->response->setJSON([
                        'success' => false,
                        'errors' => ['pwd' => 'Your Account is Blocked Please contact to Our team'],
                    ]);
                }
                session()->set('user', [
                    'isLoggedIn' => true,
                    'userId' => $user['id'],
                    'name' => $user['name'],
                    'email' => $user['email'],
                    'phone' => $user['phone'],
                ]);
                return $this->response->setJSON([
                    'success' => true,
                    'message' => 'User logged in successfully',
                    'url' => base_url('checkout')
                ]);
            }else{
                return $this->response->setJSON([
                    'success' => false,
                    'errors' => ['pwd' => 'Invalid password'],
                ]);
            }
        }else{
            return $this->response->setJSON([
                'success' => false,
                'errors' => ['username' => 'Invalid username'],
            ]);
        }
        return $this->response->setJSON([
            'success' => false,
            'message' => 'Invalid username or password',
        ]);
    }

    public function forgotPassword() {
        $page = "Forgot Password";
        return view('frontend/forgot-password',compact('page'));
    }

    public function emielVerify() {
        $emailService = \Config\Services::email();
        $rules = [
            'username' => 'required',
        ];
        if(!$this->validate($rules)){
            return $this->response->setJSON([
                'success' => false,
                'errors' => $this->validator->getErrors(),
            ]);
        }
        $userModel = new UsersregistrationsModel();
        $user = $userModel->where('email', $this->request->getPost('username'))->first();
        $token = bin2hex(random_bytes(32));

        if($user){
            $otp = rand(100000, 999999);
           // $userModel->update($user['id'], ['otp' => $otp]);
            $email = $this->request->getPost('username');
            $subject = "Reset Password";
            //some deyaild text
            $message = "<p>Dear User,</p>
            <p>You have requested to reset your password. Please use the OTP below to reset your password.</p>
            <p>OTP: " . $otp . "</p>
            <p>This OTP will expire in 10 minutes.</p>
            <p>Thank you,</p>
            <p>Royal Alliance Ayurveda</p>";
            $emailService->setTo($email);
            $emailService->setSubject($subject);
            $emailService->setMessage($message);

            $this->passwordresetModel->insert([
                'user_id' => $user['id'],
                'email' => $email,
                'token' => $token,
                'otp'   => $otp,
                'expires_at' => date('Y-m-d H:i:s', strtotime('+10 minutes')),
                'created_at' => date('Y-m-d H:i:s'),
                'used' => 0
            ]);
            session()->set('reset_email', $email);
            if($emailService->send()){
                return $this->response->setJSON([
                    'success' => true,
                    'message' => 'OTP sent successfully',
                    'url' => base_url('otp-verification')
                ]);
            }else{
                return $this->response->setJSON([
                    'success' => false,
                    'errors' => ['username'=> 'OTP not sent'],
                    'message' => 'OTP not sent',
                ]);
            }
        }else{
            return $this->response->setJSON([
                'success' => false,
                'errors' => ['username'=> 'User not found'],
                'message' => 'User not found',
            ]);
        }
    }

    public function otppage() {
        if(!session()->get('reset_email')){
            return redirect()->to(base_url('forgot-password'));
        }
        $page = "OTP Verification";
        return view('frontend/otp-verification',compact('page'));
    }

    public function verifyOtp() {
        if(!$this->request->isAJAX()){
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Invalid request',
            ]);
        }
        $rules = [
            'otp' => 'required|numeric|exact_length[6]',
        ];
        if(!$this->validate($rules)){
            return $this->response->setJSON([
                'success' => false,
                'errors' => $this->validator->getErrors(),
            ]);
        }
        $userModel = new UsersregistrationsModel();
        $user = $userModel->where('email', session()->get('reset_email'))->first();
        if($user){
            //select only last Otp
            $passwordReset = $this->passwordresetModel->where('email', session()->get('reset_email'))->where('otp', $this->request->getPost('otp'))->orderBy('id','DESC')->first();
            if($passwordReset){
                if($passwordReset['expires_at'] < date('Y-m-d H:i:s')){
                    return $this->response->setJSON([
                        'success' => false,
                        'errors' => ['otp' => 'OTP has expired'],
                        'message' => 'OTP has expired',
                    ]);
                }
                if($passwordReset['used'] == 1){
                    return $this->response->setJSON([
                        'success' => false,
                        'errors' => ['otp' => 'OTP Invalid'],
                        'message' => 'OTP Invalid',
                    ]);
                }
               
                return $this->response->setJSON([
                    'success' => true,
                    'message' => 'OTP verified successfully',
                    'url' => base_url('reset-password/').$passwordReset['token']
                ]);
            }else{
                return $this->response->setJSON([
                    'success' => false,
                    'errors' => ['otp' => 'Invalid OTP'],
                    'message' => 'Invalid OTP',
                ]);
            }
        }else{
            return $this->response->setJSON([
                'success' => false,
                'errors' => ['otp' => 'User not found'],
                'message' => 'User not found',
            ]);
        }
    }

    public function resendOtp()
    {
        $email = session()->get('reset_email');

        if (!$email) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Session expired'
            ]);
        }

        $lastOtp = $this->passwordresetModel->where('email', $email)->orderBy('id','DESC')->first();

        if($lastOtp){

            $cooldown = 30; // seconds

            $lastTime = strtotime($lastOtp['created_at']);
            $current = time();

            if(($current - $lastTime) < $cooldown){

                $remaining = $cooldown - ($current - $lastTime);

                return $this->response->setJSON([
                    'success'=>false,
                    'message'=>"Please wait {$remaining} seconds before resending OTP"
                ]);

            }
        }

        $userModel = $this->usersregistrationsModel;
        $user = $userModel->where('email',$email)->first();
        //update the bore all otp is used 
        $this->passwordresetModel->where('email', $email)->where('user_id', $user['id'])->set(['used' => 1])->update(); 

        $otp = random_int(100000,999999);
        $token = bin2hex(random_bytes(32));
        $this->passwordresetModel->insert([
            'user_id'=>$user['id'],
            'email'=>$email,
            'token'=> $token,
            'otp'=>$otp,
            'expires_at'=>date('Y-m-d H:i:s',strtotime('+10 minutes')),
            'created_at'=>date('Y-m-d H:i:s'),
            'used'=>0
        ]);

        $emailService = \Config\Services::email();

        $emailService->setTo($email);
        $emailService->setSubject("Resend OTP");
        $emailService->setMessage("<h3>Your OTP: ".$otp."</h3>");

        $emailService->send();

        return $this->response->setJSON([
            'success'=>true,
            'message'=>'OTP resent successfully'
        ]);
    }

    public function resetPasswordRequest($token) {
        if(!session()->get('reset_email')){
            return redirect()->to(base_url('forgot-password'));
        }
        $password = $this->request->getPost('password');

        $reset = $this->passwordresetModel->where('token',$token)->first();
        if(!$reset){
            return "Invalid token";
        }
        $page = "Reset Password";
        return view('frontend/reset-password',compact('page','token'));
    }

    public function resetpassword(){
        if(!$this->request->isAjax()) {
            return $this->response->setJSON(['success' => false,'message' => "invalid Request"]);
        }
        $rules = [
            'reset_password' => 'required|min_length[6]',
            'confirm_password' => 'required|matches[reset_password]',
        ];

        if(!$this->validate($rules)){
            return $this->response->setJSON([
                'success' => false,
                'errors' => $this->validator->getErrors(),
            ]);
        }

        $password = $this->request->getPost('reset_password');
        $confirm_password = $this->request->getPost('confirm_password');
        $token = $this->request->getPost('token');

        $reset = $this->passwordresetModel->where('token',$token)->first();
        if(empty($reset)){
            return $this->response->setJSON([
                'success' => false,
                'errors' => ['confirm_password' => 'invalid Token'],
                'message' => 'Invalid token',
            ]);
        }
        $user = $this->usersregistrationsModel->where('id',$reset['user_id'])->first();
        //set token expire no not 
        if($reset['expires_at'] < date('Y-m-d H:i:s')){
            return $this->response->setJSON([
                'success' => false,
                'errors' => ['confirm_password' => 'Time out Your Token is expired . Try to generate new toke click the forgot password'],
                'message' => 'Token has expired',
            ]);
        }
        if($reset['used'] == 1){
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Token has already been used',
            ]);
        }
        if(!$user){
            return $this->response->setJSON([
                'success' => false,
                'message' => 'User not found',
            ]);
        }

       $this->usersregistrationsModel->update($user['id'],[
            'password' => password_hash($password,PASSWORD_DEFAULT),
        ]);

        $this->passwordresetModel->update($reset['id'],[
            'used' => 1,
        ]);
        //clear session
        session()->remove('reset_email');

        return $this->response->setJSON([
            'success' => true,
            'message' => 'Password reset successfully',
            'url' => base_url('login'),
        ]);
    }


    public function logout() {
        $session = session();
        $session->remove('user');
        return  redirect()->to(base_url(''));
    }

    /**
     * Sign in or register a user using a Google Identity Services ID token (POST auth/google-token)
     */
    public function googleTokenLogin()
    {
        $googleConfig = new GoogleAuth();
        if (!$googleConfig->isConfigured()) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Google Sign-In is not configured on the server.',
            ]);
        }

        $payload = $this->request->getJSON(true);
        if (!is_array($payload)) {
            $payload = $this->request->getPost();
        }
        $credential = trim((string) ($payload['credential'] ?? ''));

        if ($credential === '') {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Missing Google credential token.',
            ]);
        }

        $tokenInfoUrl = 'https://oauth2.googleapis.com/tokeninfo?id_token=' . urlencode($credential);
        $ch = curl_init($tokenInfoUrl);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT        => 15,
        ]);
        $rawBody  = curl_exec($ch);
        $httpCode = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlErr  = curl_error($ch);
        curl_close($ch);

        if ($rawBody === false || $httpCode !== 200) {
            log_message('error', 'Google tokeninfo failed: HTTP ' . $httpCode . ' ' . $curlErr);
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Unable to verify Google token. Please try again.',
            ]);
        }

        $googleUser = json_decode($rawBody, true);
        if (!is_array($googleUser)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Invalid response from Google verification.',
            ]);
        }

        $aud           = (string) ($googleUser['aud'] ?? '');
        $iss           = (string) ($googleUser['iss'] ?? '');
        $exp           = (int) ($googleUser['exp'] ?? 0);
        $emailVerified = filter_var($googleUser['email_verified'] ?? false, FILTER_VALIDATE_BOOLEAN);

        if (
            $aud !== $googleConfig->clientId ||
            !in_array($iss, ['accounts.google.com', 'https://accounts.google.com'], true) ||
            !$emailVerified ||
            $exp <= time()
        ) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Google authentication could not be verified.',
            ]);
        }

        $user = $this->usersregistrationsModel->findOrCreateGoogleUser($googleUser);
        if (!$user) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to create or load user account.',
            ]);
        }

        if ((int) ($user['status'] ?? 1) === 0) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Your account is blocked. Please contact our team.',
            ]);
        }

        $this->setUserSession($user);

        return $this->response->setJSON([
            'success' => true,
            'message' => 'Logged in with Google successfully!',
            'url'     => $this->getPostLoginRedirectUrl(),
        ]);
    }

    /**
     * Redirect user to Google OAuth 2.0 consent screen (GET auth/google)
     */
    public function googleRedirect()
    {
        $googleConfig = new GoogleAuth();
        if (!$googleConfig->isOAuthRedirectConfigured()) {
            session()->setFlashdata('auth_error', 'Google OAuth redirect requires google.clientSecret in .env.');
            return redirect()->to(base_url('login'));
        }

        $state = bin2hex(random_bytes(16));
        session()->set('google_oauth_state', $state);

        $params = http_build_query([
            'client_id'     => $googleConfig->clientId,
            'redirect_uri'  => $googleConfig->getRedirectUri(),
            'response_type' => 'code',
            'scope'         => 'openid email profile',
            'state'         => $state,
            'prompt'        => 'select_account',
            'access_type'   => 'online',
        ]);

        return redirect()->to('https://accounts.google.com/o/oauth2/v2/auth?' . $params);
    }

    /**
     * Handle Google OAuth 2.0 callback (GET auth/google/callback)
     */
    public function googleCallback()
    {
        $googleConfig = new GoogleAuth();
        if (!$googleConfig->isOAuthRedirectConfigured()) {
            session()->setFlashdata('auth_error', 'Google OAuth is not configured.');
            return redirect()->to(base_url('login'));
        }

        $error = $this->request->getGet('error');
        if (!empty($error)) {
            session()->setFlashdata('auth_error', 'Google sign-in was cancelled.');
            return redirect()->to(base_url('login'));
        }

        $state      = (string) $this->request->getGet('state');
        $savedState = (string) session()->get('google_oauth_state');
        session()->remove('google_oauth_state');

        if ($state === '' || $savedState === '' || !hash_equals($savedState, $state)) {
            session()->setFlashdata('auth_error', 'Invalid Google login state. Please try again.');
            return redirect()->to(base_url('login'));
        }

        $code = trim((string) $this->request->getGet('code'));
        if ($code === '') {
            session()->setFlashdata('auth_error', 'Authorization code missing from Google response.');
            return redirect()->to(base_url('login'));
        }

        $ch = curl_init('https://oauth2.googleapis.com/token');
        curl_setopt_array($ch, [
            CURLOPT_POST           => true,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT        => 15,
            CURLOPT_POSTFIELDS     => http_build_query([
                'code'          => $code,
                'client_id'     => $googleConfig->clientId,
                'client_secret' => $googleConfig->clientSecret,
                'redirect_uri'  => $googleConfig->getRedirectUri(),
                'grant_type'    => 'authorization_code',
            ]),
        ]);
        $tokenBody = curl_exec($ch);
        $httpCode  = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        $tokenData = $tokenBody ? json_decode($tokenBody, true) : null;
        if ($httpCode !== 200 || empty($tokenData['access_token'])) {
            session()->setFlashdata('auth_error', 'Failed to exchange Google authorization code.');
            return redirect()->to(base_url('login'));
        }

        $userInfoCh = curl_init('https://openidconnect.googleapis.com/v1/userinfo');
        curl_setopt_array($userInfoCh, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT        => 15,
            CURLOPT_HTTPHEADER     => ['Authorization: Bearer ' . $tokenData['access_token']],
        ]);
        $profileBody = curl_exec($userInfoCh);
        $profileCode = (int) curl_getinfo($userInfoCh, CURLINFO_HTTP_CODE);
        curl_close($userInfoCh);

        $googleUser = $profileBody ? json_decode($profileBody, true) : null;
        if ($profileCode !== 200 || !is_array($googleUser) || empty($googleUser['email'])) {
            session()->setFlashdata('auth_error', 'Could not retrieve Google profile details.');
            return redirect()->to(base_url('login'));
        }

        $user = $this->usersregistrationsModel->findOrCreateGoogleUser($googleUser);
        if (!$user) {
            session()->setFlashdata('auth_error', 'Unable to register Google user account.');
            return redirect()->to(base_url('login'));
        }

        if ((int) ($user['status'] ?? 1) === 0) {
            session()->setFlashdata('auth_error', 'Your account is blocked. Please contact our team.');
            return redirect()->to(base_url('login'));
        }

        $this->setUserSession($user);
        return redirect()->to($this->getPostLoginRedirectUrl());
    }

    private function setUserSession(array $user): void
    {
        session()->set('user', [
            'isLoggedIn' => true,
            'userId'     => $user['id'],
            'name'       => $user['name'],
            'email'      => $user['email'],
            'phone'      => $user['phone'] ?? '',
        ]);
    }

    private function getPostLoginRedirectUrl(): string
    {
        try {
            $cart = (new CartService())->getMyCart();
            if (!empty($cart)) {
                return base_url('checkout');
            }
        } catch (\Throwable $e) {}

        return base_url('my-account');
    }
}