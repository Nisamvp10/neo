<?php
namespace App\Models;

use CodeIgniter\Model;

class ChatbotMessageModel extends Model
{
    protected $table         = 'chatbot_messages';
    protected $primaryKey    = 'id';
    protected $allowedFields = [
        'conversation_id',
        'sender',
        'message',
        'products_json',
        'intent',
        'is_unanswered',
        'response_ms',
        'created_at',
    ];

    public function getHistory(int $conversationId, int $limit = 10): array
    {
        $rows = $this->where('conversation_id', $conversationId)
            ->orderBy('id', 'DESC')
            ->limit($limit)
            ->get()
            ->getResultArray();

        return array_reverse($rows);
    }
}
