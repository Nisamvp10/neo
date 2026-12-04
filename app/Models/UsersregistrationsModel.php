<?php
namespace App\Models;

use CodeIgniter\Model;

class UsersregistrationsModel extends Model
{
    protected $table = 'usersregistrations';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'name',
        'email',
        'phone',
        'password',
        'google_id',
        'avatar',
        'auth_provider',
        'is_active',
        'status',
        'created_at',
        'updated_at',
    ];

    private static bool $columnsVerified = false;

    public function __construct()
    {
        parent::__construct();
        $this->ensureGoogleColumns();
    }

    /**
     * Safely add Google OAuth columns to usersregistrations if they don't exist yet.
     */
    public function ensureGoogleColumns(): void
    {
        if (self::$columnsVerified) {
            return;
        }
        self::$columnsVerified = true;

        try {
            if (!$this->db->tableExists($this->table)) {
                return;
            }

            if (!$this->db->fieldExists('google_id', $this->table)) {
                $this->db->query("ALTER TABLE `{$this->table}` ADD COLUMN `google_id` VARCHAR(120) NULL DEFAULT NULL AFTER `password`");
            }
            if (!$this->db->fieldExists('avatar', $this->table)) {
                $this->db->query("ALTER TABLE `{$this->table}` ADD COLUMN `avatar` VARCHAR(500) NULL DEFAULT NULL AFTER `google_id`");
            }
            if (!$this->db->fieldExists('auth_provider', $this->table)) {
                $this->db->query("ALTER TABLE `{$this->table}` ADD COLUMN `auth_provider` VARCHAR(30) NOT NULL DEFAULT 'local' AFTER `avatar`");
            }
        } catch (\Throwable $e) {
            log_message('error', 'UsersregistrationsModel ensureGoogleColumns error: ' . $e->getMessage());
        }
    }

    /**
     * Find an existing user by google_id or email, or create a new user account.
     */
    public function findOrCreateGoogleUser(array $googleProfile): ?array
    {
        $googleId = trim((string) ($googleProfile['sub'] ?? $googleProfile['id'] ?? ''));
        $email    = strtolower(trim((string) ($googleProfile['email'] ?? '')));
        $name     = trim((string) ($googleProfile['name'] ?? ''));
        $avatar   = trim((string) ($googleProfile['picture'] ?? ''));

        if ($email === '' || $googleId === '') {
            return null;
        }

        if ($name === '') {
            $name = strstr($email, '@', true) ?: 'Google User';
        }

        $user = $this->groupStart()
            ->where('google_id', $googleId)
            ->orWhere('email', $email)
            ->groupEnd()
            ->first();

        if ($user) {
            $updates = [
                'updated_at' => date('Y-m-d H:i:s'),
            ];
            if (empty($user['google_id'])) {
                $updates['google_id'] = $googleId;
            }
            if ($avatar !== '' && empty($user['avatar'])) {
                $updates['avatar'] = $avatar;
            }
            if (empty($user['name'])) {
                $updates['name'] = $name;
            }
            $this->update($user['id'], $updates);
            return $this->find($user['id']);
        }

        $newData = [
            'name'          => $name,
            'email'         => $email,
            'phone'         => '',
            'password'      => password_hash(bin2hex(random_bytes(16)), PASSWORD_DEFAULT),
            'google_id'     => $googleId,
            'avatar'        => $avatar !== '' ? $avatar : null,
            'auth_provider' => 'google',
            'is_active'     => 1,
            'status'        => 1,
            'created_at'    => date('Y-m-d H:i:s'),
            'updated_at'    => date('Y-m-d H:i:s'),
        ];

        if ($this->insert($newData)) {
            return $this->find($this->insertID());
        }

        return null;
    }

    public function getUsers($search = null, $filter = null, $branch = null)
    {
        $builder = $this->db->table($this->table);
        $builder->select('id,name,email,phone,created_at,status');
        if ($search) {
            $builder->groupStart();
            $builder->like('name', $search);
            $builder->orLike('email', $search);
            $builder->orLike('phone', $search);
            $builder->groupEnd();
        }
        if ($filter && $filter != 'all') {
            $builder->where('is_active', $filter);
        }
        if ($branch && $branch != 'all') {
            $builder->where('branch_id', $branch);
        }
        return $builder->get()->getResultArray();
    }
}
