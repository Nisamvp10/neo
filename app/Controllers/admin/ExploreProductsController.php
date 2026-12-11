<?php

namespace App\Controllers\admin;

use App\Controllers\BaseController;
use App\Controllers\UploadImages;
use App\Models\CategoryModel;
use App\Models\ExploreProductModel;
use App\Models\ProductManageModel;

class ExploreProductsController extends BaseController
{
    protected ExploreProductModel $exploreModel;
    protected UploadImages $imgUploader;

    public function __construct()
    {
        $this->exploreModel = new ExploreProductModel();
        $this->imgUploader  = new UploadImages();
    }

    /**
     * Guard against unauthenticated access in case controller methods are called directly.
     */
    private function ensureAuthenticatedAdmin()
    {
        $userData = session('user_data');
        if (!$userData || empty($userData['isLoggedIn'])) {
            return false;
        }
        return $userData;
    }

    /**
     * Render Explore Products Management page.
     */
    public function index()
    {
        if (!$this->ensureAuthenticatedAdmin()) {
            return redirect()->to('admin/login');
        }

        $categoryModel = new CategoryModel();
        $productModel  = new ProductManageModel();

        $categories = $categoryModel
            ->select('id, category, slug')
            ->where('is_active', 1)
            ->orderBy('category', 'ASC')
            ->findAll();

        $products = $productModel
            ->select('id, product_title, slug')
            ->where('product_status', 1)
            ->orderBy('product_title', 'ASC')
            ->findAll();

        return view('admin/explore_products/index', [
            'page'       => 'Explore Products Management',
            'categories' => $categories,
            'products'   => $products,
        ]);
    }

    /**
     * Return JSON list of explore product cards with summary stats.
     */
    public function list()
    {
        if (!$this->ensureAuthenticatedAdmin()) {
            return $this->response->setStatusCode(401)->setJSON([
                'success' => false,
                'message' => 'Unauthorized',
            ]);
        }

        $search = trim((string) ($this->request->getPost('search') ?? $this->request->getGet('search') ?? ''));
        $status = trim((string) ($this->request->getPost('status') ?? $this->request->getGet('status') ?? 'all'));

        $cards = $this->exploreModel->getAllCards($search, $status);

        $allForStats = $this->exploreModel->findAll();
        $totalCount  = count($allForStats);
        $activeCount = 0;
        foreach ($allForStats as $row) {
            if ((int) ($row['is_active'] ?? 0) === 1) {
                $activeCount++;
            }
        }

        foreach ($cards as &$card) {
            $card['encrypted_id'] = encryptor($card['id']);
            $card['image_url']    = !empty($card['image']) ? validImg($card['image']) : base_url('uploads/default.png');
        }
        unset($card);

        return $this->response->setJSON([
            'success' => true,
            'data'    => $cards,
            'stats'   => [
                'total'    => $totalCount,
                'active'   => $activeCount,
                'inactive' => max(0, $totalCount - $activeCount),
            ],
            'csrf' => [
                'token' => csrf_token(),
                'hash'  => csrf_hash(),
            ],
        ]);
    }

    /**
     * Fetch single card details for editing.
     */
    public function getInfo($id)
    {
        if (!$this->ensureAuthenticatedAdmin()) {
            return $this->response->setStatusCode(401)->setJSON(['success' => false, 'message' => 'Unauthorized']);
        }

        $cardId = (int) decryptor($id);
        $card   = $cardId > 0 ? $this->exploreModel->find($cardId) : null;
        if (!$card) {
            return $this->response->setJSON(['success' => false, 'message' => 'Category card not found.']);
        }

        $card['image_url'] = !empty($card['image']) ? validImg($card['image']) : '';

        return $this->response->setJSON([
            'success' => true,
            'data'    => $card,
        ]);
    }

    /**
     * Create or update a category card.
     */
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
        $existing    = $id > 0 ? $this->exploreModel->find($id) : null;

        if ($id > 0 && !$existing) {
            return $this->response->setJSON(['success' => false, 'message' => 'Category card not found.']);
        }

        $linkType = strtolower(trim((string) $this->request->getPost('link_type')));
        if (!in_array($linkType, ['category', 'product', 'custom'], true)) {
            $linkType = 'custom';
        }

        $rules = [
            'title'             => 'required|min_length[2]|max_length[150]',
            'short_description' => 'permit_empty|max_length[500]',
            'image_alt'         => 'permit_empty|max_length[200]',
            'sort_order'        => 'permit_empty|integer|greater_than_equal_to[0]',
        ];

        $messages = [
            'title' => [
                'required'   => 'Category Title is required.',
                'min_length' => 'Category Title must be at least 2 characters.',
                'max_length' => 'Category Title cannot exceed 150 characters.',
            ],
            'short_description' => [
                'max_length' => 'Short Description cannot exceed 500 characters.',
            ],
            'sort_order' => [
                'integer'               => 'Display Order must be a whole number.',
                'greater_than_equal_to' => 'Display Order cannot be negative.',
            ],
        ];

        $file = $this->request->getFile('image');
        $hasNewFile = $file && $file->getError() !== UPLOAD_ERR_NO_FILE;
        if ($hasNewFile) {
            $rules['image'] = 'uploaded[image]|max_size[image,5120]|ext_in[image,jpg,jpeg,png,webp,gif,svg]';
            $messages['image'] = [
                'uploaded' => 'Please choose a valid category image.',
                'max_size' => 'Category image size must be 5MB or smaller.',
                'ext_in'   => 'Only JPG, JPEG, PNG, WEBP, GIF, and SVG images are allowed.',
            ];
        }

        if (!$this->validate($rules, $messages)) {
            return $this->response->setJSON([
                'success' => false,
                'errors'  => $this->validator->getErrors(),
                'csrf'    => ['token' => csrf_token(), 'hash' => csrf_hash()],
            ]);
        }

        $targetId        = null;
        $destinationLink = trim((string) $this->request->getPost('destination_link'));

        if ($linkType === 'category') {
            $targetId = (int) $this->request->getPost('category_target_id');
            if ($targetId <= 0) {
                return $this->response->setJSON([
                    'success' => false,
                    'errors'  => ['category_target_id' => 'Please select a destination category.'],
                    'csrf'    => ['token' => csrf_token(), 'hash' => csrf_hash()],
                ]);
            }
            $cat = (new CategoryModel())->find($targetId);
            if (!$cat || empty($cat['slug'])) {
                return $this->response->setJSON([
                    'success' => false,
                    'errors'  => ['category_target_id' => 'Selected category could not be found.'],
                    'csrf'    => ['token' => csrf_token(), 'hash' => csrf_hash()],
                ]);
            }
            $destinationLink = 'collections/' . ltrim((string) $cat['slug'], '/');
        } elseif ($linkType === 'product') {
            $targetId = (int) $this->request->getPost('product_target_id');
            if ($targetId <= 0) {
                return $this->response->setJSON([
                    'success' => false,
                    'errors'  => ['product_target_id' => 'Please select a destination product.'],
                    'csrf'    => ['token' => csrf_token(), 'hash' => csrf_hash()],
                ]);
            }
            $prod = (new ProductManageModel())->find($targetId);
            if (!$prod || empty($prod['slug'])) {
                return $this->response->setJSON([
                    'success' => false,
                    'errors'  => ['product_target_id' => 'Selected product could not be found.'],
                    'csrf'    => ['token' => csrf_token(), 'hash' => csrf_hash()],
                ]);
            }
            $destinationLink = 'product-details/' . ltrim((string) $prod['slug'], '/');
        } else {
            if ($destinationLink === '') {
                return $this->response->setJSON([
                    'success' => false,
                    'errors'  => ['destination_link' => 'Destination URL is required when Link Type is Custom URL.'],
                    'csrf'    => ['token' => csrf_token(), 'hash' => csrf_hash()],
                ]);
            }
            if (preg_match('/^[a-z][a-z0-9+.-]*:/i', $destinationLink) && !preg_match('/^https?:\/\//i', $destinationLink)) {
                return $this->response->setJSON([
                    'success' => false,
                    'errors'  => ['destination_link' => 'Please enter a valid http/https URL or relative site path.'],
                    'csrf'    => ['token' => csrf_token(), 'hash' => csrf_hash()],
                ]);
            }
        }

        $selectedImage = trim((string) $this->request->getPost('selected_image'));
        $clearImage    = (int) $this->request->getPost('clear_image');
        $imagePath     = $existing['image'] ?? '';

        if ($hasNewFile) {
            if (!$file->isValid() || $file->hasMoved()) {
                return $this->response->setJSON([
                    'success' => false,
                    'errors'  => ['image' => 'Uploaded file could not be processed.'],
                    'csrf'    => ['token' => csrf_token(), 'hash' => csrf_hash()],
                ]);
            }

            $upload = json_decode($this->imgUploader->uploadimg($file, 'explore_products'), true);
            if (empty($upload['status']) || empty($upload['file'])) {
                return $this->response->setJSON([
                    'success' => false,
                    'errors'  => ['image' => $upload['message'] ?? 'Image upload failed.'],
                    'csrf'    => ['token' => csrf_token(), 'hash' => csrf_hash()],
                ]);
            }

            $newPath = $upload['file'];
            if (!empty($existing['image']) && $existing['image'] !== $newPath) {
                $this->safeDeleteManagedUpload($existing['image']);
            }
            $imagePath = $newPath;
        } elseif ($clearImage === 1) {
            if (!empty($existing['image'])) {
                $this->safeDeleteManagedUpload($existing['image']);
            }
            $imagePath = '';
        } elseif ($selectedImage !== '') {
            $imagePath = ltrim(str_replace(base_url(), '', $selectedImage), '/');
        }

        if ($id === 0 && $imagePath === '') {
            return $this->response->setJSON([
                'success' => false,
                'errors'  => ['image' => 'Please upload or choose a Category Image.'],
                'csrf'    => ['token' => csrf_token(), 'hash' => csrf_hash()],
            ]);
        }

        $sortOrder = $this->request->getPost('sort_order');
        $sortOrderVal = ($sortOrder !== null && $sortOrder !== '')
            ? max(0, (int) $sortOrder)
            : ($id > 0 ? (int) ($existing['sort_order'] ?? 0) : $this->getNextSortOrder());

        $title    = trim((string) $this->request->getPost('title'));
        $imageAlt = trim((string) $this->request->getPost('image_alt'));
        if ($imageAlt === '') {
            $imageAlt = $title;
        }

        $data = [
            'title'             => $title,
            'short_description' => trim((string) $this->request->getPost('short_description')),
            'image'             => $imagePath,
            'image_alt'         => $imageAlt,
            'link_type'         => $linkType,
            'target_id'         => $targetId,
            'destination_link'  => $destinationLink,
            'sort_order'        => $sortOrderVal,
            'is_active'         => $this->request->getPost('is_active') ? 1 : 0,
        ];

        $userId = $userData['id'] ?? null;
        $now    = date('Y-m-d H:i:s');

        if ($id > 0) {
            $data['updated_by'] = $userId;
            $data['updated_at'] = $now;
            if ($this->exploreModel->update($id, $data)) {
                return $this->response->setJSON([
                    'success' => true,
                    'message' => 'Category card updated successfully!',
                    'csrf'    => ['token' => csrf_token(), 'hash' => csrf_hash()],
                ]);
            }
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Unable to update category card.',
                'csrf'    => ['token' => csrf_token(), 'hash' => csrf_hash()],
            ]);
        }

        $data['created_by'] = $userId;
        $data['created_at'] = $now;
        $data['updated_at'] = $now;
        if ($this->exploreModel->insert($data)) {
            return $this->response->setJSON([
                'success' => true,
                'message' => 'Category card created successfully!',
                'csrf'    => ['token' => csrf_token(), 'hash' => csrf_hash()],
            ]);
        }

        return $this->response->setJSON([
            'success' => false,
            'message' => 'Unable to create category card.',
            'csrf'    => ['token' => csrf_token(), 'hash' => csrf_hash()],
        ]);
    }

    /**
     * Toggle active / inactive status for a card.
     */
    public function toggleStatus($id)
    {
        $userData = $this->ensureAuthenticatedAdmin();
        if (!$userData) {
            return $this->response->setStatusCode(401)->setJSON(['success' => false, 'message' => 'Unauthorized']);
        }

        if (!$this->request->isAJAX()) {
            return $this->response->setJSON(['success' => false, 'message' => 'Invalid request.']);
        }

        $cardId = (int) decryptor($id);
        $card   = $cardId > 0 ? $this->exploreModel->find($cardId) : null;
        if (!$card) {
            return $this->response->setJSON(['success' => false, 'message' => 'Category card not found.']);
        }

        $newStatus = ((int) ($card['is_active'] ?? 0) === 1) ? 0 : 1;
        $this->exploreModel->update($cardId, [
            'is_active'  => $newStatus,
            'updated_by' => $userData['id'] ?? null,
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        return $this->response->setJSON([
            'success'   => true,
            'is_active' => $newStatus,
            'message'   => $newStatus === 1 ? 'Category card enabled.' : 'Category card disabled.',
            'csrf'      => ['token' => csrf_token(), 'hash' => csrf_hash()],
        ]);
    }

    /**
     * Update display order from listing table.
     */
    public function updateOrder()
    {
        $userData = $this->ensureAuthenticatedAdmin();
        if (!$userData) {
            return $this->response->setStatusCode(401)->setJSON(['success' => false, 'message' => 'Unauthorized']);
        }

        if (!$this->request->isAJAX()) {
            return $this->response->setJSON(['success' => false, 'message' => 'Invalid request.']);
        }

        $encryptedId = (string) $this->request->getPost('id');
        $sortOrder   = max(0, (int) $this->request->getPost('sort_order'));
        $cardId      = (int) decryptor($encryptedId);
        $card        = $cardId > 0 ? $this->exploreModel->find($cardId) : null;

        if (!$card) {
            return $this->response->setJSON(['success' => false, 'message' => 'Category card not found.']);
        }

        $this->exploreModel->update($cardId, [
            'sort_order' => $sortOrder,
            'updated_by' => $userData['id'] ?? null,
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        return $this->response->setJSON([
            'success' => true,
            'message' => 'Display order updated.',
            'csrf'    => ['token' => csrf_token(), 'hash' => csrf_hash()],
        ]);
    }

    /**
     * Delete a category card and clean up its managed uploaded image if applicable.
     */
    public function delete($id)
    {
        if (!$this->ensureAuthenticatedAdmin()) {
            return $this->response->setStatusCode(401)->setJSON(['success' => false, 'message' => 'Unauthorized']);
        }

        if (!$this->request->isAJAX()) {
            return $this->response->setJSON(['success' => false, 'message' => 'Invalid request.']);
        }

        $cardId = (int) decryptor($id);
        $card   = $cardId > 0 ? $this->exploreModel->find($cardId) : null;
        if (!$card) {
            return $this->response->setJSON(['success' => false, 'message' => 'Category card not found.']);
        }

        $oldImage = $card['image'] ?? '';
        if ($this->exploreModel->delete($cardId)) {
            if ($oldImage !== '') {
                $this->safeDeleteManagedUpload($oldImage);
            }
            return $this->response->setJSON([
                'success' => true,
                'message' => 'Category card deleted successfully.',
                'csrf'    => ['token' => csrf_token(), 'hash' => csrf_hash()],
            ]);
        }

        return $this->response->setJSON([
            'success' => false,
            'message' => 'Unable to delete category card.',
            'csrf'    => ['token' => csrf_token(), 'hash' => csrf_hash()],
        ]);
    }

    private function getNextSortOrder(): int
    {
        $row = $this->exploreModel->selectMax('sort_order')->first();
        return ((int) ($row['sort_order'] ?? 0)) + 1;
    }

    /**
     * Delete only files stored inside uploads/explore_products/ that are no longer referenced by other rows.
     */
    private function safeDeleteManagedUpload(string $relativePath): void
    {
        $clean = ltrim(str_replace('\\', '/', $relativePath), '/');
        if (strpos($clean, 'uploads/explore_products/') !== 0) {
            return;
        }

        $stillReferenced = $this->exploreModel->where('image', $clean)->countAllResults();
        if ($stillReferenced > 0) {
            return;
        }

        $fullPath = FCPATH . $clean;
        if (is_file($fullPath)) {
            @unlink($fullPath);
        }
    }
}
