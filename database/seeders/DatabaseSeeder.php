<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Customer;
use App\Models\Order;
use App\Models\ProductionLog;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $c1 = Customer::create(['name' => 'Bpk. Budi Santoso', 'phone' => '081234567890', 'address' => 'Jl. Merdeka No. 12, Selokaton']);
        $c2 = Customer::create(['name' => 'CV. Maju Jaya', 'phone' => '085678901234', 'address' => 'Jl. Raya Solo - Purwodadi KM. 8']);
        $c3 = Customer::create(['name' => 'Ibu Siti Aminah', 'phone' => '081987654321', 'address' => 'Dusun Krajan RT 01/02']);

        $o1 = Order::create([
            'order_number' => 'PSN-001',
            'customer_id' => $c1->id,
            'product_type' => 'Banner / Spanduk',
            'quantity' => 2,
            'total_price' => 150000,
            'status' => 'printing',
            'payment_status' => 'down_payment',
            'deadline' => now()->addDays(2),
            'notes' => 'Cetak outdoor flex China 280gsm, finishing selongsong atas bawah.'
        ]);

        $o2 = Order::create([
            'order_number' => 'PSN-002',
            'customer_id' => $c2->id,
            'product_type' => 'Brosur A4',
            'quantity' => 500,
            'total_price' => 750000,
            'status' => 'design',
            'payment_status' => 'paid',
            'deadline' => now()->addDays(4),
            'notes' => 'Art Paper 150g, cetak 2 sisi full color, lipat 3.'
        ]);

        $o3 = Order::create([
            'order_number' => 'PSN-003',
            'customer_id' => $c3->id,
            'product_type' => 'Stiker Vinyl',
            'quantity' => 100,
            'total_price' => 120000,
            'status' => 'completed',
            'payment_status' => 'paid',
            'deadline' => now()->subDays(1),
            'notes' => 'Die cut kiss cut bentuk lingkaran diameter 5cm.'
        ]);

        ProductionLog::create([
            'order_id' => $o1->id,
            'stage' => 'design',
            'operator_name' => 'Rian (Designer)',
            'description' => 'Desain spanduk disetujui klien via WhatsApp.'
        ]);

        ProductionLog::create([
            'order_id' => $o1->id,
            'stage' => 'printing',
            'operator_name' => 'Joko (Operator Cetak)',
            'description' => 'Proses cetak mesin outdoor sedang berjalan.'
        ]);

        ProductionLog::create([
            'order_id' => $o2->id,
            'stage' => 'design',
            'operator_name' => 'Rian (Designer)',
            'description' => 'Draft layout brosur sedang dikerjakan.'
        ]);

        ProductionLog::create([
            'order_id' => $o3->id,
            'stage' => 'completed',
            'operator_name' => 'Ani (Kasir/Finishing)',
            'description' => 'Pesanan sudah diambil dan dilunasi.'
        ]);
    }
}
