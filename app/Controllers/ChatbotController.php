<?php
namespace App\Controllers;

use App\Models\ChatbotModel;
use App\Models\ChatbotConversationModel;
use App\Models\ChatbotMessageModel;
use App\Services\ChatbotAIService;

class ChatbotController extends BaseController
{
    protected ChatbotModel $chatbotModel;
    protected ChatbotConversationModel $convModel;
    protected ChatbotMessageModel $msgModel;
    protected ChatbotAIService $aiService;

    public function __construct()
    {
        $this->chatbotModel = new ChatbotModel();
        $this->convModel    = new ChatbotConversationModel();
        $this->msgModel     = new ChatbotMessageModel();
        $this->aiService    = new ChatbotAIService();
    }

    /**
     * Initialize widget config & restore conversation history if token exists
     */
    public function init()
    {
        try {
            $settings = $this->chatbotModel->getSettings();
            if ((int) ($settings['is_enabled'] ?? 1) !== 1) {
                return $this->response->setJSON([
                    'success' => true,
                    'enabled' => false,
                ]);
            }

            $token   = trim((string) $this->request->getGet('token'));
            $history = [];

            if ($token !== '') {
                $conv = $this->convModel->where('session_token', $token)->first();
                if ($conv) {
                    $rows = $this->msgModel->getHistory((int) $conv['id'], 24);
                    foreach ($rows as $row) {
                        $history[] = [
                            'sender'   => $row['sender'],
                            'message'  => $row['message'],
                            'products' => !empty($row['products_json']) ? (json_decode($row['products_json'], true) ?: []) : [],
                            'time'     => !empty($row['created_at']) ? date('h:i A', strtotime($row['created_at'])) : '',
                        ];
                    }
                }
            }

            return $this->response->setJSON([
                'success'         => true,
                'enabled'         => true,
                'bot_name'        => (string) ($settings['bot_name'] ?: 'Neon AI Assistant'),
                'welcome_message' => (string) ($settings['welcome_message'] ?: "Hey! Welcome to Neon Stories! ✨ Looking for a unique neon sign? I'm your AI assistant. Let me help you find the perfect glow!"),
                'whatsapp_url'    => $this->buildWhatsappUrl($settings),
                'quick_actions'   => [
                    'Explore Products',
                    'Customize My Neon Sign',
                    'Best Sellers',
                    'Track My Order',
                    'Shipping & Delivery',
                    'Talk to Support',
                ],
                'history'         => $history,
            ]);
        } catch (\Throwable $e) {
            log_message('error', 'ChatbotController::init error: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'enabled' => false,
            ]);
        }
    }

    /**
     * Handle customer message and return AI response
     */
    public function message()
    {
        $startTime = microtime(true);

        $settings = $this->chatbotModel->getSettings();
        if ((int) ($settings['is_enabled'] ?? 1) !== 1) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Chat assistant is currently offline.',
            ]);
        }

        $payload = $this->request->getJSON(true);
        if (!is_array($payload)) {
            $payload = $this->request->getPost();
        }

        $userMessage  = trim((string) ($payload['message'] ?? ''));
        $sessionToken = trim((string) ($payload['session_token'] ?? ''));
        $pageUrl      = trim((string) ($payload['page_url'] ?? ''));

        if ($userMessage === '') {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Please enter a message.',
            ]);
        }

        if (mb_strlen($userMessage) > 1000) {
            $userMessage = mb_substr($userMessage, 0, 1000);
        }

        if ($sessionToken === '' || !preg_match('/^[a-zA-Z0-9_-]{8,80}$/', $sessionToken)) {
            $sessionToken = 'neo_' . bin2hex(random_bytes(12));
        }

        $userSession    = session('user');
        $loggedInUserId = !empty($userSession['userId']) ? (int) $userSession['userId'] : null;

        try {
            $conv    = $this->convModel->getOrCreateByToken($sessionToken, $loggedInUserId, $this->request->getIPAddress(), $pageUrl);
            $convId  = (int) $conv['id'];
            $history = $this->msgModel->getHistory($convId, 10);

            $now = date('Y-m-d H:i:s');
            $this->msgModel->insert([
                'conversation_id' => $convId,
                'sender'          => 'user',
                'message'         => $userMessage,
                'intent'          => null,
                'is_unanswered'   => 0,
                'response_ms'     => 0,
                'created_at'      => $now,
            ]);

            $result     = $this->aiService->generateReply($userMessage, $settings, $history, $loggedInUserId);
            $elapsedMs  = (int) round((microtime(true) - $startTime) * 1000);
            $products   = $result['products'] ?? [];

            $this->msgModel->insert([
                'conversation_id' => $convId,
                'sender'          => 'bot',
                'message'         => (string) ($result['reply'] ?? ''),
                'products_json'   => !empty($products) ? json_encode($products) : null,
                'intent'          => (string) ($result['intent'] ?? 'general'),
                'is_unanswered'   => (int) ($result['is_unanswered'] ?? 0),
                'response_ms'     => $elapsedMs,
                'created_at'      => date('Y-m-d H:i:s'),
            ]);

            $this->convModel->update($convId, [
                'message_count'   => (int) ($conv['message_count'] ?? 0) + 2,
                'last_message_at' => date('Y-m-d H:i:s'),
                'page_url'        => substr($pageUrl, 0, 500),
            ]);

            return $this->response->setJSON([
                'success'       => true,
                'session_token' => $sessionToken,
                'reply'         => (string) ($result['reply'] ?? ''),
                'products'      => $products,
                'quick_replies' => $result['quick_replies'] ?? [],
                'action_link'   => $result['action_link'] ?? null,
                'redirect_url'  => $result['redirect_url'] ?? null,
                'show_whatsapp' => !empty($result['show_whatsapp']),
                'whatsapp_url'  => $this->buildWhatsappUrl($settings),
                'intent'        => (string) ($result['intent'] ?? 'general'),
            ]);
        } catch (\Throwable $e) {
            log_message('error', 'ChatbotController::message error: ' . $e->getMessage());
            return $this->response->setJSON([
                'success'       => true,
                'session_token' => $sessionToken,
                'reply'         => "I'm having a quick connection hiccup, but our team is right here to help! You can browse our collection or message us directly on WhatsApp.",
                'products'      => [],
                'quick_replies' => ['Explore Products', 'Customize My Neon Sign', 'Talk to Support'],
                'show_whatsapp' => true,
                'whatsapp_url'  => $this->buildWhatsappUrl($settings),
                'intent'        => 'error_fallback',
            ]);
        }
    }

    private function buildWhatsappUrl(array $settings): string
    {
        $number = preg_replace('/[^0-9]/', '', (string) ($settings['whatsapp_number'] ?? ''));
        if ($number === '') {
            $number = preg_replace('/[^0-9]/', '', (string) (getappdata('phone') ?: '912659302003'));
        }
        $msg = trim((string) ($settings['whatsapp_message'] ?: 'Hi Neon Stories team! I would like help with a neon sign.'));
        return 'https://wa.me/' . $number . '?text=' . rawurlencode($msg);
    }
}
