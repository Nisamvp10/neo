<?php
namespace App\Models;
use CodeIgniter\Model;

class CustomerOrderItemsModel extends Model
{
    protected $table = 'customer_orders_items';
    protected $primaryKey = 'id';
    protected $allowedFields = ['customer_order_id','product_id','variant_id','variant_name','regular_price','offer_price','discount_percentage','installation_charge','qty','price','subtotal','created_at'];
}
