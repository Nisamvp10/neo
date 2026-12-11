<?php

namespace App\Controllers\admin;

use App\Controllers\BaseController;
use App\Models\WebsiteFaqModel;

class WebsiteFaqController extends BaseController
{
    protected WebsiteFaqModel $faqModel;

    public function __construct()
    {
        $this->faqModel = new WebsiteFaqModel();
    }

    private function ensureAuthenticatedAdmin()
    {
        $userData = session('user_data');
        if (!$userData || empty($userData['isLoggedIn'])) {
            return false;
        }
        return $userData;
    }

    public function index()
    {
        if (!$this->ensureAuthenticatedAdmin()) {
            return redirect()->to('admin/login');
        }

        return view('admin/website_faqs/index', [
            'page' => 'Website FAQ Management',
        ]);
    }

    public function list()
    {
        if (!$this->ensureAuthenticatedAdmin()) {
            return $this->response->setStatusCode(401)->setJSON(['success' => false, 'message' => 'Unauthorized']);
        }

        $search = trim((string) ($this->request->getPost('search') ?? $this->request->getGet('search') ?? ''));
        $status = trim((string) ($this->request->getPost('status') ?? $this->request->getGet('status') ?? 'all'));

        $faqs        = $this->faqModel->getAllFaqs($search, $status);
        $allForStats = $this->faqModel->findAll();
        $totalCount  = count($allForStats);
        $activeCount = 0;

        foreach ($allForStats as $row) {
            if ((int) ($row['status'] ?? 0) === 1) {
                $activeCount++;
            }
        }

        foreach ($faqs as &$faq) {
            $faq['encrypted_id'] = encryptor($faq['id']);
        }
        unset($faq);

        return $this->response->setJSON([
            'success' => true,
            'data'    => $faqs,
            'stats'   => [
                'total'    => $totalCount,
                'active'   => $activeCount,
                'inactive' => max(0, $totalCount - $activeCount),
            ],
            'csrf'    => ['token' => csrf_token(), 'hash' => csrf_hash()],
        ]);
    }

    public function getInfo($id)
    {
        if (!$this->ensureAuthenticatedAdmin()) {
            return $this->response->setStatusCode(401)->setJSON(['success' => false, 'message' => 'Unauthorized']);
        }

        $faqId = (int) decryptor($id);
        $faq   = $faqId > 0 ? $this->faqModel->find($faqId) : null;
        if (!$faq) {
            return $this->response->setJSON(['success' => false, 'message' => 'FAQ item not found.']);
        }

        return $this->response->setJSON([
            'success' => true,
            'data'    => $faq,
        ]);
    }

    public function save()
    {
        $userData = $this->ensureAuthenticatedAdmin();
        if (!$userData) {
            return $this->response->setStatusCode(401)->setJSON(['success' => false, 'message' => 'Unauthorized']);
        }

        if (!$this->request->isAJAX()) {
            return $this->response->setJSON(['success' => false, 'message' => 'Invalid request method.']);
        }

        $encryptedId = trim((string) $this->request->getPost('itmId'));
        $id          = $encryptedId !== '' ? (int) decryptor($encryptedId) : 0;
        $existing    = $id > 0 ? $this->faqModel->find($id) : null;

        if ($id > 0 && !$existing) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'FAQ item not found.',
                'csrf'    => ['token' => csrf_token(), 'hash' => csrf_hash()],
            ]);
        }

        $rules = [
            'question'   => 'required|min_length[4]|max_length[350]',
            'answer'     => 'required|min_length[4]|max_length[5000]',
            'sort_order' => 'permit_empty|integer|greater_than_equal_to[0]',
        ];

        $messages = [
            'question' => [
                'required'   => 'FAQ Question is required.',
                'min_length' => 'Question must be at least 4 characters.',
                'max_length' => 'Question cannot exceed 350 characters.',
            ],
            'answer' => [
                'required'   => 'FAQ Answer is required.',
                'min_length' => 'Answer must be at least 4 characters.',
                'max_length' => 'Answer cannot exceed 5000 characters.',
            ],
            'sort_order' => [
                'integer'               => 'Sort Order must be a whole number.',
                'greater_than_equal_to' => 'Sort Order cannot be negative.',
            ],
        ];

        if (!$this->validate($rules, $messages)) {
            return $this->response->setJSON([
                'success' => false,
                'errors'  => $this->validator->getErrors(),
                'csrf'    => ['token' => csrf_token(), 'hash' => csrf_hash()],
            ]);
        }

        $sortOrderRaw = $this->request->getPost('sort_order');
        $sortOrder    = ($sortOrderRaw !== null && $sortOrderRaw !== '')
            ? max(0, (int) $sortOrderRaw)
            : ($id > 0 ? (int) ($existing['sort_order'] ?? 0) : $this->getNextSortOrder());

        $now    = date('Y-m-d H:i:s');
        $userId = $userData['id'] ?? null;

        $data = [
            'question'   => trim((string) $this->request->getPost('question')),
            'answer'     => trim((string) $this->request->getPost('answer')),
            'sort_order' => $sortOrder,
            'status'     => $this->request->getPost('status') ? 1 : 0,
        ];

        if ($id > 0) {
            $data['updated_by'] = $userId;
            $data['updated_at'] = $now;
            if ($this->faqModel->update($id, $data)) {
                return $this->response->setJSON([
                    'success' => true,
                    'message' => 'FAQ updated successfully!',
                    'csrf'    => ['token' => csrf_token(), 'hash' => csrf_hash()],
                ]);
            }
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Unable to update FAQ.',
                'csrf'    => ['token' => csrf_token(), 'hash' => csrf_hash()],
            ]);
        }

        $data['created_by'] = $userId;
        $data['created_at'] = $now;
        $data['updated_at'] = $now;
        if ($this->faqModel->insert($data)) {
            return $this->response->setJSON([
                'success' => true,
                'message' => 'FAQ created successfully!',
                'csrf'    => ['token' => csrf_token(), 'hash' => csrf_hash()],
            ]);
        }

        return $this->response->setJSON([
            'success' => false,
            'message' => 'Unable to save FAQ.',
            'csrf'    => ['token' => csrf_token(), 'hash' => csrf_hash()],
        ]);
    }

    public function toggleStatus($id)
    {
        $userData = $this->ensureAuthenticatedAdmin();
        if (!$userData) {
            return $this->response->setStatusCode(401)->setJSON(['success' => false, 'message' => 'Unauthorized']);
        }

        if (!$this->request->isAJAX()) {
            return $this->response->setJSON(['success' => false, 'message' => 'Invalid request.']);
        }

        $faqId = (int) decryptor($id);
        $faq   = $faqId > 0 ? $this->faqModel->find($faqId) : null;
        if (!$faq) {
            return $this->response->setJSON(['success' => false, 'message' => 'FAQ not found.']);
        }

        $newStatus = ((int) ($faq['status'] ?? 0) === 1) ? 0 : 1;
        $this->faqModel->update($faqId, [
            'status'     => $newStatus,
            'updated_by' => $userData['id'] ?? null,
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        return $this->response->setJSON([
            'success' => true,
            'status'  => $newStatus,
            'message' => $newStatus === 1 ? 'FAQ enabled on frontend.' : 'FAQ hidden from frontend.',
            'csrf'    => ['token' => csrf_token(), 'hash' => csrf_hash()],
        ]);
    }

    public function updateOrder()
    {
        $userData = $this->ensureAuthenticatedAdmin();
        if (!$userData) {
            return $this->response->setStatusCode(401)->setJSON(['success' => false, 'message' => 'Unauthorized']);
        }

        if (!$this->request->isAJAX()) {
            return $this->response->setJSON(['success' => false, 'message' => 'Invalid request.']);
        }

        $faqId     = (int) decryptor((string) $this->request->getPost('id'));
        $sortOrder = max(0, (int) $this->request->getPost('sort_order'));
        $faq       = $faqId > 0 ? $this->faqModel->find($faqId) : null;

        if (!$faq) {
            return $this->response->setJSON(['success' => false, 'message' => 'FAQ not found.']);
        }

        $this->faqModel->update($faqId, [
            'sort_order' => $sortOrder,
            'updated_by' => $userData['id'] ?? null,
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        return $this->response->setJSON([
            'success' => true,
            'message' => 'FAQ sort order updated.',
            'csrf'    => ['token' => csrf_token(), 'hash' => csrf_hash()],
        ]);
    }

    public function delete($id)
    {
        if (!$this->ensureAuthenticatedAdmin()) {
            return $this->response->setStatusCode(401)->setJSON(['success' => false, 'message' => 'Unauthorized']);
        }

        if (!$this->request->isAJAX()) {
            return $this->response->setJSON(['success' => false, 'message' => 'Invalid request.']);
        }

        $faqId = (int) decryptor($id);
        $faq   = $faqId > 0 ? $this->faqModel->find($faqId) : null;
        if (!$faq) {
            return $this->response->setJSON(['success' => false, 'message' => 'FAQ not found.']);
        }

        if ($this->faqModel->delete($faqId)) {
            return $this->response->setJSON([
                'success' => true,
                'message' => 'FAQ deleted successfully.',
                'csrf'    => ['token' => csrf_token(), 'hash' => csrf_hash()],
            ]);
        }

        return $this->response->setJSON([
            'success' => false,
            'message' => 'Unable to delete FAQ.',
            'csrf'    => ['token' => csrf_token(), 'hash' => csrf_hash()],
        ]);
    }

    private function getNextSortOrder(): int
    {
        $row = $this->faqModel->selectMax('sort_order')->first();
        return ((int) ($row['sort_order'] ?? 0)) + 1;
    }
}
