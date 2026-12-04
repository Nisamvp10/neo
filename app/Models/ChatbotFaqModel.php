<?php
namespace App\Models;

use CodeIgniter\Model;

class ChatbotFaqModel extends Model
{
    protected $table         = 'chatbot_faqs';
    protected $primaryKey    = 'id';
    protected $allowedFields = [
        'question',
        'answer',
        'category',
        'keywords',
        'sort_order',
        'is_active',
        'created_at',
        'updated_at',
    ];

    public function getAll(string $search = ''): array
    {
        $builder = $this->db->table($this->table);
        if ($search !== '') {
            $builder->groupStart()
                ->like('question', $search)
                ->orLike('answer', $search)
                ->orLike('category', $search)
                ->orLike('keywords', $search)
                ->groupEnd();
        }
        return $builder->orderBy('sort_order', 'ASC')->orderBy('id', 'DESC')->get()->getResultArray();
    }
}
