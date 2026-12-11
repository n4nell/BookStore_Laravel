<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::create([
            'name' => 'Admin',
            'email' => 'admin@bookstore.com',
            'password' => 'password',
            'is_admin' => true,
        ]);

        $novel = Category::create(['name' => 'Novel']);
        $pelajaran = Category::create(['name' => 'Pelajaran']);
        $komik = Category::create(['name' => 'Komik']);

        Book::create(['category_id' => $novel->id, 'title' => 'Laskar Pelangi', 'author' => 'Andrea Hirata', 'price' => 95000, 'stock' => 10]);
        Book::create(['category_id' => $novel->id, 'title' => 'Bumi Manusia', 'author' => 'Pramoedya', 'price' => 89000, 'stock' => 5]);
        Book::create(['category_id' => $pelajaran->id, 'title' => 'Matematika SMA', 'author' => 'Tim Kemdikbud', 'price' => 75000, 'stock' => 20]);
        Book::create(['category_id' => $komik->id, 'title' => 'Doraemon Vol 1', 'author' => 'Fujiko F. Fujio', 'price' => 45000, 'stock' => 15]);
    }
}
