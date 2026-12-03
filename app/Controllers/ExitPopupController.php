<?php
namespace App\Controllers;

use App\Models\ExitPopupModel;
use App\Models\ExitPopupLeadModel;

class ExitPopupController extends BaseController
{
    protected $exitPopupModel;
    protected $leadModel;

    public function __construct()
    {
        $this->exitPopupModel = new ExitPopupModel();
        $this->leadModel      = new ExitPopupLeadModel();
    }

    /**
     * Return active exit-intent pop-up configuration for the frontend
     */
    public function config()
    {
        try {
            $popup = $this->exitPopupModel->getActivePopup();
            if (!$popup) {
                return $this->response->setJSON([
                    'success' => true,
                    'active'  => false,
                ]);
            }

            $ctaUrl = trim((string) ($popup['cta_url'] ?? ''));
            if ($ctaUrl !== '' && !preg_match('#^https?://#i', $ctaUrl)) {
                $ctaUrl = base_url(ltrim($ctaUrl, '/'));
            }

            $imageUrl = !empty($popup['image']) ? validImg($popup['image']) : '';

            return $this->response->setJSON([
                'success' => true,
                'active'  => true,
                'popup'   => [
                    'id'                  => (int) $popup['id'],
                    'title'               => (string) $popup['title'],
                    'highlight_text'      => (string) ($popup['highlight_text'] ?? ''),
                    'badge_text'          => (string) ($popup['badge_text'] ?? ''),
                    'description'         => (string) ($popup['description'] ?? ''),
                    'image_url'           => $imageUrl,
                    'coupon_code'         => (string) ($popup['coupon_code'] ?? ''),
                    'cta_text'            => (string) ($popup['cta_text'] ?? 'Shop Now'),
                    'cta_url'             => $ctaUrl ?: base_url('collections/customize'),
                    'collect_email'       => (int) $popup['collect_email'] === 1,
                    'trigger_mouse_leave' => (int) $popup['trigger_mouse_leave'] === 1,
                    'inactivity_seconds'  => (int) ($popup['inactivity_seconds'] ?? 0),
                    'cooldown_days'       => (int) ($popup['cooldown_days'] ?? 1),
                    'show_on'             => (string) ($popup['show_on'] ?? 'all'),
                ],
            ]);
        } catch (\Throwable $e) {
            return $this->response->setJSON([
                'success' => false,
                'active'  => false,
            ]);
        }
    }

    /**
     * Track impression or direct CTA conversion
     */
    public function track()
    {
        $payload = $this->request->getJSON(true);
        if (!is_array($payload)) {
            $payload = $this->request->getPost();
        }

        $popupId = (int) ($payload['popup_id'] ?? 0);
        $type    = (string) ($payload['type'] ?? 'impression');

        if ($popupId > 0) {
            $col = $type === 'conversion' ? 'conversions' : 'impressions';
            $this->exitPopupModel->incrementMetric($popupId, $col);
        }

        return $this->response->setJSON(['success' => true]);
    }

    /**
     * Submit lead from exit-intent popup and unlock coupon
     */
    public function submit()
    {
        $payload = $this->request->getJSON(true);
        if (!is_array($payload)) {
            $payload = $this->request->getPost();
        }

        $popupId = (int) ($payload['popup_id'] ?? 0);
        $email   = trim((string) ($payload['email'] ?? ''));
        $phone   = trim((string) ($payload['phone'] ?? ''));
        $pageUrl = substr(trim((string) ($payload['page_url'] ?? '')), 0, 500);

        if ($email === '' && $phone === '') {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Please enter your email address or phone number.',
            ]);
        }

        if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Please enter a valid email address.',
            ]);
        }

        $popup      = $popupId > 0 ? $this->exitPopupModel->find($popupId) : $this->exitPopupModel->getActivePopup();
        $couponCode = $popup ? (string) ($popup['coupon_code'] ?? '') : '';

        $this->leadModel->insert([
            'popup_id'    => $popup ? (int) $popup['id'] : $popupId,
            'email'       => $email !== '' ? $email : null,
            'phone'       => $phone !== '' ? $phone : null,
            'coupon_code' => $couponCode !== '' ? $couponCode : null,
            'page_url'    => $pageUrl !== '' ? $pageUrl : null,
            'ip_address'  => $this->request->getIPAddress(),
            'user_agent'  => substr((string) $this->request->getUserAgent(), 0, 255),
            'created_at'  => date('Y-m-d H:i:s'),
        ]);

        if ($popup) {
            $this->exitPopupModel->incrementMetric((int) $popup['id'], 'conversions');
        }

        return $this->response->setJSON([
            'success'     => true,
            'coupon_code' => $couponCode,
            'message'     => $couponCode !== ''
                ? "Unlocked! Use code {$couponCode} at checkout."
                : 'Thank you! Your offer has been unlocked.',
        ]);
    }
}
