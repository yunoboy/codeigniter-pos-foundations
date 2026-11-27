<?php

namespace App\Models;

use CodeIgniter\Model;

class CustomerModel extends Model
{
    protected $table = 'customers';
    protected $primaryKey = 'id';
    protected $returnType = 'array';

    protected $allowedFields = [
        'full_name',
        'email',
        'phone',
        'created_at',
    ];

    protected $useTimestamps = false;

    public function salesCount(int $id): int
    {
        return $this->db->table('sales')->where('customer_id', $id)->countAllResults();
    }
}
