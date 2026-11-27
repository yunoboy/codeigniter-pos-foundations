<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * sales: one row per recorded sale.
 * product_id -> products.id   (required)
 * customer_id -> customers.id (optional, walk-in customers have NULL)
 * sold_by -> users.id         (the staff member who recorded the sale)
 */
class CreateSalesTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'          => ['type' => 'INT', 'auto_increment' => true],
            'product_id'  => ['type' => 'INT'],
            'customer_id' => ['type' => 'INT', 'null' => true],
            'sold_by'     => ['type' => 'INT'],
            'quantity'    => ['type' => 'INT'],
            'total_price' => ['type' => 'DECIMAL', 'constraint' => '10,2'],
            'created_at'  => ['type' => 'DATETIME'],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addForeignKey('product_id', 'products', 'id');
        $this->forge->addForeignKey('customer_id', 'customers', 'id');
        $this->forge->addForeignKey('sold_by', 'users', 'id');
        $this->forge->createTable('sales', true, ['ENGINE' => 'InnoDB']);
    }

    public function down()
    {
        $this->forge->dropTable('sales', true);
    }
}
