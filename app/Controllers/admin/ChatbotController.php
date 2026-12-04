<?php
namespace App\Controllers\admin;

use CodeIgniter\Controller;
use App\Models\ChatbotModel;
use App\Models\ChatbotFaqModel;
use App\Models\ChatbotDocumentModel;
use App\Models\ChatbotConversationModel;
use App\Models\ChatbotMessageModel;

class ChatbotController extends Controller
{
    protected ChatbotModel $chatbotModel;
    protected ChatbotFaqModel $faqModel;
    protected ChatbotDocumentModel $docModel;
    protected ChatbotConversationModel $convModel;
    protected ChatbotMessageModel $msgModel;

    public function __construct()
    {
        $this->chatbotModel = new ChatbotModel();
        $this->faqModel     = new ChatbotFaqModel();
        $this->docModel     = new ChatbotDocumentModel();
        $this->convModel    = new ChatbotConversationModel();
        $this->msgModel     = new ChatbotMessageModel();
    }

    public function index()
    {
        $page = 'AI Sales Chatbot';
        return view('admin/chatbot/index', compact('page'));
    }

    public function stats()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setJSON(['success' => false, 'message' => 'Invalid Request']);
        }

        $db       = \Config\Database::connect();
        $settings = $this->chatbotModel->getSettings();

        $totalConvs      = $this->convModel->countAllResults();
        $totalMessages   = $this->msgModel->where('sender', 'user')->countAllResults();
        $unansweredCount = $this->msgModel->where('is_unanswered', 1)->countAllResults();
        $activeFaqs      = $this->faqModel->where('is_active', 1)->countAllResults();
        $activeDocs      = $this->docModel->where('is_active', 1)->countAllResults();

        $avgRow = $db->table('chatbot_messages')
            ->selectAvg('response_ms', 'avg_ms')
            ->where('sender', 'bot')
            ->where('response_ms >', 0)
            ->get()
            ->getRowArray();

        $topQuestions = $db->table('chatbot_messages')
            ->select('message, COUNT(*) as ask_count, MAX(created_at) as last_asked')
            ->where('sender', 'user')
            ->groupBy('message')
            ->orderBy('ask_count', 'DESC')
            ->limit(8)
            ->get()
            ->getResultArray();

        $intentBreakdown = $db->table('chatbot_messages')
            ->select('intent, COUNT(*) as total')
            ->where('sender', 'bot')
            ->where('intent IS NOT NULL')
            ->groupBy('intent')
            ->orderBy('total', 'DESC')
            ->limit(6)
            ->get()
            ->getResultArray();

        return $this->response->setJSON([
            'success' => true,
            'stats'   => [
                'is_enabled'         => (int) ($settings['is_enabled'] ?? 1) === 1,
                'ai_provider'        => $settings['ai_provider'] ?? 'gemini',
                'ai_model'           => $settings['ai_model'] ?? 'gemini-2.5-flash',
                'total_convs'        => $totalConvs,
                'total_questions'    => $totalMessages,
                'unanswered_count'   => $unansweredCount,
                'active_faqs'        => $activeFaqs,
                'active_docs'        => $activeDocs,
                'avg_response_ms'    => (int) round((float) ($avgRow['avg_ms'] ?? 0)),
                'top_questions'      => $topQuestions,
                'intent_breakdown'   => $intentBreakdown,
            ],
        ]);
    }

    public function conversations()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setJSON(['success' => false, 'message' => 'Invalid Request']);
        }

        $search = trim((string) $this->request->getPost('search'));
        $db     = \Config\Database::connect();

        $builder = $db->table('chatbot_conversations as c')
            ->select('c.*, u.name as customer_name, u.email as customer_email, (SELECT message FROM chatbot_messages m WHERE m.conversation_id = c.id AND m.sender = "user" ORDER BY m.id DESC LIMIT 1) as last_question')
            ->join('usersregistrations as u', 'u.id = c.user_id', 'left');

        if ($search !== '') {
            $builder->groupStart()
                ->like('c.session_token', $search)
                ->orLike('u.name', $search)
                ->orLike('u.email', $search)
                ->orLike('c.visitor_ip', $search)
                ->groupEnd();
        }

        $rows = $builder->orderBy('c.last_message_at', 'DESC')->limit(100)->get()->getResultArray();

        foreach ($rows as &$r) {
            $r['encrypted_id']    = encryptor($r['id']);
            $r['last_message_fmt'] = !empty($r['last_message_at']) ? date('d M Y, h:i A', strtotime($r['last_message_at'])) : '-';
        }

        return $this->response->setJSON(['success' => true, 'data' => $rows]);
    }

    public function conversationDetail($id)
    {
        $convId = (int) decryptor($id);
        $conv   = $this->convModel->find($convId);

        if (!$conv) {
            return $this->response->setJSON(['success' => false, 'message' => 'Conversation not found']);
        }

        $messages = $this->msgModel->where('conversation_id', $convId)
            ->orderBy('id', 'ASC')
            ->findAll();

        foreach ($messages as &$m) {
            $m['time_fmt'] = !empty($m['created_at']) ? date('d M, h:i A', strtotime($m['created_at'])) : '';
        }

        return $this->response->setJSON([
            'success'      => true,
            'conversation' => $conv,
            'messages'     => $messages,
        ]);
    }

    public function deleteConversation($id)
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setJSON(['success' => false, 'message' => 'Invalid Request']);
        }

        $convId = (int) decryptor($id);
        if ($convId) {
            $this->msgModel->where('conversation_id', $convId)->delete();
            $this->convModel->delete($convId);
            return $this->response->setJSON(['success' => true, 'message' => 'Conversation deleted']);
        }

        return $this->response->setJSON(['success' => false, 'message' => 'Conversation not found']);
    }

    public function unanswered()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setJSON(['success' => false, 'message' => 'Invalid Request']);
        }

        $db   = \Config\Database::connect();
        $rows = $db->table('chatbot_messages as bot_msg')
            ->select('bot_msg.id, bot_msg.conversation_id, bot_msg.created_at, (SELECT u.message FROM chatbot_messages u WHERE u.conversation_id = bot_msg.conversation_id AND u.sender = "user" AND u.id < bot_msg.id ORDER BY u.id DESC LIMIT 1) as question')
            ->where('bot_msg.is_unanswered', 1)
            ->orderBy('bot_msg.id', 'DESC')
            ->limit(100)
            ->get()
            ->getResultArray();

        foreach ($rows as &$r) {
            $r['encrypted_id'] = encryptor($r['id']);
            $r['date_fmt']     = !empty($r['created_at']) ? date('d M Y, h:i A', strtotime($r['created_at'])) : '-';
        }

        return $this->response->setJSON(['success' => true, 'data' => $rows]);
    }

    public function resolveUnanswered($id)
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setJSON(['success' => false, 'message' => 'Invalid Request']);
        }

        $msgId = (int) decryptor($id);
        if ($msgId) {
            $this->msgModel->update($msgId, ['is_unanswered' => 0]);
            return $this->response->setJSON(['success' => true, 'message' => 'Marked as resolved']);
        }
        return $this->response->setJSON(['success' => false, 'message' => 'Item not found']);
    }

    public function faqs()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setJSON(['success' => false, 'message' => 'Invalid Request']);
        }

        $search = trim((string) $this->request->getPost('search'));
        $faqs   = $this->faqModel->getAll($search);

        foreach ($faqs as &$f) {
            $f['encrypted_id'] = encryptor($f['id']);
        }

        return $this->response->setJSON(['success' => true, 'data' => $faqs]);
    }

    public function saveFaq()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setJSON(['success' => false, 'message' => 'Invalid Request']);
        }

        $rules = [
            'question' => 'required|min_length[3]|max_length[500]',
            'answer'   => 'required|min_length[3]',
        ];
        if (!$this->validate($rules)) {
            return $this->response->setJSON(['success' => false, 'errors' => $this->validator->getErrors()]);
        }

        $id   = (int) decryptor($this->request->getPost('itmId'));
        $data = [
            'question'   => trim((string) $this->request->getPost('question')),
            'answer'     => trim((string) $this->request->getPost('answer')),
            'category'   => trim((string) $this->request->getPost('category')) ?: 'General',
            'keywords'   => trim((string) $this->request->getPost('keywords')),
            'sort_order' => (int) $this->request->getPost('sort_order'),
            'is_active'  => $this->request->getPost('is_active') ? 1 : 0,
            'updated_at' => date('Y-m-d H:i:s'),
        ];

        if ($id) {
            $this->faqModel->update($id, $data);
            return $this->response->setJSON(['success' => true, 'message' => 'FAQ updated successfully!']);
        }

        $data['created_at'] = date('Y-m-d H:i:s');
        $this->faqModel->insert($data);

        // If created from an unanswered message, mark it resolved
        $fromUnanswered = (int) decryptor($this->request->getPost('unanswered_id'));
        if ($fromUnanswered) {
            $this->msgModel->update($fromUnanswered, ['is_unanswered' => 0]);
        }

        return $this->response->setJSON(['success' => true, 'message' => 'FAQ added successfully!']);
    }

    public function toggleFaq($id)
    {
        $faqId = (int) decryptor($id);
        $faq   = $this->faqModel->find($faqId);
        if (!$faq) {
            return $this->response->setJSON(['success' => false, 'message' => 'FAQ not found']);
        }
        $next = ((int) $faq['is_active'] === 1) ? 0 : 1;
        $this->faqModel->update($faqId, ['is_active' => $next, 'updated_at' => date('Y-m-d H:i:s')]);
        return $this->response->setJSON(['success' => true, 'message' => $next ? 'FAQ activated' : 'FAQ disabled']);
    }

    public function deleteFaq($id)
    {
        $faqId = (int) decryptor($id);
        if ($faqId && $this->faqModel->delete($faqId)) {
            return $this->response->setJSON(['success' => true, 'message' => 'FAQ deleted']);
        }
        return $this->response->setJSON(['success' => false, 'message' => 'Failed to delete FAQ']);
    }

    public function documents()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setJSON(['success' => false, 'message' => 'Invalid Request']);
        }

        $docs = $this->docModel->orderBy('id', 'DESC')->findAll();
        foreach ($docs as &$d) {
            $d['encrypted_id'] = encryptor($d['id']);
            $d['preview']      = mb_substr((string) ($d['extracted_text'] ?? ''), 0, 140);
            $d['date_fmt']     = !empty($d['created_at']) ? date('d M Y', strtotime($d['created_at'])) : '-';
            unset($d['extracted_text']);
        }

        return $this->response->setJSON(['success' => true, 'data' => $docs]);
    }

    public function uploadDocument()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setJSON(['success' => false, 'message' => 'Invalid Request']);
        }

        $title      = trim((string) $this->request->getPost('title'));
        $manualText = trim((string) $this->request->getPost('manual_text'));
        $file       = $this->request->getFile('kb_file');

        if ($title === '') {
            return $this->response->setJSON(['success' => false, 'message' => 'Document title is required.']);
        }

        $allowedExt    = ['txt', 'md', 'csv', 'json', 'html', 'htm', 'pdf'];
        $fileName      = 'manual-entry.txt';
        $relativePath  = '';
        $extractedText = $manualText;

        if ($file && $file->isValid() && !$file->hasMoved()) {
            $ext = strtolower((string) $file->getClientExtension());
            if (!in_array($ext, $allowedExt, true)) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Unsupported file type. Allowed: txt, md, csv, json, html, pdf.',
                ]);
            }

            $uploadDir = FCPATH . 'uploads/chatbot_kb';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0775, true);
            }

            $fileName     = $file->getClientName();
            $newName      = $file->getRandomName();
            $file->move($uploadDir, $newName);
            $relativePath = 'uploads/chatbot_kb/' . $newName;
            $fullPath     = $uploadDir . DIRECTORY_SEPARATOR . $newName;

            if ($extractedText === '') {
                $extractedText = $this->extractTextFromFile($fullPath, $ext);
            }
        } elseif ($extractedText === '') {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Please upload a knowledge base file or paste content text.',
            ]);
        }

        $this->docModel->insert([
            'title'          => $title,
            'file_name'      => $fileName,
            'file_path'      => $relativePath,
            'extracted_text' => mb_substr($extractedText, 0, 50000),
            'is_active'      => 1,
            'created_at'     => date('Y-m-d H:i:s'),
        ]);

        return $this->response->setJSON(['success' => true, 'message' => 'Knowledge base document added!']);
    }

    public function toggleDocument($id)
    {
        $docId = (int) decryptor($id);
        $doc   = $this->docModel->find($docId);
        if (!$doc) {
            return $this->response->setJSON(['success' => false, 'message' => 'Document not found']);
        }
        $next = ((int) $doc['is_active'] === 1) ? 0 : 1;
        $this->docModel->update($docId, ['is_active' => $next]);
        return $this->response->setJSON(['success' => true, 'message' => $next ? 'Document enabled' : 'Document disabled']);
    }

    public function deleteDocument($id)
    {
        $docId = (int) decryptor($id);
        $doc   = $this->docModel->find($docId);
        if ($doc) {
            if (!empty($doc['file_path'])) {
                $full = FCPATH . ltrim($doc['file_path'], '/');
                if (is_file($full)) {
                    @unlink($full);
                }
            }
            $this->docModel->delete($docId);
            return $this->response->setJSON(['success' => true, 'message' => 'Document deleted']);
        }
        return $this->response->setJSON(['success' => false, 'message' => 'Document not found']);
    }

    public function getSettings()
    {
        $s   = $this->chatbotModel->getSettings();
        $key = (string) ($s['api_key'] ?: env('chatbot.apiKey', ''));
        $s['has_api_key']    = $key !== '';
        $s['api_key_masked'] = $key !== '' ? (substr($key, 0, 4) . '••••••••' . substr($key, -4)) : '';
        unset($s['api_key']);

        return $this->response->setJSON(['success' => true, 'data' => $s]);
    }

    public function saveSettings()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setJSON(['success' => false, 'message' => 'Invalid Request']);
        }

        $current = $this->chatbotModel->getSettings();

        $data = [
            'is_enabled'          => $this->request->getPost('is_enabled') ? 1 : 0,
            'bot_name'            => trim((string) $this->request->getPost('bot_name')) ?: 'Neon AI Assistant',
            'welcome_message'     => trim((string) $this->request->getPost('welcome_message')),
            'system_instructions' => trim((string) $this->request->getPost('system_instructions')),
            'ai_provider'         => trim((string) $this->request->getPost('ai_provider')) ?: 'gemini',
            'ai_model'            => trim((string) $this->request->getPost('ai_model')) ?: 'gemini-2.5-flash',
            'whatsapp_number'     => preg_replace('/[^0-9]/', '', (string) $this->request->getPost('whatsapp_number')),
            'whatsapp_message'    => trim((string) $this->request->getPost('whatsapp_message')),
            'temperature'         => max(0.0, min(1.0, (float) $this->request->getPost('temperature'))),
            'updated_at'          => date('Y-m-d H:i:s'),
        ];

        $newApiKey   = trim((string) $this->request->getPost('api_key'));
        $clearApiKey = (int) $this->request->getPost('clear_api_key');

        if ($clearApiKey === 1) {
            $data['api_key'] = '';
        } elseif ($newApiKey !== '') {
            $data['api_key'] = $newApiKey;
        }

        if (!empty($current['id'])) {
            $this->chatbotModel->update($current['id'], $data);
        } else {
            $this->chatbotModel->insert($data);
        }

        return $this->response->setJSON(['success' => true, 'message' => 'Chatbot settings updated!']);
    }

    private function extractTextFromFile(string $fullPath, string $ext): string
    {
        $raw = @file_get_contents($fullPath);
        if ($raw === false) {
            return '';
        }

        if (in_array($ext, ['html', 'htm'], true)) {
            $raw = strip_tags($raw);
        } elseif ($ext === 'pdf') {
            // Basic readable ASCII text extraction for text-based PDFs
            if (preg_match_all('/\(([^\)]{2,200})\)/', $raw, $m)) {
                $raw = implode(' ', $m[1]);
            } else {
                $raw = preg_replace('/[^\x20-\x7E\r\n]/', ' ', $raw);
            }
        }

        $clean = preg_replace('/\s+/', ' ', trim($raw));
        return mb_convert_encoding((string) $clean, 'UTF-8', 'UTF-8');
    }
}
