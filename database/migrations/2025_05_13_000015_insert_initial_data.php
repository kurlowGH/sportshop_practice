<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Настройки
        DB::table('settings')->insert([
            ['key' => 'phone', 'value' => '+7 (495) 123-45-67', 'created_at' => now(), 'updated_at' => now()],
            ['key' => 'email', 'value' => 'info@sportshop.ru', 'created_at' => now(), 'updated_at' => now()],
            ['key' => 'address', 'value' => 'г. Москва, ул. Спортивная, д. 10', 'created_at' => now(), 'updated_at' => now()],
            ['key' => 'map_url', 'value' => 'https://yandex.ru/map', 'created_at' => now(), 'updated_at' => now()],
        ]);

        // Размеры
        DB::table('sizes')->insert([
            ['name' => 'S'], ['name' => 'M'], ['name' => 'L'], ['name' => 'XL']
        ]);

        // Категории
        DB::table('categories')->insert([
            ['name' => 'Футболки', 'slug' => 't-shirts', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Шорты', 'slug' => 'shorts', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Кроссовки', 'slug' => 'sneakers', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Толстовки', 'slug' => 'hoodies', 'created_at' => now(), 'updated_at' => now()],
        ]);

        // Бренды
        DB::table('brands')->insert([
            ['name' => 'Nike', 'slug' => 'nike', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Adidas', 'slug' => 'adidas', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Puma', 'slug' => 'puma', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Reebok', 'slug' => 'reebok', 'created_at' => now(), 'updated_at' => now()],
        ]);

        // Админ
        DB::table('users')->insert([
            'name' => 'Admin',
            'email' => 'admin@admin.com',
            'password' => bcrypt('12345678'),
            'role' => 'admin',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Товары
        DB::table('products')->insert([
            [
                'name' => 'Футболка Nike Dry', 'slug' => 'nike-dry-t-shirt',
                'description' => 'Легкая дышащая футболка для бега.', 'price' => 2990.00, 'old_price' => 3990.00,
                'image' => 'nike-tshirt.jpg', 'category_id' => 1, 'brand_id' => 1, 'stock' => 50,
                'created_at' => now(), 'updated_at' => now()
            ],
            [
                'name' => 'Кроссовки Adidas Ultraboost', 'slug' => 'adidas-ultraboost',
                'description' => 'Максимальная амортизация и комфорт.', 'price' => 15990.00, 'old_price' => 18990.00,
                'image' => 'adidas-ultraboost.jpg', 'category_id' => 3, 'brand_id' => 2, 'stock' => 30,
                'created_at' => now(), 'updated_at' => now()
            ],
            [
                'name' => 'Шорты Puma', 'slug' => 'puma-shorts',
                'description' => 'Удобные шорты для тренировок.', 'price' => 1990.00, 'old_price' => null,
                'image' => 'puma-shorts.jpg', 'category_id' => 2, 'brand_id' => 3, 'stock' => 100,
                'created_at' => now(), 'updated_at' => now()
            ],
            [
                'name' => 'Толстовка Reebok', 'slug' => 'reebok-hoodie',
                'description' => 'Теплая толстовка с капюшоном.', 'price' => 3990.00, 'old_price' => 4990.00,
                'image' => 'reebok-hoodie.jpg', 'category_id' => 4, 'brand_id' => 4, 'stock' => 40,
                'created_at' => now(), 'updated_at' => now()
            ],
        ]);

        // Связь товаров с размерами
        DB::table('product_sizes')->insert([
            ['product_id' => 1, 'size_id' => 2],
            ['product_id' => 1, 'size_id' => 3],
            ['product_id' => 1, 'size_id' => 4],
            ['product_id' => 2, 'size_id' => 2],
            ['product_id' => 2, 'size_id' => 3],
            ['product_id' => 2, 'size_id' => 4],
            ['product_id' => 3, 'size_id' => 1],
            ['product_id' => 3, 'size_id' => 2],
            ['product_id' => 3, 'size_id' => 3],
            ['product_id' => 4, 'size_id' => 2],
            ['product_id' => 4, 'size_id' => 3],
            ['product_id' => 4, 'size_id' => 4],
        ]);
    }

    public function down(): void
    {
        // Откат не нужен
    }
};