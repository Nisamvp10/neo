<?php
namespace App\Services;

class ChatbotOrderService
{
    protected $db;

    public function __construct()
    {
        $this->db = \Config\Database::connect();
        helper(['moneyformat_helper']);
    }

    /**
     * Securely look up an order.
     * Never exposes another customer's order: requires either a matching logged-in session user_id
     * OR matching customer email/phone against the order's user or shipping address.
     */
    public function lookupOrder(string $orderNumber, string $verification = '', ?int $loggedInUserId = null): array
    {
        $orderNumber = strtoupper(trim($orderNumber));
        if ($orderNumber === '') {
            return [
                'found'   => false,
                'status'  => 'missing_order_number',
                'message' => 'Please share your Order Number (for example, `ORD-20260403-000012`) along with the email or phone number used at checkout so I can securely check your order.',
            ];
        }

        try {
            $order = $this->db->table('customer_orders as co')
                ->select('co.*, ur.email as user_email, ur.phone as user_phone, sa.phone as ship_phone')
                ->join('usersregistrations as ur', 'ur.id = co.user_id', 'left')
                ->join('shipping_addresses as sa', 'sa.id = co.address_id', 'left')
                ->where('UPPER(co.order_number)', $orderNumber)
                ->get()
                ->getRowArray();

            if (!$order) {
                return [
                    'found'   => false,
                    'status'  => 'not_found',
                    'message' => "I couldn't find an order with number **{$orderNumber}**. Please double-check your order number or try the [Order Tracking page](" . base_url('product-tracking') . ").",
                ];
            }

            // Authorization check
            $authorized = false;

            if ($loggedInUserId && (int) ($order['user_id'] ?? 0) === $loggedInUserId) {
                $authorized = true;
            }

            if (!$authorized && $verification !== '') {
                $verClean = strtolower(trim($verification));
                $verDigits = preg_replace('/\D+/', '', $verification);
                $userEmail = strtolower(trim((string) ($order['user_email'] ?? '')));
                $userDigits = preg_replace('/\D+/', '', (string) ($order['user_phone'] ?? ''));
                $shipDigits = preg_replace('/\D+/', '', (string) ($order['ship_phone'] ?? ''));

                if ($userEmail !== '' && $verClean === $userEmail) {
                    $authorized = true;
                } elseif (strlen($verDigits) >= 8) {
                    $last8 = substr($verDigits, -8);
                    if (($userDigits !== '' && substr($userDigits, -8) === $last8) ||
                        ($shipDigits !== '' && substr($shipDigits, -8) === $last8)) {
                        $authorized = true;
                    }
                }
            }

            if (!$authorized) {
                return [
                    'found'   => true,
                    'status'  => 'verification_required',
                    'message' => "For your privacy, please reply with the **email address** or **phone number** linked to order **{$orderNumber}** so I can verify and show your status.",
                ];
            }

            $items = $this->db->table('customer_orders_items as coi')
                ->select('coi.qty, coi.price, pm.product_title')
                ->join('product_management as pm', 'pm.id = coi.product_id', 'left')
                ->where('coi.customer_order_id', $order['id'])
                ->get()
                ->getResultArray();

            $itemList = [];
            foreach ($items as $it) {
                $itemList[] = ($it['product_title'] ?: 'Custom Neon Sign') . ' × ' . ($it['qty'] ?: 1);
            }

            $statusLabel  = ucfirst((string) ($order['status'] ?: 'Pending'));
            $paymentLabel = ucfirst((string) ($order['payment_status'] ?: 'Pending'));
            $total        = money_format_custom($order['total_amount'] ?? 0);
            $orderDate    = !empty($order['created_at']) ? date('d M Y', strtotime($order['created_at'])) : '';

            $msg = "Here are the verified details for order **{$order['order_number']}**:\n"
                 . "• **Order Status:** {$statusLabel}\n"
                 . "• **Payment Status:** {$paymentLabel}\n"
                 . "• **Total Amount:** {$total}\n"
                 . ($orderDate ? "• **Ordered On:** {$orderDate}\n" : '')
                 . (!empty($itemList) ? "• **Items:** " . implode(', ', $itemList) . "\n" : '');

            if (!empty($order['shipping_order_id'])) {
                $msg .= "• **Tracking ID / AWB:** `{$order['shipping_order_id']}`\n";
            }

            $msg .= "\nYou can also view full live shipment updates on our Track Order page.";

            return [
                'found'   => true,
                'status'  => 'verified',
                'message' => $msg,
                'order'   => [
                    'order_number'   => $order['order_number'],
                    'status'         => $statusLabel,
                    'payment_status' => $paymentLabel,
                    'total'          => $total,
                    'tracking_id'    => $order['shipping_order_id'] ?? '',
                ],
            ];
        } catch (\Throwable $e) {
            log_message('error', 'ChatbotOrderService error: ' . $e->getMessage());
            return [
                'found'   => false,
                'status'  => 'error',
                'message' => 'I could not retrieve order details right now. Please try the Track Order page or reach our support team on WhatsApp.',
            ];
        }
    }
}
