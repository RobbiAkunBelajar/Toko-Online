<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Profile;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed data awal untuk sistem mini toko online.
     * (Latihan Praktikum + Tugas Mandiri 2)
     */
    public function run(): void
    {
        // ── User + Profile (One to One) ──────────────────────────────
        $user = User::factory()->create([
            'name'  => 'Test User',
            'email' => 'test@example.com',
        ]);

        $user->profile()->create([
            'phone'     => '08123456789',
            'address'   => 'Jl. Contoh No. 1, Surabaya',
            'birthdate' => '2000-01-01',
        ]);

        // ── Minimal 5 Category ───────────────────────────────────────
        $categoryNames = [
            ['name' => 'Elektronik',   'description' => 'Produk-produk elektronik'],
            ['name' => 'Komputer',     'description' => 'Laptop, PC, dan aksesoris'],
            ['name' => 'Fashion',      'description' => 'Pakaian dan aksesoris'],
            ['name' => 'Makanan',      'description' => 'Makanan dan minuman'],
            ['name' => 'Olahraga',     'description' => 'Perlengkapan olahraga'],
        ];

        $categories = collect($categoryNames)->map(
            fn ($data) => Category::create($data)
        );

        // ── Minimal 10 Tag ───────────────────────────────────────────
        $tagNames = ['promo', 'baru', 'best-seller', 'diskon', 'limited',
                     'import', 'lokal', 'premium', 'murah', 'populer'];

        $tags = collect($tagNames)->map(
            fn ($name) => Tag::create(['name' => $name])
        );

        // ── Minimal 20 Product (tersebar di berbagai kategori) ───────
        for ($i = 1; $i <= 20; $i++) {
            $product = Product::create([
                'category_id' => $categories->random()->id,
                'name'        => 'Produk ' . $i,
                'description' => 'Deskripsi untuk produk ke-' . $i,
                'price'       => rand(50, 9000) * 1000,
                'stock'       => rand(0, 50),
                'is_active'   => (bool) rand(0, 1),
            ]);

            // Hubungkan tiap produk ke 1-3 tag secara random
            $product->tags()->attach(
                $tags->random(rand(1, 3))->pluck('id')->toArray()
            );
        }

        // ── Contoh Order + OrderItem (Tugas Mandiri 1) ───────────────
        $order   = Order::create([
            'user_id'     => $user->id,
            'total_price' => 0,
            'status'      => 'pending',
        ]);

        $total = 0;
        foreach (Product::inRandomOrder()->take(3)->get() as $product) {
            $qty = rand(1, 3);
            $order->items()->create([
                'product_id' => $product->id,
                'quantity'   => $qty,
                'price'      => $product->price,
            ]);
            $total += $product->price * $qty;
        }
        $order->update(['total_price' => $total]);
    }
}
