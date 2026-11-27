<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

/**
 * Fills an empty database with sample data.
 * Run once after the migrations:  php spark db:seed DatabaseSeeder
 *
 * Every sample staff account uses the password: password
 */
class DatabaseSeeder extends Seeder
{
    public function run()
    {
        $now = date('Y-m-d H:i:s');
        $hash = password_hash('password', PASSWORD_DEFAULT);

        $this->db->table('users')->insertBatch([
            ['username' => 'admin',  'full_name' => 'System Administrator', 'password' => $hash, 'avatar' => null, 'created_at' => '2026-09-01 09:00:00'],
            ['username' => 'maria',  'full_name' => 'Maria Santos',         'password' => $hash, 'avatar' => null, 'created_at' => '2026-09-02 09:00:00'],
            ['username' => 'juan',   'full_name' => 'Juan Dela Cruz',       'password' => $hash, 'avatar' => null, 'created_at' => '2026-09-03 09:00:00'],
            ['username' => 'angela', 'full_name' => 'Angela Reyes',         'password' => $hash, 'avatar' => null, 'created_at' => '2026-09-04 09:00:00'],
        ]);

        $this->db->table('customers')->insertBatch([
            ['full_name' => 'Carlo Mendoza',  'email' => 'carlo@example.com',  'phone' => '09201234567', 'created_at' => '2026-09-05 10:00:00'],
            ['full_name' => 'Sofia Garcia',   'email' => 'sofia@example.com',  'phone' => '09211234567', 'created_at' => '2026-09-06 10:00:00'],
            ['full_name' => 'Paolo Ramos',    'email' => 'paolo@example.com',  'phone' => '09221234567', 'created_at' => '2026-09-07 10:00:00'],
            ['full_name' => 'Bea Villanueva', 'email' => 'bea@example.com',    'phone' => '09231234567', 'created_at' => '2026-09-08 10:00:00'],
            ['full_name' => 'Miguel Torres',  'email' => 'miguel@example.com', 'phone' => null,          'created_at' => '2026-09-09 10:00:00'],
        ]);

        $this->db->table('products')->insertBatch([
            ['name' => 'Bottled Water 500ml', 'price' => '20.00',  'stock_quantity' => 120, 'image' => null, 'created_at' => $now],
            ['name' => 'Instant Noodles',     'price' => '18.50',  'stock_quantity' => 80,  'image' => null, 'created_at' => $now],
            ['name' => 'Canned Sardines',     'price' => '25.00',  'stock_quantity' => 45,  'image' => null, 'created_at' => $now],
            ['name' => 'Coffee 3-in-1 (10s)', 'price' => '95.00',  'stock_quantity' => 30,  'image' => null, 'created_at' => $now],
            ['name' => 'Rice 5kg',            'price' => '285.00', 'stock_quantity' => 12,  'image' => null, 'created_at' => $now],
            ['name' => 'Cooking Oil 1L',      'price' => '110.00', 'stock_quantity' => 4,   'image' => null, 'created_at' => $now],
            ['name' => 'Laundry Soap Bar',    'price' => '28.00',  'stock_quantity' => 3,   'image' => null, 'created_at' => $now],
        ]);

        // Sample sales. Stock above is already the amount left AFTER these sales.
        $this->db->table('sales')->insertBatch([
            ['product_id' => 1, 'customer_id' => 1,    'sold_by' => 2, 'quantity' => 6, 'total_price' => '120.00', 'created_at' => '2026-11-20 09:15:00'],
            ['product_id' => 4, 'customer_id' => 2,    'sold_by' => 2, 'quantity' => 2, 'total_price' => '190.00', 'created_at' => '2026-11-21 13:40:00'],
            ['product_id' => 2, 'customer_id' => null, 'sold_by' => 3, 'quantity' => 5, 'total_price' => '92.50',  'created_at' => '2026-11-23 17:05:00'],
            ['product_id' => 5, 'customer_id' => 1,    'sold_by' => 1, 'quantity' => 1, 'total_price' => '285.00', 'created_at' => '2026-11-25 10:30:00'],
        ]);
    }
}
