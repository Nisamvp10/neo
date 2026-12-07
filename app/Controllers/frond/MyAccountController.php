<?php
namespace App\Controllers\frond;
use CodeIgniter\Controller;
use App\Models\UsersregistrationsModel;
use App\Models\CustomerOrderModel;
use App\Models\CustomerOrderItemsModel;
use App\Models\ShippingAddressModel;

class MyAccountController extends Controller
{
    protected $usersregistrationsModel;
    protected $customerOrdersModel;
    protected $customerOrderItemsModel;
    protected $shippingAddressModel;
    function __construct()
    {
        $this->usersregistrationsModel = new UsersregistrationsModel();
        $this->customerOrdersModel = new CustomerOrderModel();
        $this->customerOrderItemsModel = new CustomerOrderItemsModel();
        $this->shippingAddressModel = new ShippingAddressModel();
    }
    public function index()
    { 
        $page = 'my-account';
        $thisUser = session('user');
        $userData = $this->usersregistrationsModel->select('id,name,phone,email')->where('id', $thisUser['userId'])->get()->getRow();
        $recentOrders = $this->customerOrdersModel->select('customer_orders.*,COUNT(coi.id) as total_items')
        ->where('user_id', $thisUser['userId'])->orderBy('id', 'DESC')
        ->join('customer_orders_items as coi','coi.customer_order_id = customer_orders.id','left')
        ->groupBy('customer_orders.id')
        ->findAll(8);
        $orders = $this->customerOrdersModel->select('customer_orders.*,COUNT(coi.id) as total_items')
        ->where('user_id', $thisUser['userId'])->orderBy('id', 'DESC')
        ->join('customer_orders_items as coi','coi.customer_order_id = customer_orders.id','left')
        ->groupBy('customer_orders.id')
        ->findAll();
        $defaultSHippingAddress = $this->shippingAddressModel->where('user_id', $thisUser['userId'])->where('is_default', 1)->get()->getRow();
        return view('frontend/myaccount/index',compact('userData','recentOrders','orders','defaultSHippingAddress','page'));
    }

    public function myDataupdate() {
        $thisUser = session('user');
        $userId = $thisUser['userId'];
         $rules = [
            'name' => 'required|min_length[2]',
            'phone' => "required|numeric|exact_length[10]|is_unique[usersregistrations.phone,id,{$userId}]",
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
        ];
        $userModel = new UsersregistrationsModel();
        if($userModel->update($userId,$data)) {
            return $this->response->setJSON([
                'success' => true,
                'message' => 'Your data Updated successfully',
            ]); 
        }else{
            return $this->response->setJSON([
                'success' => true,
                'message' => 'Oops Please try later',
            ]);
        }
    }
    public function changePassword() {
        $thisUser = session('user');
        $userId = $thisUser['userId'];
         $rules = [
            'currentPassword' => 'required',
            'newPassword' => 'required|min_length[6]',
            'confirmPassword' => 'required|matches[newPassword]',
        ];

        if(!$this->validate($rules)){
            return $this->response->setJSON([
                'success' => false,
                'errors' => $this->validator->getErrors(),
            ]);
        }

        $userModel = new UsersregistrationsModel();
        $user = $userModel->where('id', $userId)->get()->getRow();
        if(!password_verify($this->request->getPost('currentPassword'), $user->password)) {
            return $this->response->setJSON([
                'success' => false,
                'errors' => ['currentPassword' => 'Current password is incorrect'],
            ]);
        }

         $data = [
            'password' => password_hash($this->request->getPost('newPassword'), PASSWORD_DEFAULT),
        ];
        $userModel = new UsersregistrationsModel();
        if($userModel->update($userId,$data)) {
            $this->sendOrderMail($userId);
            return $this->response->setJSON([
                'success' => true,
                'message' => 'Your password Updated successfully',
            ]); 
        }else{
            return $this->response->setJSON([
                'success' => true,
                'message' => 'Oops Please try later',
            ]);
        }
    }

    private function sendOrderMail($userId){
        $emailService = \Config\Services::email();
        $user = $this->usersregistrationsModel->where('id', $userId)->get()->getRow();
        
        $emailService->setTo($user->email);
        $emailService->setSubject('Your Password Changed');
        $emailService->setMessage(
            'Hello ' . $user->name . ',<br><br>' .
            'Your password has been changed successfully.<br><br>' .
            'Thank you for using our service.'
        );
        $emailService->send();
    }
    function invoice($orderId){
        $thisUser = session('user');
        $userId = (int) ($thisUser['userId'] ?? 0);
        if ($userId <= 0) {
            return redirect()->to(base_url('login'));
        }

        $orderNumber = trim(urldecode((string) $orderId));
        $order = $this->customerOrdersModel->getCustomerOrderInvoice($orderNumber, $userId);

        if (!$order) {
            return view('frontend/myaccount/invoice', [
                'order'       => null,
                'orderNumber' => $orderNumber,
                'shipping'    => [],
                'customer'    => [],
                'company'     => [],
            ]);
        }

        helper(['moneyformat', 'settings']);

        $decodedShipping = json_decode((string) ($order['shipping_address'] ?? ''), true);
        if (!is_array($decodedShipping)) {
            $decodedShipping = [];
        }

        $shipping = [
            'name'    => $decodedShipping['name']    ?? ($order['sa_full_name'] ?? ($order['customer_name'] ?? 'Customer')),
            'email'   => $decodedShipping['email']   ?? ($order['sa_email'] ?? ($order['customer_email'] ?? '')),
            'phone'   => $decodedShipping['phone']   ?? ($order['sa_phone'] ?? ($order['customer_phone'] ?? '')),
            'address' => trim(($decodedShipping['address'] ?? ($order['sa_address_line1'] ?? '')) . (!empty($order['sa_address_line2']) && empty($decodedShipping['address']) ? ', ' . $order['sa_address_line2'] : '')),
            'city'    => $decodedShipping['city']    ?? ($order['sa_city'] ?? ''),
            'state'   => $decodedShipping['state']   ?? ($order['sa_state'] ?? ''),
            'post'    => $decodedShipping['post']    ?? ($decodedShipping['postal_code'] ?? ($decodedShipping['pincode'] ?? ($order['sa_postal_code'] ?? ''))),
            'country' => $decodedShipping['country'] ?? ($order['sa_country'] ?? ''),
        ];

        $customer = [
            'name'  => $order['customer_name']  ?? ($shipping['name'] ?? 'Customer'),
            'email' => $order['customer_email'] ?? ($shipping['email'] ?? ''),
            'phone' => $order['customer_phone'] ?? ($shipping['phone'] ?? ''),
        ];

        $company = [
            'name'    => getappdata('company_name') ?: 'Neon Stories',
            'logo'    => getappdata('applogo') ?: '',
            'address' => getappdata('address') ?: '',
            'city'    => getappdata('city') ?: '',
            'state'   => getappdata('state') ?: '',
            'zip'     => getappdata('zip_code') ?: '',
            'phone'   => getappdata('phone') ?: '',
            'email'   => getappdata('email') ?: '',
        ];

        return view('frontend/myaccount/invoice', [
            'order'       => $order,
            'orderNumber' => $order['order_number'] ?? $orderNumber,
            'shipping'    => $shipping,
            'customer'    => $customer,
            'company'     => $company,
        ]);
    }

    public function getShippingAddress() {
        $thisUser = session('user');
        $userId = $thisUser['userId'];
        $shippingAddress = $this->shippingAddressModel->where('user_id', $userId)->get()->getRow();
        return $this->response->setJSON([
            'success' => ($shippingAddress) ? true : false,
            'data' => $shippingAddress,
        ]);
    }

}