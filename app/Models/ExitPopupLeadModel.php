<?php
namespace App\Models;

use CodeIgniter\Model;

class ExitPopupLeadModel extends Model
{
    protected $table         = 'exit_popup_leads';
    protected $primaryKey    = 'id';
    protected $allowedFields = [
        'popup_id',
        'email',
        'phone',
        'coupon_code',
        'page_url',
        'ip_address',
        'user_agent',
        'created_at',
    ];

    public function getLeads(string $search = ''): array
    {
        $builder = $this->db->table($this->table . ' as l')
            ->select('l.*, p.title as popup_title')
            ->join('exit_popups as p', 'p.id = l.popup_id', 'left');

        if ($search !== '') {
            $builder->groupStart()
                ->like('l.email', $search)
                ->orLike('l.phone', $search)
                ->orLike('l.coupon_code', $search)
                ->orLike('p.title', $search)
                ->groupEnd();
        }

        return $builder->orderBy('l.id', 'DESC')->get()->getResultArray();
    }
}
