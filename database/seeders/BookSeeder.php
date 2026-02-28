<?php

namespace Database\Seeders;

use App\Models\Book;
use Illuminate\Database\Seeder;

class BookSeeder extends Seeder
{
    public function run(): void
    {
        Book::create([
            'title' => 'Bumi',
            'author' => 'Tere Liye',
            'publisher' => 'Penerbit Gramedia',
            'publication_year' => 2014,
            'total_copies' => 5,
            'available_copies' => 3,
            'language' => 'Indonesia',
            'pages' => 384,
            'format' => 'Buku Fisik',
            'category_id' => null,
        ]);

        Book::create([
            'title' => 'Laskar Pelangi',
            'author' => 'Andrea Hirata',
            'publisher' => 'Penerbit Bentang Pustaka',
            'publication_year' => 2005,
            'total_copies' => 4,
            'available_copies' => 2,
            'language' => 'Indonesia',
            'pages' => 533,
            'format' => 'Buku Fisik',
            'category_id' => null,
        ]);

        Book::create([
            'title' => 'Negeri 5 Menara',
            'author' => 'Ahmad Fuadi',
            'publisher' => 'Penerbit Gramedia',
            'publication_year' => 2009,
            'total_copies' => 6,
            'available_copies' => 4,
            'language' => 'Indonesia',
            'pages' => 512,
            'format' => 'Buku Fisik',
            'category_id' => null,
        ]);

        Book::create([
            'title' => 'Ayah',
            'author' => 'Guus dur',
            'publisher' => 'Penerbit Kompas',
            'publication_year' => 2015,
            'total_copies' => 3,
            'available_copies' => 1,
            'language' => 'Indonesia',
            'pages' => 456,
            'format' => 'Buku Fisik',
            'category_id' => null,
        ]);

        Book::create([
            'title' => 'Pulang',
            'author' => 'Leila S. Chudori',
            'publisher' => 'Penerbit KPG (Kepustakaan Populer Gramedia)',
            'publication_year' => 2012,
            'total_copies' => 3,
            'available_copies' => 2,
            'language' => 'Indonesia',
            'pages' => 400,
            'format' => 'Buku Fisik',
            'category_id' => null,
        ]);
    }
}
