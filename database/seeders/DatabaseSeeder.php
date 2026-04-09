<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Xóa dữ liệu cũ (tránh trùng)
        DB::table('products')->delete();
        DB::table('categories')->delete();

        // ===== CATEGORY =====
        DB::table('categories')->insert([
            [
                'id' => 1,
                'name' => 'Điện thoại',
                'description' => 'Các loại smartphone',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 2,
                'name' => 'Laptop',
                'description' => 'Máy tính xách tay',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 3,
                'name' => 'Phụ kiện',
                'description' => 'Phụ kiện công nghệ',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 4,
                'name' => 'Tablet',
                'description' => 'Máy tính bảng',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 5,
                'name' => 'Thiết bị khác',
                'description' => 'Thiết bị điện tử khác',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        // ===== PRODUCT =====
        DB::table('products')->insert([
            [
                'name' => 'iPhone 14',
                'price' => 20000000,
                'quantity' => 10,
                'description' => 'Điện thoại Apple',
                'image' => 'images/default.png',
                'category_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Samsung S23',
                'price' => 18000000,
                'quantity' => 15,
                'description' => 'Điện thoại Samsung',
                'image' => 'images/default.png',
                'category_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Macbook Pro',
                'price' => 35000000,
                'quantity' => 5,
                'description' => 'Laptop Apple',
                'image' => 'images/default.png',
                'category_id' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Dell XPS',
                'price' => 30000000,
                'quantity' => 7,
                'description' => 'Laptop Dell',
                'image' => 'images/default.png',
                'category_id' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Tai nghe Bluetooth',
                'price' => 500000,
                'quantity' => 50,
                'description' => 'Tai nghe không dây',
                'image' => 'images/default.png',
                'category_id' => 3,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Chuột Logitech',
                'price' => 300000,
                'quantity' => 40,
                'description' => 'Chuột máy tính',
                'image' => 'images/default.png',
                'category_id' => 3,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'iPad Pro',
                'price' => 22000000,
                'quantity' => 8,
                'description' => 'Tablet Apple',
                'image' => 'images/default.png',
                'category_id' => 4,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Galaxy Tab',
                'price' => 15000000,
                'quantity' => 12,
                'description' => 'Tablet Samsung',
                'image' => 'images/default.png',
                'category_id' => 4,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Camera Sony',
                'price' => 12000000,
                'quantity' => 6,
                'description' => 'Máy ảnh',
                'image' => 'images/default.png',
                'category_id' => 5,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Loa Bluetooth',
                'price' => 800000,
                'quantity' => 20,
                'description' => 'Loa nghe nhạc',
                'image' => 'images/default.png',
                'category_id' => 5,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}