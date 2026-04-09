<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class ArticleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
{
    $articles = [
        ['title' => 'Mengenal Laravel 11', 'content' => 'Laravel 11 hadir dengan banyak fitur baru...', 'author' => 'Budi', 'category_id' => 1],
        ['title' => 'Tips Bisnis Online', 'content' => 'Memulai bisnis online tidak harus modal besar...', 'author' => 'Sari', 'category_id' => 2],
        ['title' => 'Hidup Sehat Setiap Hari', 'content' => 'Kesehatan adalah investasi terbaik...', 'author' => 'Andi', 'category_id' => 3],
        ['title' => 'Belajar Coding dari Nol', 'content' => 'Coding bisa dipelajari siapa saja...', 'author' => 'Dina', 'category_id' => 4],
        ['title' => 'Rekomendasi Film 2026', 'content' => 'Film-film terbaik yang wajib ditonton...', 'author' => 'Riko', 'category_id' => 5],
    ];

    foreach ($articles as $article) {
        \App\Models\Article::create($article);
    }
}
}
