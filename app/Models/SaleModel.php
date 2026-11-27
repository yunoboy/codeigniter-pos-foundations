<?php

namespace App\Models;

use App\Exceptions\SaleRejectedException;
use CodeIgniter\Model;

class SaleModel extends Model
{
    protected $table = 'sales';
    protected $primaryKey = 'id';
    protected $returnType = 'array';

    protected $allowedFields = [
        'product_id',
        'customer_id',
        'sold_by',
        'quantity',
        'total_price',
        'created_at',
    ];

    protected $useTimestamps = false;

    /**
     * Records one sale and lowers the product's stock in a single transaction.
     *
     * The stock is lowered with one UPDATE that only succeeds when enough stock is left
     * (stock_quantity >= quantity). This means two cashiers selling the last item at the
     * same time cannot push the stock below zero.
     *
     * @throws SaleRejectedException when the quantity is more than the stock left
     */
    public function record(int $productId, ?int $customerId, int $soldBy, int $quantity): int
    {
        $db = $this->db;
        $db->transBegin();

        try {
            $product = $db->table('products')
                ->where('id', $productId)
                ->where('archived_at', null)
                ->get()
                ->getRowArray();

            if ($product === null) {
                throw new SaleRejectedException('This product is no longer available.');
            }

            $db->query(
                'UPDATE products SET stock_quantity = stock_quantity - ? '
                . 'WHERE id = ? AND archived_at IS NULL AND stock_quantity >= ?',
                [$quantity, $productId, $quantity]
            );

            if ($db->affectedRows() !== 1) {
                throw new SaleRejectedException(sprintf(
                    'Not enough stock for %s. You asked for %d, but only %d %s left.',
                    $product['name'],
                    $quantity,
                    (int) $product['stock_quantity'],
                    (int) $product['stock_quantity'] === 1 ? 'is' : 'are'
                ));
            }

            $this->insert([
                'product_id'  => $productId,
                'customer_id' => $customerId,
                'sold_by'     => $soldBy,
                'quantity'    => $quantity,
                'total_price' => number_format((float) $product['price'] * $quantity, 2, '.', ''),
                'created_at'  => date('Y-m-d H:i:s'),
            ]);
            $saleId = (int) $this->getInsertID();

            $db->transCommit();

            return $saleId;
        } catch (\Throwable $e) {
            $db->transRollback();

            throw $e;
        }
    }

    /**
     * Sales history with the product, customer and staff names joined in.
     */
    public function history(?int $limit = null): array
    {
        $builder = $this->db->table('sales s')
            ->select('s.id, s.quantity, s.total_price, s.created_at,
                p.name AS product_name, p.price AS unit_price,
                c.full_name AS customer_name,
                u.full_name AS staff_name, u.username AS staff_username')
            ->join('products p', 'p.id = s.product_id')
            ->join('customers c', 'c.id = s.customer_id', 'left')
            ->join('users u', 'u.id = s.sold_by')
            ->orderBy('s.created_at', 'DESC')
            ->orderBy('s.id', 'DESC');

        if ($limit !== null) {
            $builder->limit($limit);
        }

        return $builder->get()->getResultArray();
    }

    public function totalRevenue(?string $fromDate = null): string
    {
        $builder = $this->db->table('sales')->selectSum('total_price', 'total');

        if ($fromDate !== null) {
            $builder->where('created_at >=', $fromDate);
        }

        return (string) ($builder->get()->getRow()->total ?? '0');
    }
}
