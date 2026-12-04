<?php
namespace App\Models;

use CodeIgniter\Model;

class ChatbotDocumentModel extends Model
{
    protected $table         = 'chatbot_documents';
    protected $primaryKey    = 'id';
    protected $allowedFields = [
        'title',
        'file_name',
        'file_path',
        'extracted_text',
        'is_active',
        'created_at',
    ];
}
