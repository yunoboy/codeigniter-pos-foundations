<?php

namespace App\Models;

use CodeIgniter\Model;

class ProductModel extends Model
{
    protected $table = 'products';
    protected $primaryKey = 'id';
    protected $returnType = 'array';

    protected $allowedFields = [
        'name',
        'price',
        'stock_quantity',
        'image',
        'created_at',
        'archived_at',
    ];

    protected $useTimestamps = false;

    /** Products at or below this stock level are marked "Low stock". */
    public const LOW_STOCK = 5;

    /**
     * Products that can still be sold or edited (not archived).
     */
    public function active(): self
    {
        return $this->where('archived_at', null);
    }

    public function archived(): self
    {
        return $this->where('archived_at IS NOT NULL');
    }

    /**
     * Products that can be chosen on the Record Sale page.
     */
    public function sellable(): array
    {
        return $this->active()
            ->where('stock_quantity >', 0)
            ->orderBy('name', 'ASC')
            ->findAll();
    }

    public function hasSales(int $id): bool
    {
        return $this->db->table('sales')->where('product_id', $id)->countAllResults() > 0;
    }
}
