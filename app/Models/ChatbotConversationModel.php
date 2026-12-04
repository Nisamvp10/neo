<?php
namespace App\Models;

use CodeIgniter\Model;

class ChatbotConversationModel extends Model
{
    protected $table         = 'chatbot_conversations';
    protected $primaryKey    = 'id';
    protected $allowedFields = [
        'session_token',
        'user_id',
        'visitor_ip',
        'page_url',
        'message_count',
        'last_message_at',
        'created_at',
    ];

    public function getOrCreateByToken(string $token, ?int $userId, string $ip, string $pageUrl): array
    {
        $existing = $this->where('session_token', $token)->first();
        if ($existing) {
            if ($userId && empty($existing['user_id'])) {
                $this->update($existing['id'], ['user_id' => $userId]);
                $existing['user_id'] = $userId;
            }
            return $existing;
        }

        $now = date('Y-m-d H:i:s');
        $this->insert([
            'session_token'   => $token,
            'user_id'         => $userId,
            'visitor_ip'      => $ip,
            'page_url'        => substr($pageUrl, 0, 500),
            'message_count'   => 0,
            'last_message_at' => $now,
            'created_at'      => $now,
        ]);

        return $this->find($this->insertID());
    }
}
