<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        User::create([
            'name'     => 'Administrator',
            'username' => 'admin',
            'email'    => 'admin@tokobukuprestise.com',
            'phone'    => '081234567890',
            'password' => Hash::make('admin123'),
            'role'     => 'admin',
        ]);

        // Pelanggan demo
        User::create([
            'name'     => 'Budi Santoso',
            'username' => 'budi',
            'email'    => 'budi@email.com',
            'phone'    => '082345678901',
            'address'  => 'Jl. Merdeka No. 10, Cirebon',
            'password' => Hash::make('pelanggan123'),
            'role'     => 'pelanggan',
        ]);

        // Kategori
        $categories = [
            ['name' => 'Novel', 'slug' => 'novel', 'icon' => '📖', 'description' => 'Fiksi dan non-fiksi terbaik'],
            ['name' => 'Pendidikan', 'slug' => 'pendidikan', 'icon' => '🎓', 'description' => 'Buku pelajaran dan referensi'],
            ['name' => 'Bisnis', 'slug' => 'bisnis', 'icon' => '💼', 'description' => 'Kewirausahaan dan manajemen'],
            ['name' => 'Sains & Teknologi', 'slug' => 'sains-teknologi', 'icon' => '🔬', 'description' => 'Ilmu pengetahuan modern'],
            ['name' => 'Anak-anak', 'slug' => 'anak-anak', 'icon' => '🧒', 'description' => 'Buku cerita dan edukasi anak'],
            ['name' => 'Agama', 'slug' => 'agama', 'icon' => '🕌', 'description' => 'Literatur keagamaan'],
        ];

        foreach ($categories as $cat) {
            Category::create($cat);
        }

        // Produk
        $books = [
            ['category_id'=>1,'title'=>'Laskar Pelangi','author'=>'Andrea Hirata','publisher'=>'Bentang Pustaka','year'=>2005,'isbn'=>'9789793062792','pages'=>529,'price'=>85000,'stock'=>50,'description'=>'Kisah inspiratif 10 anak Belitung yang berjuang menggapai mimpi di tengah keterbatasan.'],
            ['category_id'=>1,'title'=>'Bumi Manusia','author'=>'Pramoedya Ananta Toer','publisher'=>'Lentera Dipantara','year'=>1980,'isbn'=>'9789799731234','pages'=>535,'price'=>95000,'stock'=>30,'description'=>'Roman sejarah yang menggambarkan kehidupan di era kolonial Belanda.'],
            ['category_id'=>1,'title'=>'Negeri 5 Menara','author'=>'Ahmad Fuadi','publisher'=>'Gramedia','year'=>2009,'isbn'=>'9789792257267','pages'=>423,'price'=>79000,'stock'=>45,'description'=>'Kisah perjuangan santri di pesantren modern Gontor.'],
            ['category_id'=>1,'title'=>'Saman','author'=>'Ayu Utami','publisher'=>'KPG','year'=>1998,'isbn'=>'9789799103345','pages'=>217,'price'=>65000,'stock'=>20,'description'=>'Novel modern yang memenangkan Sayembara Roman Dewan Kesenian Jakarta.'],
            ['category_id'=>2,'title'=>'Matematika SMA Kelas XII','author'=>'Sukino','publisher'=>'Erlangga','year'=>2022,'isbn'=>'9786234567890','pages'=>320,'price'=>72000,'stock'=>100,'description'=>'Buku matematika kurikulum Merdeka untuk SMA kelas 12.'],
            ['category_id'=>2,'title'=>'Fisika Dasar Jilid 1','author'=>'Halliday & Resnick','publisher'=>'Erlangga','year'=>2021,'isbn'=>'9786234567891','pages'=>480,'price'=>125000,'stock'=>60,'description'=>'Referensi fisika dasar untuk mahasiswa teknik dan sains.'],
            ['category_id'=>3,'title'=>'Rich Dad Poor Dad','author'=>'Robert T. Kiyosaki','publisher'=>'Gramedia','year'=>2020,'isbn'=>'9786020319636','pages'=>272,'price'=>89000,'stock'=>80,'description'=>'Buku keuangan paling berpengaruh sepanjang masa tentang kebebasan finansial.'],
            ['category_id'=>3,'title'=>'Zero to One','author'=>'Peter Thiel','publisher'=>'Gramedia','year'=>2019,'isbn'=>'9786020328775','pages'=>236,'price'=>85000,'stock'=>35,'description'=>'Pelajaran tentang startup dan cara membangun masa depan.'],
            ['category_id'=>4,'title'=>'Sapiens: Riwayat Singkat Umat Manusia','author'=>'Yuval Noah Harari','publisher'=>'KPG','year'=>2017,'isbn'=>'9786027994829','pages'=>513,'price'=>115000,'stock'=>40,'description'=>'Perjalanan spektakuler umat manusia dari Zaman Batu hingga era modern.'],
            ['category_id'=>4,'title'=>'A Brief History of Time','author'=>'Stephen Hawking','publisher'=>'Gramedia','year'=>2018,'isbn'=>'9786020388886','pages'=>232,'price'=>98000,'stock'=>25,'description'=>'Menjelajahi alam semesta dari Big Bang hingga lubang hitam.'],
            ['category_id'=>5,'title'=>'Si Kancil yang Cerdik','author'=>'Tim Gramedia','publisher'=>'Gramedia Kids','year'=>2023,'isbn'=>'9786234001234','pages'=>48,'price'=>35000,'stock'=>120,'description'=>'Kisah fabel klasik Indonesia untuk anak usia 5-8 tahun.'],
            ['category_id'=>5,'title'=>'Doraemon Vol. 1','author'=>'Fujiko F. Fujio','publisher'=>'Elex Media','year'=>2022,'isbn'=>'9786234005678','pages'=>192,'price'=>28000,'stock'=>200,'description'=>'Petualangan Doraemon dan Nobita yang menggemaskan.'],
            ['category_id'=>6,'title'=>'Riyadhus Shalihin','author'=>'Imam Nawawi','publisher'=>'Dar Al-Kutub','year'=>2020,'isbn'=>'9786234009012','pages'=>680,'price'=>145000,'stock'=>55,'description'=>'Kumpulan hadits shahih untuk panduan kehidupan sehari-hari.'],
            ['category_id'=>6,'title'=>'Tafsir Al-Mishbah Vol. 1','author'=>'M. Quraish Shihab','publisher'=>'Lentera Hati','year'=>2021,'isbn'=>'9786234003456','pages'=>750,'price'=>165000,'stock'=>30,'description'=>'Tafsir Al-Quran kontemporer oleh ulama terkemuka Indonesia.'],
        ];

        foreach ($books as $book) {
            $book['slug'] = Str::slug($book['title']) . '-' . rand(100, 999);
            Product::create($book);
        }
    }
}
