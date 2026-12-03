<?php
namespace App\Controllers\admin;

use CodeIgniter\Controller;
use App\Models\ExitPopupModel;
use App\Models\ExitPopupLeadModel;
use App\Models\CouponcodeModel;
use App\Controllers\UploadImages;

class ExitPopupController extends Controller
{
    protected $exitPopupModel;
    protected $leadModel;
    protected $couponModel;
    protected $imgUploader;

    public function __construct()
    {
        $this->exitPopupModel = new ExitPopupModel();
        $this->leadModel      = new ExitPopupLeadModel();
        $this->couponModel    = new CouponcodeModel();
        $this->imgUploader    = new UploadImages();
    }

    public function index()
    {
        $page    = 'Exit Intent Pop-up';
        $coupons = [];
        try {
            $coupons = $this->couponModel->getCoupon();
        } catch (\Throwable $e) {
            $coupons = [];
        }

        return view('admin/exit_popup/index', compact('page', 'coupons'));
    }

    public function list()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setJSON(['success' => false, 'message' => 'Invalid Request']);
        }

        $search = trim((string) $this->request->getPost('search'));
        $popups = $this->exitPopupModel->getAllPopups($search);

        $totalImpressions = 0;
        $totalConversions = 0;
        $activeCount      = 0;

        foreach ($popups as &$item) {
            $item['encrypted_id'] = encryptor($item['id']);
            $item['image_url']    = !empty($item['image']) ? validImg($item['image']) : '';
            $impressions          = (int) ($item['impressions'] ?? 0);
            $conversions          = (int) ($item['conversions'] ?? 0);
            $item['conv_rate']    = $impressions > 0 ? round(($conversions / $impressions) * 100, 1) : 0;

            $totalImpressions += $impressions;
            $totalConversions += $conversions;
            if ((int) ($item['is_active'] ?? 0) === 1) {
                $activeCount++;
            }
        }

        $totalLeads = $this->leadModel->countAllResults();

        return $this->response->setJSON([
            'success' => true,
            'data'    => $popups,
            'stats'   => [
                'active_count'      => $activeCount,
                'total_impressions' => $totalImpressions,
                'total_conversions' => $totalConversions,
                'total_leads'       => $totalLeads,
                'overall_rate'      => $totalImpressions > 0 ? round(($totalConversions / $totalImpressions) * 100, 1) : 0,
            ],
        ]);
    }

    public function getInfo($id)
    {
        $popupId = (int) decryptor($id);
        $popup   = $this->exitPopupModel->find($popupId);

        if (!$popup) {
            return $this->response->setJSON(['success' => false, 'message' => 'Popup not found']);
        }

        $popup['image_url'] = !empty($popup['image']) ? validImg($popup['image']) : '';

        return $this->response->setJSON([
            'success' => true,
            'data'    => $popup,
        ]);
    }

    public function save()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setJSON(['success' => false, 'message' => 'Invalid Request']);
        }

        $rules = [
            'title'       => 'required|min_length[3]|max_length[255]',
            'description' => 'permit_empty|max_length[1000]',
            'coupon_code' => 'permit_empty|max_length[60]',
            'cta_text'    => 'permit_empty|max_length[120]',
            'cta_url'     => 'permit_empty|max_length[255]',
        ];

        if (!$this->validate($rules)) {
            return $this->response->setJSON([
                'success' => false,
                'errors'  => $this->validator->getErrors(),
            ]);
        }

        $id            = decryptor($this->request->getPost('itmId'));
        $file          = $this->request->getFile('file');
        $selectedImage = trim((string) $this->request->getPost('selected_image'));
        $clearImage    = (int) $this->request->getPost('clear_image');

        $imagePath = null;
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $upload    = json_decode($this->imgUploader->uploadimg($file, 'exit_popup'), true);
            $imagePath = !empty($upload['status']) && !empty($upload['file']) ? $upload['file'] : '';
        } elseif ($clearImage === 1) {
            $imagePath = '';
        } elseif ($selectedImage !== '') {
            $imagePath = ltrim(str_replace(base_url(), '', $selectedImage), '/');
        }

        $data = [
            'title'               => trim((string) $this->request->getPost('title')),
            'highlight_text'      => trim((string) $this->request->getPost('highlight_text')),
            'badge_text'          => trim((string) $this->request->getPost('badge_text')),
            'description'         => trim((string) $this->request->getPost('description')),
            'coupon_code'         => strtoupper(trim((string) $this->request->getPost('coupon_code'))),
            'cta_text'            => trim((string) $this->request->getPost('cta_text')),
            'cta_url'             => trim((string) $this->request->getPost('cta_url')),
            'collect_email'       => $this->request->getPost('collect_email') ? 1 : 0,
            'trigger_mouse_leave' => $this->request->getPost('trigger_mouse_leave') ? 1 : 0,
            'inactivity_seconds'  => max(0, (int) $this->request->getPost('inactivity_seconds')),
            'cooldown_days'       => max(0, (int) $this->request->getPost('cooldown_days')),
            'show_on'             => in_array($this->request->getPost('show_on'), ['all', 'home_only', 'exclude_checkout'], true)
                ? $this->request->getPost('show_on')
                : 'all',
            'is_active'           => $this->request->getPost('is_active') ? 1 : 0,
        ];

        if ($imagePath !== null) {
            $data['image'] = $imagePath;
        }

        $userId = session('user_data')['id'] ?? null;

        if ($id) {
            $data['updated_by'] = $userId;
            $data['updated_at'] = date('Y-m-d H:i:s');
            if ($this->exitPopupModel->update($id, $data)) {
                return $this->response->setJSON([
                    'success' => true,
                    'message' => 'Exit Intent Pop-up updated successfully!',
                ]);
            }
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Unable to update Exit Intent Pop-up.',
            ]);
        }

        $data['created_by'] = $userId;
        $data['created_at'] = date('Y-m-d H:i:s');
        if ($this->exitPopupModel->insert($data)) {
            return $this->response->setJSON([
                'success' => true,
                'message' => 'Exit Intent Pop-up created successfully!',
            ]);
        }

        return $this->response->setJSON([
            'success' => false,
            'message' => 'Unable to save Exit Intent Pop-up.',
        ]);
    }

    public function toggleStatus($id)
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setJSON(['success' => false, 'message' => 'Invalid Request']);
        }

        $popupId = (int) decryptor($id);
        $popup   = $this->exitPopupModel->find($popupId);
        if (!$popup) {
            return $this->response->setJSON(['success' => false, 'message' => 'Pop-up not found']);
        }

        $newStatus = ((int) $popup['is_active'] === 1) ? 0 : 1;
        $this->exitPopupModel->update($popupId, [
            'is_active'  => $newStatus,
            'updated_by' => session('user_data')['id'] ?? null,
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        return $this->response->setJSON([
            'success'   => true,
            'is_active' => $newStatus,
            'message'   => $newStatus === 1 ? 'Pop-up activated!' : 'Pop-up paused!',
        ]);
    }

    public function delete($id)
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setJSON(['success' => false, 'message' => 'Invalid Request']);
        }

        $popupId = (int) decryptor($id);
        if ($popupId && $this->exitPopupModel->delete($popupId)) {
            return $this->response->setJSON([
                'success' => true,
                'message' => 'Exit Intent Pop-up deleted successfully!',
            ]);
        }

        return $this->response->setJSON([
            'success' => false,
            'message' => 'Failed to delete Exit Intent Pop-up.',
        ]);
    }

    public function leads()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setJSON(['success' => false, 'message' => 'Invalid Request']);
        }

        $search = trim((string) $this->request->getPost('search'));
        $leads  = $this->leadModel->getLeads($search);

        foreach ($leads as &$lead) {
            $lead['encrypted_id'] = encryptor($lead['id']);
            $lead['created_at_fmt'] = !empty($lead['created_at']) ? date('d M Y, h:i A', strtotime($lead['created_at'])) : '-';
        }

        return $this->response->setJSON([
            'success' => true,
            'data'    => $leads,
        ]);
    }

    public function deleteLead($id)
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setJSON(['success' => false, 'message' => 'Invalid Request']);
        }

        $leadId = (int) decryptor($id);
        if ($leadId && $this->leadModel->delete($leadId)) {
            return $this->response->setJSON([
                'success' => true,
                'message' => 'Lead deleted successfully!',
            ]);
        }

        return $this->response->setJSON([
            'success' => false,
            'message' => 'Failed to delete lead.',
        ]);
    }

    public function exportLeads()
    {
        $leads = $this->leadModel->getLeads();

        $filename = 'exit_popup_leads_' . date('Ymd_His') . '.csv';
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');

        $output = fopen('php://output', 'w');
        fputcsv($output, ['ID', 'Campaign', 'Email', 'Phone', 'Coupon Code', 'Page URL', 'IP Address', 'Date']);

        foreach ($leads as $lead) {
            fputcsv($output, [
                $lead['id'],
                $lead['popup_title'] ?? 'Exit Pop-up',
                $lead['email'] ?? '',
                $lead['phone'] ?? '',
                $lead['coupon_code'] ?? '',
                $lead['page_url'] ?? '',
                $lead['ip_address'] ?? '',
                $lead['created_at'] ?? '',
            ]);
        }

        fclose($output);
        exit;
    }
}
