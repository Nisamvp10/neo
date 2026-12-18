<?php

namespace App\Controllers\admin;

use App\Controllers\BaseController;
use App\Controllers\UploadImages;
use App\Models\FontsModel;
use App\Models\ProductFontsModel;

class FontsController extends BaseController
{
    protected FontsModel $fontsModel;
    protected ProductFontsModel $productFontsModel;
    protected UploadImages $uploader;

    public function __construct()
    {
        $this->fontsModel        = new FontsModel();
        $this->productFontsModel = new ProductFontsModel();
        $this->uploader          = new UploadImages();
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

        return view('admin/fonts/index', [
            'page' => 'Fonts',
        ]);
    }

    public function list()
    {
        if (!$this->ensureAuthenticatedAdmin()) {
            return $this->response->setStatusCode(401)->setJSON(['success' => false, 'message' => 'Unauthorized']);
        }

        $search = trim((string) ($this->request->getPost('search') ?? $this->request->getGet('search') ?? ''));
        $status = trim((string) ($this->request->getPost('status') ?? $this->request->getGet('status') ?? 'all'));

        $fonts       = $this->fontsModel->getAllFonts($search, $status);
        $allForStats = $this->fontsModel->findAll();

        $totalCount     = count($allForStats);
        $activeCount    = 0;
        $withFilesCount = 0;

        foreach ($allForStats as $row) {
            if ((int) ($row['status'] ?? 1) === 1) {
                $activeCount++;
            }
            if (!empty($row['font_file'])) {
                $withFilesCount++;
            }
        }

        foreach ($fonts as &$font) {
            $font['encrypted_id'] = encryptor($font['id']);
            $rawFile              = trim((string) ($font['font_file'] ?? ''));
            $font['font_url']     = $rawFile !== '' ? base_url(ltrim($rawFile, '/')) : '';
            $font['font_format']  = $rawFile !== '' ? FontsModel::detectCssFormat($rawFile) : '';
            $font['file_ext']     = $rawFile !== '' ? strtoupper(pathinfo($rawFile, PATHINFO_EXTENSION)) : '';
            $font['file_name']    = $rawFile !== '' ? basename($rawFile) : '';
            $font['status']       = isset($font['status']) ? (int) $font['status'] : 1;
        }
        unset($font);

        return $this->response->setJSON([
            'success' => true,
            'data'    => $fonts,
            'stats'   => [
                'total'      => $totalCount,
                'active'     => $activeCount,
                'with_files' => $withFilesCount,
            ],
            'csrf'    => ['token' => csrf_token(), 'hash' => csrf_hash()],
        ]);
    }

    public function getInfo($id)
    {
        if (!$this->ensureAuthenticatedAdmin()) {
            return $this->response->setStatusCode(401)->setJSON(['success' => false, 'message' => 'Unauthorized']);
        }

        $fontId = (int) decryptor($id);
        $font   = $fontId > 0 ? $this->fontsModel->find($fontId) : null;
        if (!$font) {
            return $this->response->setJSON(['success' => false, 'message' => 'Font not found.']);
        }

        $rawFile             = trim((string) ($font['font_file'] ?? ''));
        $font['font_url']    = $rawFile !== '' ? base_url(ltrim($rawFile, '/')) : '';
        $font['font_format'] = $rawFile !== '' ? FontsModel::detectCssFormat($rawFile) : '';
        $font['file_name']   = $rawFile !== '' ? basename($rawFile) : '';
        $font['status']      = isset($font['status']) ? (int) $font['status'] : 1;

        return $this->response->setJSON([
            'success' => true,
            'data'    => $font,
        ]);
    }

    public function save()
    {
        if (!$this->ensureAuthenticatedAdmin()) {
            return $this->response->setStatusCode(401)->setJSON(['success' => false, 'message' => 'Unauthorized']);
        }

        if (!$this->request->isAJAX()) {
            return $this->response->setJSON(['success' => false, 'message' => 'Invalid request method.']);
        }

        $encryptedId = trim((string) $this->request->getPost('itmId'));
        $id          = $encryptedId !== '' ? (int) decryptor($encryptedId) : 0;
        $existing    = $id > 0 ? $this->fontsModel->find($id) : null;

        if ($id > 0 && !$existing) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Font not found.',
                'csrf'    => ['token' => csrf_token(), 'hash' => csrf_hash()],
            ]);
        }

        $rules = [
            'font_name' => 'required|min_length[2]|max_length[120]',
        ];
        $messages = [
            'font_name' => [
                'required'   => 'Font Name is required.',
                'min_length' => 'Font Name must be at least 2 characters.',
                'max_length' => 'Font Name cannot exceed 120 characters.',
            ],
        ];

        $file       = $this->request->getFile('font_file');
        $hasNewFile = $file && $file->getError() !== UPLOAD_ERR_NO_FILE;
        if ($hasNewFile) {
            $rules['font_file'] = 'uploaded[font_file]|max_size[font_file,10240]';
            $messages['font_file'] = [
                'uploaded' => 'Please upload a valid font file.',
                'max_size' => 'Font file size must not exceed 10MB.',
            ];
        }

        if (!$this->validate($rules, $messages)) {
            return $this->response->setJSON([
                'success' => false,
                'errors'  => $this->validator->getErrors(),
                'csrf'    => ['token' => csrf_token(), 'hash' => csrf_hash()],
            ]);
        }

        if ($hasNewFile && !$this->isValidFontFile($file)) {
            return $this->response->setJSON([
                'success' => false,
                'errors'  => ['font_file' => 'Only valid TTF, OTF, WOFF, WOFF2, and EOT font files are allowed.'],
                'csrf'    => ['token' => csrf_token(), 'hash' => csrf_hash()],
            ]);
        }

        $fontName = trim((string) $this->request->getPost('font_name'));

        // Prevent case-insensitive duplicate font names
        $dupQuery = $this->fontsModel->where('LOWER(font_name)', strtolower($fontName));
        if ($id > 0) {
            $dupQuery->where('id !=', $id);
        }
        if ($dupQuery->first()) {
            return $this->response->setJSON([
                'success' => false,
                'errors'  => ['font_name' => 'A font with this name already exists.'],
                'csrf'    => ['token' => csrf_token(), 'hash' => csrf_hash()],
            ]);
        }

        $fontFilePath = $existing['font_file'] ?? '';
        $oldFilePath  = $existing['font_file'] ?? '';

        if ($hasNewFile) {
            if (!$file->isValid() || $file->hasMoved()) {
                return $this->response->setJSON([
                    'success' => false,
                    'errors'  => ['font_file' => 'Uploaded font file could not be processed.'],
                    'csrf'    => ['token' => csrf_token(), 'hash' => csrf_hash()],
                ]);
            }

            $upload = json_decode($this->uploader->uploadimg($file, 'fonts'), true);
            if (empty($upload['status']) || empty($upload['file'])) {
                return $this->response->setJSON([
                    'success' => false,
                    'errors'  => ['font_file' => $upload['message'] ?? 'Font upload failed.'],
                    'csrf'    => ['token' => csrf_token(), 'hash' => csrf_hash()],
                ]);
            }
            $fontFilePath = $upload['file'];
        } elseif ($id === 0 && $fontFilePath === '') {
            return $this->response->setJSON([
                'success' => false,
                'errors'  => ['font_file' => 'Please select a font file (.ttf, .otf, .woff, .woff2, or .eot) to upload.'],
                'csrf'    => ['token' => csrf_token(), 'hash' => csrf_hash()],
            ]);
        }

        $now    = date('Y-m-d H:i:s');
        $status = $this->request->getPost('status') ? 1 : 0;

        $data = [
            'font_name'  => $fontName,
            'font_file'  => $fontFilePath,
            'status'     => $status,
            'updated_at' => $now,
        ];

        if ($id > 0) {
            if ($this->fontsModel->update($id, $data)) {
                // Keep previously mapped product_fonts rows that used the old master font file or empty path in sync
                $oldName = trim((string) ($existing['font_name'] ?? ''));
                if ($fontFilePath !== '') {
                    $mappedRows = $this->productFontsModel
                        ->where('LOWER(font_name)', strtolower($oldName))
                        ->findAll();
                    foreach ($mappedRows as $mr) {
                        $rowUpdates = [];
                        if (empty($mr['font_file']) || $mr['font_file'] === $oldFilePath) {
                            $rowUpdates['font_file'] = $fontFilePath;
                        }
                        if ($oldName !== '' && strcasecmp($oldName, $fontName) !== 0) {
                            $rowUpdates['font_name'] = $fontName;
                        }
                        if (!empty($rowUpdates)) {
                            $this->productFontsModel->update($mr['id'], $rowUpdates);
                        }
                    }
                }

                if ($hasNewFile && !empty($oldFilePath) && $oldFilePath !== $fontFilePath) {
                    $this->safeDeleteManagedFontFile($oldFilePath);
                }

                return $this->response->setJSON([
                    'success' => true,
                    'message' => 'Font updated successfully!',
                    'csrf'    => ['token' => csrf_token(), 'hash' => csrf_hash()],
                ]);
            }

            return $this->response->setJSON([
                'success' => false,
                'message' => 'Unable to update font.',
                'csrf'    => ['token' => csrf_token(), 'hash' => csrf_hash()],
            ]);
        }

        $data['created_at'] = $now;
        if ($this->fontsModel->insert($data)) {
            return $this->response->setJSON([
                'success' => true,
                'message' => 'Font uploaded and saved successfully!',
                'csrf'    => ['token' => csrf_token(), 'hash' => csrf_hash()],
            ]);
        }

        return $this->response->setJSON([
            'success' => false,
            'message' => 'Unable to save font.',
            'csrf'    => ['token' => csrf_token(), 'hash' => csrf_hash()],
        ]);
    }

    public function toggleStatus($id)
    {
        if (!$this->ensureAuthenticatedAdmin()) {
            return $this->response->setStatusCode(401)->setJSON(['success' => false, 'message' => 'Unauthorized']);
        }

        if (!$this->request->isAJAX()) {
            return $this->response->setJSON(['success' => false, 'message' => 'Invalid request.']);
        }

        $fontId = (int) decryptor($id);
        $font   = $fontId > 0 ? $this->fontsModel->find($fontId) : null;
        if (!$font) {
            return $this->response->setJSON(['success' => false, 'message' => 'Font not found.']);
        }

        $newStatus = ((int) ($font['status'] ?? 1) === 1) ? 0 : 1;
        $this->fontsModel->update($fontId, [
            'status'     => $newStatus,
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        return $this->response->setJSON([
            'success' => true,
            'status'  => $newStatus,
            'message' => $newStatus === 1 ? 'Font enabled for Product Management.' : 'Font disabled for new mappings.',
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

        $fontId = (int) decryptor($id);
        $font   = $fontId > 0 ? $this->fontsModel->find($fontId) : null;
        if (!$font) {
            return $this->response->setJSON(['success' => false, 'message' => 'Font not found.']);
        }

        $oldFilePath = trim((string) ($font['font_file'] ?? ''));

        if ($this->fontsModel->delete($fontId)) {
            if ($oldFilePath !== '') {
                $this->safeDeleteManagedFontFile($oldFilePath);
            }
            return $this->response->setJSON([
                'success' => true,
                'message' => 'Font deleted successfully.',
                'csrf'    => ['token' => csrf_token(), 'hash' => csrf_hash()],
            ]);
        }

        return $this->response->setJSON([
            'success' => false,
            'message' => 'Unable to delete font.',
            'csrf'    => ['token' => csrf_token(), 'hash' => csrf_hash()],
        ]);
    }

    /**
     * Validate uploaded font by extension, non-script check, and binary signature / MIME type.
     */
    private function isValidFontFile($file): bool
    {
        if (!$file || !$file->isValid()) {
            return false;
        }

        $ext = strtolower((string) $file->getClientExtension());
        if (!in_array($ext, ['ttf', 'otf', 'woff', 'woff2', 'eot'], true)) {
            return false;
        }

        $tempPath = $file->getTempName();
        if (!$tempPath || !is_file($tempPath)) {
            return false;
        }

        $header = @file_get_contents($tempPath, false, null, 0, 64);
        if ($header === false || strlen($header) < 4) {
            return false;
        }

        // Reject script/markup disguised with a font extension
        if (preg_match('/^\s*(<\?php|<script|<html|<!doctype)/i', $header)) {
            return false;
        }

        $magic4 = substr($header, 0, 4);
        $validMagic = [
            'ttf'   => ["\x00\x01\x00\x00", 'true', 'typ1', 'OTTO', 'ttcf'],
            'otf'   => ['OTTO', "\x00\x01\x00\x00", 'true'],
            'woff'  => ['wOFF'],
            'woff2' => ['wOF2'],
        ];

        if (isset($validMagic[$ext])) {
            return in_array($magic4, $validMagic[$ext], true);
        }

        // EOT uses 0x504C ('LP') magic bytes at offset 34
        if ($ext === 'eot') {
            return strlen($header) >= 36 && substr($header, 34, 2) === 'LP';
        }

        return false;
    }

    /**
     * Delete font file under uploads/fonts/ only when no master font or mapped product font still references it.
     */
    private function safeDeleteManagedFontFile(string $relativePath): void
    {
        $clean = ltrim(str_replace('\\', '/', $relativePath), '/');
        if (strpos($clean, 'uploads/fonts/') !== 0) {
            return;
        }

        $inMaster   = $this->fontsModel->where('font_file', $clean)->countAllResults();
        $inProducts = $this->productFontsModel->where('font_file', $clean)->countAllResults();
        if ($inMaster > 0 || $inProducts > 0) {
            return;
        }

        $fullPath = FCPATH . $clean;
        if (is_file($fullPath)) {
            @unlink($fullPath);
        }
    }
}
