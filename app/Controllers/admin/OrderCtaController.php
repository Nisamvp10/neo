<?php

namespace App\Controllers\admin;

use App\Controllers\BaseController;
use App\Controllers\UploadImages;
use App\Models\OrderCtaSectionModel;

class OrderCtaController extends BaseController
{
    protected OrderCtaSectionModel $ctaModel;
    protected UploadImages $imgUploader;

    public function __construct()
    {
        $this->ctaModel    = new OrderCtaSectionModel();
        $this->imgUploader = new UploadImages();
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

        $section = $this->ctaModel->getPrimaryRecord() ?? [];
        if (!empty($section['image'])) {
            $section['image_url'] = validImg($section['image']);
        } else {
            $section['image_url'] = base_url('uploads/default.png');
        }

        return view('admin/order_cta/index', [
            'page'    => 'Order WhatsApp CTA Section',
            'section' => $section,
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

        $rules = [
            'heading'           => 'required|min_length[3]|max_length[200]',
            'step1_number'      => 'required|max_length[10]',
            'step1_title'       => 'required|max_length[150]',
            'step1_description' => 'permit_empty|max_length[300]',
            'step2_number'      => 'required|max_length[10]',
            'step2_title'       => 'required|max_length[150]',
            'step2_description' => 'permit_empty|max_length[300]',
            'step3_number'      => 'required|max_length[10]',
            'step3_title'       => 'required|max_length[150]',
            'step3_description' => 'permit_empty|max_length[300]',
            'button_text'       => 'required|max_length[80]',
            'whatsapp_number'   => 'permit_empty|max_length[30]',
            'whatsapp_message'  => 'permit_empty|max_length[300]',
            'custom_url'        => 'permit_empty|max_length[500]',
            'image_alt'         => 'permit_empty|max_length[200]',
        ];

        $file       = $this->request->getFile('image');
        $hasNewFile = $file && $file->getError() !== UPLOAD_ERR_NO_FILE;
        if ($hasNewFile) {
            $rules['image'] = 'uploaded[image]|max_size[image,5120]|ext_in[image,jpg,jpeg,png,webp,gif,svg]';
        }

        if (!$this->validate($rules)) {
            return $this->response->setJSON([
                'success' => false,
                'errors'  => $this->validator->getErrors(),
                'csrf'    => ['token' => csrf_token(), 'hash' => csrf_hash()],
            ]);
        }

        $customUrl = trim((string) $this->request->getPost('custom_url'));
        if ($customUrl !== '' && preg_match('/^[a-z][a-z0-9+.-]*:/i', $customUrl) && !preg_match('/^https?:\/\//i', $customUrl)) {
            return $this->response->setJSON([
                'success' => false,
                'errors'  => ['custom_url' => 'Enter a valid http/https URL or relative path.'],
                'csrf'    => ['token' => csrf_token(), 'hash' => csrf_hash()],
            ]);
        }

        $existing      = $this->ctaModel->getPrimaryRecord();
        $id            = (int) ($existing['id'] ?? 0);
        $imagePath     = $existing['image'] ?? '';
        $selectedImage = trim((string) $this->request->getPost('selected_image'));
        $clearImage    = (int) $this->request->getPost('clear_image');

        if ($hasNewFile) {
            if (!$file->isValid() || $file->hasMoved()) {
                return $this->response->setJSON([
                    'success' => false,
                    'errors'  => ['image' => 'Uploaded image could not be processed.'],
                    'csrf'    => ['token' => csrf_token(), 'hash' => csrf_hash()],
                ]);
            }

            $upload = json_decode($this->imgUploader->uploadimg($file, 'order_cta'), true);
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

        $sanitizeHex = static function (?string $hex, string $fallback): string {
            $hex = trim((string) $hex);
            return preg_match('/^#[0-9a-fA-F]{6}$/', $hex) ? strtoupper($hex) : $fallback;
        };

        $data = [
            'heading'           => trim((string) $this->request->getPost('heading')),
            'step1_number'      => trim((string) $this->request->getPost('step1_number')),
            'step1_title'       => trim((string) $this->request->getPost('step1_title')),
            'step1_description' => trim((string) $this->request->getPost('step1_description')),
            'step1_color'       => $sanitizeHex($this->request->getPost('step1_color'), '#1CE8E8'),
            'step2_number'      => trim((string) $this->request->getPost('step2_number')),
            'step2_title'       => trim((string) $this->request->getPost('step2_title')),
            'step2_description' => trim((string) $this->request->getPost('step2_description')),
            'step2_color'       => $sanitizeHex($this->request->getPost('step2_color'), '#A855F7'),
            'step3_number'      => trim((string) $this->request->getPost('step3_number')),
            'step3_title'       => trim((string) $this->request->getPost('step3_title')),
            'step3_description' => trim((string) $this->request->getPost('step3_description')),
            'step3_color'       => $sanitizeHex($this->request->getPost('step3_color'), '#C8F028'),
            'button_text'       => trim((string) $this->request->getPost('button_text')),
            'whatsapp_number'   => trim((string) $this->request->getPost('whatsapp_number')),
            'whatsapp_message'  => trim((string) $this->request->getPost('whatsapp_message')),
            'custom_url'        => $customUrl,
            'image'             => $imagePath,
            'image_alt'         => trim((string) $this->request->getPost('image_alt')) ?: 'Talk to us to place your order',
            'is_active'         => $this->request->getPost('is_active') ? 1 : 0,
            'updated_by'        => $userData['id'] ?? null,
            'updated_at'        => date('Y-m-d H:i:s'),
        ];

        $saved = $id > 0
            ? $this->ctaModel->update($id, $data)
            : (bool) $this->ctaModel->insert($data + ['created_at' => date('Y-m-d H:i:s')]);

        if ($saved) {
            return $this->response->setJSON([
                'success'   => true,
                'message'   => 'Order WhatsApp CTA section saved successfully!',
                'image_url' => $imagePath !== '' ? validImg($imagePath) : base_url('uploads/default.png'),
                'image'     => $imagePath,
                'csrf'      => ['token' => csrf_token(), 'hash' => csrf_hash()],
            ]);
        }

        return $this->response->setJSON([
            'success' => false,
            'message' => 'Unable to save Order WhatsApp CTA section.',
            'csrf'    => ['token' => csrf_token(), 'hash' => csrf_hash()],
        ]);
    }

    private function safeDeleteManagedUpload(string $relativePath): void
    {
        $clean = ltrim(str_replace('\\', '/', $relativePath), '/');
        if (strpos($clean, 'uploads/order_cta/') !== 0) {
            return;
        }
        $fullPath = FCPATH . $clean;
        if (is_file($fullPath)) {
            @unlink($fullPath);
        }
    }
}
