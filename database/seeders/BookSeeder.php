<?php

namespace Database\Seeders;

use App\Models\Book;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class BookSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $books = [
            [
                'title' => 'Laskar Pelangi',
                'author' => 'Andrea Hirata',
                'publisher' => 'Bentang Pustaka',
                'year_published' => 2005,
                'stock' => 10,
                'category_id' => 1,
                'cover_image' => 'book/laskar-pelangi.jpeg',
            ],
            [
                'title' => 'Bumi Manusia',
                'author' => 'Pramoedya Ananta Toer',
                'publisher' => 'Lentera Dipantara',
                'year_published' => 1980,
                'stock' => 8,
                'category_id' => 1,
                'cover_image' => 'book/bumi-manusia.jpeg',
            ],
            [
                'title' => 'Negeri 5 Menara',
                'author' => 'Ahmad Fuadi',
                'publisher' => 'Gramedia Pustaka Utama',
                'year_published' => 2009,
                'stock' => 12,
                'category_id' => 1,
                'cover_image' => 'book/negeri-5-menara.jpeg',
            ],
            [
                'title' => 'Dilan 1990',
                'author' => 'Pidi Baiq',
                'publisher' => 'Pastel Books',
                'year_published' => 2014,
                'stock' => 15,
                'category_id' => 2,
                'cover_image' => 'book/dilan-1990.jpeg',
            ],
            [
                'title' => 'Pulang',
                'author' => 'Leila S. Chudori',
                'publisher' => 'Kepustakaan Populer Gramedia',
                'year_published' => 2012,
                'stock' => 7,
                'category_id' => 2,
                'cover_image' => 'book/pulang.jpeg',
            ],
            [
                'title' => 'Filosofi Teras',
                'author' => 'Henry Manampiring',
                'publisher' => 'Kompas',
                'year_published' => 2018,
                'stock' => 20,
                'category_id' => 3,
                'cover_image' => 'book/filosofi-teras.jpeg',
            ],
            [
                'title' => 'Rich Dad Poor Dad',
                'author' => 'Robert T. Kiyosaki',
                'publisher' => 'Warner Books',
                'year_published' => 1997,
                'stock' => 14,
                'category_id' => 3,
                'cover_image' => 'book/rich-dad-poor-dad.jpeg',
            ],
            [
                'title' => 'Atomic Habits',
                'author' => 'James Clear',
                'publisher' => 'Avery',
                'year_published' => 2018,
                'stock' => 18,
                'category_id' => 3,
                'cover_image' => 'book/atomic-habits.jpeg',
            ],
            [
                'title' => 'Harry Potter and the Philosopher\'s Stone',
                'author' => 'J.K. Rowling',
                'publisher' => 'Bloomsbury',
                'year_published' => 1997,
                'stock' => 10,
                'category_id' => 4,
                'cover_image' => 'book/harry-potter-1.jpeg',
            ],
            [
                'title' => 'The Hobbit',
                'author' => 'J.R.R. Tolkien',
                'publisher' => 'George Allen & Unwin',
                'year_published' => 1937,
                'stock' => 9,
                'category_id' => 4,
                'cover_image' => 'book/the-hobbit.jpeg',
            ],
        ];

        foreach ($books as $book) {
            Book::create($book);
        }
    }
}
