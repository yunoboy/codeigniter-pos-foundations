<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table = 'users';
    protected $primaryKey = 'id';
    protected $returnType = 'array';

    protected $allowedFields = [
        'username',
        'full_name',
        'avatar',
        'password',
        'created_at',
    ];

    protected $useTimestamps = false;

    /**
     * Hash the password automatically whenever one is inserted or updated,
     * so a plain-text password can never be saved by mistake.
     */
    protected $beforeInsert = ['hashPassword'];
    protected $beforeUpdate = ['hashPassword'];

    protected function hashPassword(array $data): array
    {
        if (! empty($data['data']['password'])) {
            $data['data']['password'] = password_hash($data['data']['password'], PASSWORD_DEFAULT);
        } else {
            unset($data['data']['password']);
        }

        return $data;
    }

    public function salesCount(int $id): int
    {
        return $this->db->table('sales')->where('sold_by', $id)->countAllResults();
    }
}
