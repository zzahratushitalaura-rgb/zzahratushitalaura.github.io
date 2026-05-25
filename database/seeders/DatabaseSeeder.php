<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Borrowing;
use App\Models\Category;
use App\Models\Review;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        $admin = User::updateOrCreate(
            ['email' => 'admin@gmail.com'],
            ['name' => 'Admin Pustaka', 'username' => 'admin', 'password' => Hash::make('password'), 'role' => 'admin', 'phone' => '081200000001', 'address' => 'Kantor PustakaKita']
        );

        $petugas = User::updateOrCreate(
            ['email' => 'petugas@gmail.com'],
            ['name' => 'Petugas Pustaka', 'username' => 'petugas', 'password' => Hash::make('password'), 'role' => 'petugas', 'phone' => '081200000002', 'address' => 'Meja layanan']
        );

        $user = User::updateOrCreate(
            ['email' => 'user@gmail.com'],
            ['name' => 'Rania Lestari', 'username' => 'rania', 'password' => Hash::make('password'), 'role' => 'user', 'phone' => '081200000003', 'address' => 'Jl. Pendidikan No. 12']
        );

        $categories = collect(['Novel', 'Sains', 'Sejarah', 'Teknologi', 'Bisnis'])->mapWithKeys(function ($name) {
            return [$name => Category::updateOrCreate(
                ['slug' => Str::slug($name)],
                ['name' => $name, 'description' => 'Koleksi buku kategori '.$name]
            )];
        });

        $books = [
            ['Novel', 'Laut Bercerita', 'Leila S. Chudori', 'KPG', 2017, '9786024246945', 8, 'Kisah Biru Laut dan kawan-kawan aktivis yang berjuang di masa penuh tekanan. Novel ini menyorot keberanian, kehilangan, keluarga, dan ingatan yang terus mencari keadilan.'],
            ['Novel', 'Cantik Itu Luka', 'Eka Kurniawan', 'Gramedia', 2002, '9786020312583', 6, 'Perjalanan keluarga Dewi Ayu dibalut realisme magis, sejarah, dan luka sosial. Ceritanya tajam, gelap, sekaligus memikat lewat tokoh-tokoh yang sulit dilupakan.'],
            ['Novel', 'Milea Suara Dari Dilan', 'Pidi Baiq', 'Pastel Books', 2016, '9786020851563', 7, 'Sudut pandang Dilan tentang masa remaja, cinta, dan perpisahan dengan Milea. Buku ini ringan dibaca, hangat, dan penuh kenangan khas masa sekolah.'],
            ['Sains', 'Cosmos', 'Carl Sagan', 'Random House', 1980, '9780345539434', 5, 'Ajakan menjelajah alam semesta, sejarah ilmu pengetahuan, dan posisi manusia di tengah keluasan kosmos. Cocok untuk pembaca yang ingin sains terasa dekat.'],
            ['Sains', 'A Brief History Of Time', 'Stephen Hawking', 'Bantam', 1988, '9780553380163', 4, 'Pembahasan tentang waktu, lubang hitam, asal-usul semesta, dan pertanyaan besar fisika modern. Bahasanya dirancang agar gagasan rumit tetap bisa diikuti pembaca umum.'],
            ['Novel', 'Bandung After Rain', 'Wulan Nur Amalia', 'Media Kita', 2023, '9786230000001', 12, 'Kisah tentang perjalanan hati di Bandung setelah hujan: pertemuan, kehilangan, dan keberanian untuk memulai lagi. Novel ini menghadirkan suasana kota yang hangat, kenangan yang pelan-pelan pulih, serta tokoh yang belajar berdamai dengan masa lalu.'],
            ['Novel', 'Murray Out of Water', 'Taylor Tracy', 'Quill Tree Books', 2023, '9786230000002', 9, 'Murray harus menghadapi dunia yang terasa asing ketika hidupnya berubah dan ia keluar dari zona nyaman. Cerita ini menyentuh tentang keluarga, persahabatan, keberanian, dan cara menemukan tempat sendiri meski semuanya terasa tidak pasti.'],
            ['Novel', 'Matahari', 'Tere Liye', 'Gramedia Pustaka Utama', 2016, '9789792201965', 5, 'Petualangan Raib, Seli, dan Ali berlanjut ke dunia penuh rahasia baru yang lebih berbahaya. Mereka menghadapi kekuatan besar, teka-teki Klan Bintang, dan pilihan sulit yang menguji keberanian serta persahabatan mereka.'],
        ];

        foreach ($books as [$category, $title, $author, $publisher, $year, $isbn, $stock, $description]) {
            $data = [
                'category_id' => $categories[$category]->id,
                'title' => $title,
                'author' => $author,
                'publisher' => $publisher,
                'published_year' => $year,
                'stock' => $stock,
                'description' => $description,
                'status' => $stock > 0 ? 'tersedia' : 'dipinjam',
            ];

            $cover = match ($title) {
                'Bandung After Rain' => 'covers/bandung-after-rain.jpg',
                'Murray Out of Water' => 'covers/murray-out-of-water.jpg',
                'Matahari' => 'covers/matahari-tere-liye.jpg',
                default => null,
            };

            if ($cover) {
                $data['cover'] = $cover;
            }

            Book::updateOrCreate(
                ['isbn' => $isbn],
                $data
            );
        }

        $book = Book::first();
        Borrowing::updateOrCreate(
            ['user_id' => $user->id, 'book_id' => $book->id],
            ['borrowed_at' => now()->subDays(3), 'deadline_at' => now()->addDays(4), 'approved_at' => now()->subDays(3), 'status' => 'dipinjam']
        );

        Review::updateOrCreate(
            ['user_id' => $user->id, 'book_id' => $book->id],
            ['rating' => 5, 'comment' => 'Tampilan koleksi rapi dan bukunya mudah ditemukan.']
        );
    }
}
