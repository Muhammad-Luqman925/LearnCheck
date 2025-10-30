<?php

namespace Database\Seeders;

use App\Models\Topic;
use Illuminate\Database\Seeder;

class TopicSeeder extends Seeder
{
    public function run(): void
    {
        $topics = [
            ['name' => 'Cermin Datar', 'description' => 'Konsep pemantulan cahaya pada cermin datar.', 'feedback' => 'Pelajari kembali konsep sudut datang dan sudut pantul.'],
            ['name' => 'Cermin Cekung', 'description' => 'Fokus dan bayangan pada cermin cekung.', 'feedback' => 'Pahami hubungan jarak benda, fokus, dan bayangan.'],
            ['name' => 'Cermin Cembung', 'description' => 'Sifat bayangan pada cermin cembung.', 'feedback' => 'Perhatikan perbedaan antara jarak fokus positif dan negatif.'],
            ['name' => 'Lensa Cekung', 'description' => 'Pembiasan cahaya pada lensa cekung.', 'feedback' => 'Pahami mengapa bayangan selalu maya dan diperkecil.'],
            ['name' => 'Lensa Cembung', 'description' => 'Pembentukan bayangan pada lensa cembung.', 'feedback' => 'Ingat rumus 1/f = 1/s + 1/s′ dan tanda fokus.'],
        ];

        foreach ($topics as $topic) {
            Topic::create($topic);
        }
    }
}
