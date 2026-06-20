<?php

namespace Database\Seeders;

use App\Models\App;
use App\Models\AppVersion;
use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ── Admin user ───────────────────────────────────────────────────────
        User::create([
            'name'     => 'Admin',
            'email'    => env('ADMIN_EMAIL', 'admin@softstore.uz'),
            'password' => bcrypt(env('ADMIN_PASSWORD', 'admin123')),
            'is_admin' => true,
        ]);

        // ── Categories ────────────────────────────────────────────────────────
        $categories = [
            ['name' => 'Brauzerlar',      'icon' => '🌐', 'color' => '#6366f1'],
            ['name' => 'Multimedia',      'icon' => '🎵', 'color' => '#8b5cf6'],
            ['name' => 'Dasturlash',      'icon' => '💻', 'color' => '#3b82f6'],
            ['name' => 'Grafika',         'icon' => '🎨', 'color' => '#ec4899'],
            ['name' => 'Xavfsizlik',      'icon' => '🛡️', 'color' => '#22c55e'],
            ['name' => 'Office',          'icon' => '📄', 'color' => '#f59e0b'],
            ['name' => 'Kommunikatsiya',  'icon' => '💬', 'color' => '#14b8a6'],
            ['name' => "O'yinlar",        'icon' => '🎮', 'color' => '#ef4444'],
            ['name' => 'Foydali',         'icon' => '🔧', 'color' => '#f97316'],
            ['name' => 'Android',         'icon' => '🤖', 'color' => '#3ddc84'],
        ];

        foreach ($categories as $i => $cat) {
            Category::create([
                ...$cat,
                'slug'       => Str::slug($cat['name']),
                'is_active'  => true,
                'sort_order' => $i,
            ]);
        }

        // ── Sample Apps ───────────────────────────────────────────────────────
        $apps = [
            [
                'name'              => 'VLC Media Player',
                'developer'         => 'VideoLAN',
                'short_description' => "Eng mashhur bepul media player. Barcha formatlarni qo'llab-quvvatlaydi.",
                'description'       => "VLC - bu VideoLAN loyihasi tomonidan ishlab chiqilgan bepul va ochiq manbali media player.\n\nU ko'pgina audio va video formatlarni, shu jumladan DVD, Audio CD, VCD va turli xil oqim protokollarini qo'llab-quvvatlaydi.\n\nWindows, macOS, Linux va mobil platformalar uchun mavjud.",
                'category'          => 'Multimedia',
                'platform'          => 'windows',
                'license'           => 'opensource',
                'version'           => '3.0.20',
                'download_count'    => 125400,
                'is_featured'       => true,
                'is_verified'       => true,
            ],
            [
                'name'              => 'VS Code',
                'developer'         => 'Microsoft',
                'short_description' => "Kuchli va yengil kod muharriri. Ko'p tillarda dasturlash uchun.",
                'description'       => "Visual Studio Code - Microsoft tomonidan ishlab chiqilgan bepul, ochiq manbali kod muharriri.\n\nU ko'plab dasturlash tillarini qo'llab-quvvatlaydi va minglab kengaytmalar orqali kengaytirilishi mumkin.\n\nGit integratsiyasi, debugging, va terminal o'rnatilgan.",
                'category'          => 'Dasturlash',
                'platform'          => 'windows',
                'license'           => 'free',
                'version'           => '1.87.0',
                'download_count'    => 98700,
                'is_featured'       => true,
                'is_verified'       => true,
            ],
            [
                'name'              => 'Telegram Desktop',
                'developer'         => 'Telegram LLC',
                'short_description' => 'Tez va xavfsiz messenjer. Kompyuteringizda Telegram ishlatish uchun.',
                'description'       => "Telegram Desktop - dunyo bo'yicha 800 million foydalanuvchiga ega messenjer dasturining kompyuter versiyasi.\n\nXabarlar, fayllar, audio va video qo'ng'iroqlar, guruhlar va kanallar uchun ishlatiladi.\n\nEnd-to-end shifrlash bilan xavfsiz muloqot.",
                'category'          => 'Kommunikatsiya',
                'platform'          => 'windows',
                'license'           => 'free',
                'version'           => '5.0.1',
                'download_count'    => 87200,
                'is_featured'       => true,
                'is_verified'       => true,
            ],
            [
                'name'              => '7-Zip',
                'developer'         => 'Igor Pavlov',
                'short_description' => 'Kuchli arxiv boshqaruvchisi. ZIP, RAR, 7Z va boshqa formatlar.',
                'description'       => "7-Zip - bepul va ochiq manbali fayl arxivator dasturi.\n\nYuqori siqish nisbati bilan 7z formatini qo'llab-quvvatlaydi. ZIP, GZIP, BZIP2, TAR, RAR, ISO va boshqa ko'plab formatlarni ochishi mumkin.",
                'category'          => 'Foydali',
                'platform'          => 'windows',
                'license'           => 'opensource',
                'version'           => '24.06',
                'download_count'    => 76500,
                'is_featured'       => false,
                'is_verified'       => true,
            ],
            [
                'name'              => 'LibreOffice',
                'developer'         => 'The Document Foundation',
                'short_description' => "Bepul va kuchli ofis to'plami. Word, Excel, PowerPoint o'rniga.",
                'description'       => "LibreOffice - bepul va ochiq manbali ofis dasturlari to'plami.\n\nWriter (Word), Calc (Excel), Impress (PowerPoint), Draw, Base, Math kabi dasturlarni o'z ichiga oladi.\n\nMicrosoft Office formatlarini to'liq qo'llab-quvvatlaydi.",
                'category'          => 'Office',
                'platform'          => 'windows',
                'license'           => 'opensource',
                'version'           => '24.2.1',
                'download_count'    => 54300,
                'is_featured'       => false,
                'is_verified'       => true,
            ],
            [
                'name'              => 'GIMP',
                'developer'         => 'The GIMP Team',
                'short_description' => 'Bepul professional rasmlarni tahrirlash dasturi.',
                'description'       => "GIMP (GNU Image Manipulation Program) - bepul va ochiq manbali rasm muharriri.\n\nPhotoshop kabi imkoniyatlar: qatlamlar, filtrlar, effektlar, batch qayta ishlash va boshqalar.\n\nKo'plab formatlarni qo'llab-quvvatlaydi.",
                'category'          => 'Grafika',
                'platform'          => 'windows',
                'license'           => 'opensource',
                'version'           => '2.10.38',
                'download_count'    => 43800,
                'is_featured'       => false,
                'is_verified'       => true,
            ],
            [
                'name'              => 'Google Chrome',
                'developer'         => 'Google LLC',
                'short_description' => 'Tez, xavfsiz va sodda veb-brauzer.',
                'description'       => "Google Chrome - dunyodagi eng mashhur veb-brauzer.\n\nTezkor ishlash, ko'plab kengaytmalar, sinxronlash imkoniyati va kuchli xavfsizlik tizimi bilan.\n\nBarcha platformalar uchun mavjud.",
                'category'          => 'Brauzerlar',
                'platform'          => 'windows',
                'license'           => 'free',
                'version'           => '124.0.6367',
                'download_count'    => 210500,
                'is_featured'       => true,
                'is_verified'       => true,
            ],
            [
                'name'              => 'Malwarebytes',
                'developer'         => 'Malwarebytes Inc.',
                'short_description' => 'Zararli dasturlarga qarshi kuchli himoya vositasi.',
                'description'       => "Malwarebytes - viruslar, spyware va boshqa zararli dasturlardan himoya qiluvchi xavfsizlik dasturi.\n\nReal vaqtda himoya, tezkor skanerlash va avtomatik yangilanishlar.",
                'category'          => 'Xavfsizlik',
                'platform'          => 'windows',
                'license'           => 'freemium',
                'version'           => '5.1.4',
                'download_count'    => 32100,
                'is_featured'       => false,
                'is_verified'       => true,
            ],
        ];

        foreach ($apps as $appData) {
            $category = Category::where('name', $appData['category'])->first();
            unset($appData['category']);

            $app = App::create([
                ...$appData,
                'category_id' => $category->id,
                'slug'        => Str::slug($appData['name']),
                'view_count'  => rand(1000, 50000),
                'is_active'   => true,
            ]);

            // Demo uchun haqiqiy (lekin bo'sh) placeholder fayl yaratamiz,
            // shunda "yuklab olish" tugmasi xatosiz ishlaydi.
            $relativePath = 'apps/files/' . $app->id . '/demo-placeholder.txt';
            \Illuminate\Support\Facades\Storage::disk('private')->put(
                $relativePath,
                "Bu — {$app->name} uchun DEMO placeholder fayl.\n" .
                "Admin panel orqali haqiqiy dastur faylini yuklang."
            );
            $fileSize = \Illuminate\Support\Facades\Storage::disk('private')->size($relativePath);

            AppVersion::create([
                'app_id'      => $app->id,
                'version'     => $appData['version'],
                'changelog'   => 'Birinchi versiya',
                'file_path'   => $relativePath,
                'file_name'   => Str::slug($app->name) . '-' . $appData['version'] . '.txt',
                'file_size'   => $fileSize,
                'is_active'   => true,
                'released_at' => now()->subDays(rand(1, 180)),
            ]);

            // download_count statistikasi uchun (fayl hajmi emas, faqat ko'rsatkich)
            $app->update(['download_count' => $appData['download_count']]);
        }

        $this->command->info('✅ SoftStore namuna ma\'lumotlari yaratildi!');
        $this->command->info('📧 Admin: ' . env('ADMIN_EMAIL', 'admin@softstore.uz') . ' / ' . env('ADMIN_PASSWORD', 'admin123'));
    }
}
