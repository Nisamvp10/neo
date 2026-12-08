<?php
namespace   App\Controllers;
use CodeIgniter\Controller;
class UploadImages extends Controller{
    function uploadimg($file, $folder)
    {
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $cleanFolder = preg_replace('/[^a-zA-Z0-9_\-\/]/', '', (string) $folder);
            $cleanFolder = trim((string) $cleanFolder, '/');
            if ($cleanFolder === '') {
                $cleanFolder = 'misc';
            }

            $extension = strtolower((string) $file->getClientExtension());
            $allowedExtensions = ($cleanFolder === 'fonts')
                ? ['ttf', 'woff', 'woff2', 'eot', 'otf']
                : ['jpg', 'jpeg', 'png', 'webp', 'gif', 'svg'];

            if (!in_array($extension, $allowedExtensions, true)) {
                return json_encode([
                    'status'  => false,
                    'message' => 'Unsupported file format: .' . $extension,
                ]);
            }

            $uploadPath = 'uploads/' . $cleanFolder;
            $fullDir    = FCPATH . $uploadPath;
            if (!is_dir($fullDir)) {
                mkdir($fullDir, 0777, true);
            }

            $newName = $file->getRandomName();
            $file->move($fullDir, $newName);
            $filePath = $uploadPath . '/' . $newName;

            return json_encode([
                'status'   => true,
                'message'  => 'Image uploaded successfully!',
                'file'     => $filePath,
                'file_ext' => $extension,
            ]);
        }

        return json_encode([
            'status'  => false,
            'message' => 'Invalid or missing file!',
        ]);
    }
}