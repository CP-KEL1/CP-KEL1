<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Menu;
use Illuminate\Database\Seeder;

class MenuCatalogSeeder extends Seeder
{
    public function run(): void
    {
        $categoryNames = ['Makanan', 'Minuman', 'Camilan'];
        $categories = [];

        foreach ($categoryNames as $name) {
            $categories[$name] = Category::firstOrCreate(['name' => $name]);
        }

        $menus = [
            // ================= MAKANAN (25 item) =================
            [
                'category' => 'Makanan',
                'name' => 'Ayam Gulai Kentang',
                'price' => 17000,
                'description' => 'Ayam gulai bumbu rempah khas dengan potongan kentang lembut.',
                'variants' => ['Tidak Pedas', 'Sedang', 'Pedas'],
            ],
            [
                'category' => 'Makanan',
                'name' => 'Ayam Rendang Kentang',
                'price' => 17000,
                'description' => 'Ayam rendang kaya rempah dengan kentang gurih.',
                'variants' => ['Tidak Pedas', 'Sedang', 'Pedas'],
            ],
            [
                'category' => 'Makanan',
                'name' => 'Ayam Goreng Rempah',
                'price' => 16000,
                'description' => 'Ayam goreng renyah berbumbu rempah khas Kedai Karo.',
                'variants' => ['Sambal Biasa', 'Sambal Pedas', 'Tanpa Sambal'],
            ],
            [
                'category' => 'Makanan',
                'name' => 'Ayam Rica Rica',
                'price' => 16000,
                'description' => 'Ayam bumbu rica-rica pedas segar dan aromatik.',
                'variants' => ['Sedang', 'Pedas', 'Extra Pedas'],
            ],
            [
                'category' => 'Makanan',
                'name' => 'Arsik Ikan Mas',
                'price' => 18000,
                'description' => 'Arsik ikan mas khas dengan bumbu kuning andaliman autentik.',
                'variants' => ['Tidak Pedas', 'Sedang', 'Pedas'],
            ],
            [
                'category' => 'Makanan',
                'name' => 'Arsik Ikan Nila',
                'price' => 17000,
                'description' => 'Arsik ikan nila berbumbu rempah khas yang meresap.',
                'variants' => ['Tidak Pedas', 'Sedang', 'Pedas'],
            ],
            [
                'category' => 'Makanan',
                'name' => 'Ikan Tongkol Gulai',
                'price' => 16000,
                'description' => 'Ikan tongkol masak kuah gulai santan rempah gurih.',
                'variants' => ['Tidak Pedas', 'Sedang', 'Pedas'],
            ],
            [
                'category' => 'Makanan',
                'name' => 'Ikan Nila Sambal',
                'price' => 15000,
                'description' => 'Ikan nila goreng garing dengan baluran sambal khas.',
                'variants' => ['Sambal Sedang', 'Sambal Pedas', 'Sambal Pisah'],
            ],
            [
                'category' => 'Makanan',
                'name' => 'Ikan Kembung Sambal',
                'price' => 15000,
                'description' => 'Ikan kembung goreng gurih disajikan dengan sambal segar.',
                'variants' => ['Sambal Sedang', 'Sambal Pedas', 'Sambal Pisah'],
            ],
            [
                'category' => 'Makanan',
                'name' => 'Nasi Teri Kacang',
                'price' => 12000,
                'description' => 'Nasi hangat dengan lauk teri kacang balado renyah.',
                'variants' => ['Tidak Pedas', 'Sedang', 'Pedas'],
            ],
            [
                'category' => 'Makanan',
                'name' => 'Nasi Telur',
                'price' => 11000,
                'description' => 'Menu hemat nasi hangat dengan pilihan telur dan sambal.',
                'variants' => ['Telur Dadar', 'Telur Ceplok', 'Sambal Pisah'],
            ],
            [
                'category' => 'Makanan',
                'name' => 'Bihun Goreng / Kuah',
                'price' => 16000,
                'description' => 'Bihun lezat bumbu gurih, tersedia pilihan goreng atau kuah.',
                'variants' => ['Goreng', 'Kuah', 'Tidak Pedas', 'Pedas'],
            ],
            [
                'category' => 'Makanan',
                'name' => 'Bihun Mix Kwetiau',
                'price' => 16000,
                'description' => 'Perpaduan bihun dan kwetiau berbumbu gurih khas Kedai Karo.',
                'variants' => ['Goreng', 'Kuah', 'Tidak Pedas', 'Pedas'],
            ],
            [
                'category' => 'Makanan',
                'name' => 'Kwetiau Goreng / Kuah',
                'price' => 16000,
                'description' => 'Kwetiau kenyal bumbu rempah, bisa dipilih goreng atau kuah.',
                'variants' => ['Goreng', 'Kuah', 'Tidak Pedas', 'Pedas'],
            ],
            [
                'category' => 'Makanan',
                'name' => 'Kwetiau Mix Indomie',
                'price' => 17000,
                'description' => 'Kombinasi mengenyangkan kwetiau dan Indomie bumbu spesial.',
                'variants' => ['Goreng', 'Kuah', 'Tidak Pedas', 'Pedas'],
            ],
            [
                'category' => 'Makanan',
                'name' => 'Mie Gomak Goreng',
                'price' => 17000,
                'description' => 'Mie lidi khas Medan goreng dengan aroma rempah dan andaliman.',
                'variants' => ['Tidak Pedas', 'Sedang', 'Pedas'],
            ],
            [
                'category' => 'Makanan',
                'name' => 'Mie Gomak Kuah',
                'price' => 16000,
                'description' => 'Mie lidi khas Medan dengan kuah rempah santan gurih.',
                'variants' => ['Tidak Pedas', 'Sedang', 'Pedas'],
            ],
            [
                'category' => 'Makanan',
                'name' => 'Indomie Goreng / Kuah',
                'price' => 11000,
                'description' => 'Indomie hangat racikan kedai, tersedia pilihan goreng atau kuah.',
                'variants' => ['Goreng', 'Kuah', 'Tidak Pedas', 'Pedas'],
            ],
            [
                'category' => 'Makanan',
                'name' => 'Magelangan',
                'price' => 16000,
                'description' => 'Perpaduan nasi goreng dan mie goreng bumbu gurih mantap.',
                'variants' => ['Tidak Pedas', 'Sedang', 'Pedas'],
            ],
            [
                'category' => 'Makanan',
                'name' => 'Nasi Goreng',
                'price' => 15000,
                'description' => 'Nasi goreng gurih aromatik ala Kedai Karo.',
                'variants' => ['Tidak Pedas', 'Sedang', 'Pedas'],
            ],
            [
                'category' => 'Makanan',
                'name' => 'Soto Medan',
                'price' => 17000,
                'description' => 'Soto Medan kuah santan kuning kaya rempah dengan suwiran ayam dan telur.',
                'variants' => ['Dengan Nasi', 'Pisah Nasi', 'Sambal Pisah'],
            ],
            [
                'category' => 'Makanan',
                'name' => 'Lontong Medan',
                'price' => 17000,
                'description' => 'Lontong sayur khas Medan lengkap dengan lauk dan sambal gurih.',
                'variants' => ['Tidak Pedas', 'Sedang', 'Pedas'],
            ],
            [
                'category' => 'Makanan',
                'name' => 'Telur Dadar',
                'price' => 3000,
                'description' => 'Lauk tambahan telur dadar goreng gurih.',
                'variants' => ['Biasa', 'Iris Cabai'],
            ],
            [
                'category' => 'Makanan',
                'name' => 'Nasi Putih',
                'price' => 3000,
                'description' => 'Tambahan satu porsi nasi putih hangat pulen.',
                'variants' => ['Porsi Biasa'],
            ],
            [
                'category' => 'Makanan',
                'name' => 'Telur Setengah Masak',
                'price' => 9000,
                'description' => 'Telur setengah matang hangat, nikmat dengan lada dan kecap asin.',
                'variants' => ['Dengan Lada & Kecap', 'Polos'],
            ],

            // ================= CAMILAN (3 item) =================
            [
                'category' => 'Camilan',
                'name' => 'Roti Bakar Srikaya',
                'price' => 10000,
                'description' => 'Roti bakar hangat dengan olesan selai srikaya manis legit.',
                'variants' => ['Original Srikaya', 'Srikaya Mentega'],
            ],
            [
                'category' => 'Camilan',
                'name' => 'Es Cream Roti',
                'price' => 7000,
                'description' => 'Camilan manis es krim lembut berpadu roti empuk segar.',
                'variants' => ['Original'],
            ],
            [
                'category' => 'Camilan',
                'name' => 'Kentang Goreng',
                'price' => 12000,
                'description' => 'Kentang goreng renyah gurih cocok untuk teman nongkrong.',
                'variants' => ['Original', 'Saus Sambal', 'Saus Tomat & Mayo'],
            ],

            // ================= MINUMAN (28 item) =================
            [
                'category' => 'Minuman',
                'name' => 'Teh Susu Pendek',
                'price' => 10000,
                'description' => 'Teh susu kental manis racikan khas Kedai Karo porsi pendek.',
                'variants' => ['Panas', 'Hangat'],
            ],
            [
                'category' => 'Minuman',
                'name' => 'Teh Susu Panjang',
                'price' => 13000,
                'description' => 'Teh susu kental manis racikan khas Kedai Karo porsi panjang.',
                'variants' => ['Panas', 'Hangat'],
            ],
            [
                'category' => 'Minuman',
                'name' => 'Teh Telur (S)',
                'price' => 12000,
                'description' => 'Teh telur hangat berbusa penambah stamina ukuran S.',
                'variants' => ['Panas', 'Tambahan Jeruk Nipis'],
            ],
            [
                'category' => 'Minuman',
                'name' => 'Teh Telur (L)',
                'price' => 13000,
                'description' => 'Teh telur hangat berbusa penambah stamina ukuran L.',
                'variants' => ['Panas', 'Tambahan Jeruk Nipis'],
            ],
            [
                'category' => 'Minuman',
                'name' => 'Teh Susu Telur (S)',
                'price' => 13000,
                'description' => 'TST khas Medan perpaduan teh, susu, dan telur ukuran S.',
                'variants' => ['Panas', 'Tambahan Jeruk Nipis'],
            ],
            [
                'category' => 'Minuman',
                'name' => 'Teh Susu Telur (L)',
                'price' => 14000,
                'description' => 'TST khas Medan perpaduan teh, susu, dan telur ukuran L.',
                'variants' => ['Panas', 'Tambahan Jeruk Nipis'],
            ],
            [
                'category' => 'Minuman',
                'name' => 'Teh Susu Dingin',
                'price' => 14000,
                'description' => 'Teh susu creamy segar disajikan dingin dengan es.',
                'variants' => ['Es Normal', 'Sedikit Es', 'Kurang Manis'],
            ],
            [
                'category' => 'Minuman',
                'name' => 'Bandrek / Jahe Susu',
                'price' => 12000,
                'description' => 'Minuman rempah jahe hangat berpadu susu kental manis.',
                'variants' => ['Bandrek', 'Jahe Susu'],
            ],
            [
                'category' => 'Minuman',
                'name' => 'Teh Tarik',
                'price' => 13000,
                'description' => 'Teh tarik lembut berbuih manis gurih khas kedai.',
                'variants' => ['Panas', 'Es'],
            ],
            [
                'category' => 'Minuman',
                'name' => 'Kopi Hitam Panas',
                'price' => 8000,
                'description' => 'Seduhan kopi hitam pekat harum disajikan panas.',
                'variants' => ['Manis Normal', 'Sedikit Gula', 'Tanpa Gula'],
            ],
            [
                'category' => 'Minuman',
                'name' => 'Kopi Hitam Es',
                'price' => 10000,
                'description' => 'Kopi hitam pekat menyegarkan disajikan dingin dengan es.',
                'variants' => ['Manis Normal', 'Sedikit Gula', 'Tanpa Gula'],
            ],
            [
                'category' => 'Minuman',
                'name' => 'Kopi Susu (S)',
                'price' => 14000,
                'description' => 'Perpaduan kopi mantap dan susu creamy ukuran S.',
                'variants' => ['Panas', 'Es'],
            ],
            [
                'category' => 'Minuman',
                'name' => 'Kopi Susu (L)',
                'price' => 15000,
                'description' => 'Perpaduan kopi mantap dan susu creamy ukuran L.',
                'variants' => ['Panas', 'Es'],
            ],
            [
                'category' => 'Minuman',
                'name' => 'Kopi Susu Telur',
                'price' => 16000,
                'description' => 'Racikan hangat kopi, susu, dan telur yang kaya energi.',
                'variants' => ['Panas', 'Hangat'],
            ],
            [
                'category' => 'Minuman',
                'name' => 'Teh Manis Panas',
                'price' => 3000,
                'description' => 'Teh manis hangat klasik teman makan.',
                'variants' => ['Manis Normal', 'Kurang Manis'],
            ],
            [
                'category' => 'Minuman',
                'name' => 'Teh Manis Es',
                'price' => 4000,
                'description' => 'Es teh manis segar penghilang dahaga.',
                'variants' => ['Es Normal', 'Sedikit Es', 'Kurang Manis'],
            ],
            [
                'category' => 'Minuman',
                'name' => 'Teh Manis Rempah',
                'price' => 8000,
                'description' => 'Teh manis hangat dengan infusi rempah pilihan.',
                'variants' => ['Panas', 'Hangat'],
            ],
            [
                'category' => 'Minuman',
                'name' => 'Teh Pahit',
                'price' => 2000,
                'description' => 'Teh tawar tanpa gula, tersedia panas atau es.',
                'variants' => ['Panas', 'Es'],
            ],
            [
                'category' => 'Minuman',
                'name' => 'Lemon Tea Panas',
                'price' => 10000,
                'description' => 'Teh lemon hangat dengan cita rasa asam manis menyegarkan.',
                'variants' => ['Manis Normal', 'Kurang Manis'],
            ],
            [
                'category' => 'Minuman',
                'name' => 'Lemon Tea Es',
                'price' => 12000,
                'description' => 'Es teh lemon dingin asam manis segar.',
                'variants' => ['Es Normal', 'Sedikit Es'],
            ],
            [
                'category' => 'Minuman',
                'name' => 'Jeruk',
                'price' => 4000,
                'description' => 'Minuman jeruk segar, tersedia panas atau es.',
                'variants' => ['Panas', 'Es'],
            ],
            [
                'category' => 'Minuman',
                'name' => 'Minuman Sachet Panas',
                'price' => 4000,
                'description' => 'Aneka minuman sachet favorit disajikan panas.',
                'variants' => ['Kopi Sachet', 'Cokelat / Milo', 'Nutrisari / Lainnya'],
            ],
            [
                'category' => 'Minuman',
                'name' => 'Minuman Sachet Es',
                'price' => 5000,
                'description' => 'Aneka minuman sachet favorit disajikan dingin dengan es.',
                'variants' => ['Kopi Sachet', 'Cokelat / Milo', 'Nutrisari / Lainnya'],
            ],
            [
                'category' => 'Minuman',
                'name' => 'Sachet + Susu',
                'price' => 7000,
                'description' => 'Minuman sachet pilihan ditambah susu kental manis.',
                'variants' => ['Panas', 'Es'],
            ],
            [
                'category' => 'Minuman',
                'name' => 'Susu Putih (S)',
                'price' => 5000,
                'description' => 'Susu putih hangat manis ukuran S.',
                'variants' => ['Panas', 'Hangat'],
            ],
            [
                'category' => 'Minuman',
                'name' => 'Susu Putih (L)',
                'price' => 6000,
                'description' => 'Susu putih hangat manis ukuran L.',
                'variants' => ['Panas', 'Hangat'],
            ],
            [
                'category' => 'Minuman',
                'name' => 'Susu Putih Es',
                'price' => 7000,
                'description' => 'Susu putih manis segar disajikan dingin dengan es.',
                'variants' => ['Es Normal', 'Sedikit Es'],
            ],
            [
                'category' => 'Minuman',
                'name' => 'Air Es',
                'price' => 1500,
                'description' => 'Air dingin segar dengan es batu.',
                'variants' => ['Es Normal', 'Air Mineral Biasa'],
            ],
        ];

        foreach ($menus as $item) {
            Menu::updateOrCreate(
                ['name' => $item['name']],
                [
                    'category_id' => $categories[$item['category']]->id,
                    'description' => $item['description'],
                    'variants' => $item['variants'],
                    'price' => $item['price'],
                    'stock' => 120,
                    'availability_status' => 'Tersedia',
                ]
            );
        }

        $this->command?->info('MenuCatalogSeeder selesai: ' . count($categoryNames) . ' kategori, ' . count($menus) . ' menu.');
    }
}
