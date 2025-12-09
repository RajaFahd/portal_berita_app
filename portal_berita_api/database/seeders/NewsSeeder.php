<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\News;

class NewsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $newsList = [
            [
                'title' => 'Teknologi AI Terbaru Mengubah Industri',
                'content' => 'Perkembangan kecerdasan buatan (AI) terus mengalami kemajuan pesat. Berbagai industri mulai mengadopsi teknologi AI untuk meningkatkan efisiensi dan produktivitas. Dari sektor kesehatan hingga pendidikan, AI memberikan solusi inovatif yang mengubah cara kerja tradisional. Para ahli memperkirakan bahwa dalam beberapa tahun ke depan, AI akan menjadi bagian integral dari hampir semua aspek kehidupan manusia.',
                'image' => 'https://picsum.photos/800/600?random=1',
            ],
            [
                'title' => 'Ekonomi Digital Indonesia Tumbuh Signifikan',
                'content' => 'Ekonomi digital Indonesia mengalami pertumbuhan yang sangat signifikan di tahun ini. E-commerce, fintech, dan platform digital lainnya mencatat peningkatan transaksi yang luar biasa. Hal ini menunjukkan semakin tingginya adopsi teknologi oleh masyarakat Indonesia. Pemerintah juga terus mendorong transformasi digital melalui berbagai kebijakan dan program yang mendukung pertumbuhan ekosistem digital tanah air.',
                'image' => 'https://picsum.photos/800/600?random=2',
            ],
            [
                'title' => 'Inovasi Pendidikan dengan Teknologi',
                'content' => 'Dunia pendidikan mengalami transformasi besar dengan hadirnya berbagai teknologi pembelajaran. Platform e-learning, virtual classroom, dan aplikasi edukasi membuat proses belajar mengajar menjadi lebih fleksibel dan accessible bagi semua kalangan. Pendidik dan siswa kini dapat berinteraksi dan belajar tanpa terbatas oleh jarak dan waktu. Teknologi juga memungkinkan personalisasi pembelajaran yang lebih baik sesuai kebutuhan masing-masing siswa.',
                'image' => 'https://picsum.photos/800/600?random=3',
            ],
            [
                'title' => 'Tren Startup di Indonesia Semakin Berkembang',
                'content' => 'Ekosistem startup di Indonesia terus berkembang pesat. Banyak startup lokal yang berhasil mendapatkan pendanaan besar dan ekspansi ke berbagai negara. Ini menunjukkan potensi besar Indonesia dalam industri teknologi global. Para founder muda Indonesia semakin inovatif dalam menciptakan solusi digital yang menjawab kebutuhan pasar. Dukungan dari investor lokal dan internasional juga semakin kuat.',
                'image' => 'https://picsum.photos/800/600?random=4',
            ],
            [
                'title' => 'Keamanan Siber Menjadi Prioritas Utama',
                'content' => 'Dengan meningkatnya digitalisasi, keamanan siber menjadi isu yang semakin penting. Perusahaan dan individu perlu meningkatkan awareness terhadap ancaman cyber dan menerapkan protokol keamanan yang kuat untuk melindungi data dan privasi. Serangan siber yang semakin canggih menuntut semua pihak untuk selalu waspada dan update terhadap perkembangan teknologi keamanan terbaru.',
                'image' => 'https://picsum.photos/800/600?random=5',
            ],
            [
                'title' => 'Revolusi 5G dan Dampaknya',
                'content' => 'Teknologi 5G mulai diimplementasikan di berbagai kota besar di Indonesia. Kecepatan internet yang jauh lebih cepat ini membuka peluang baru untuk berbagai inovasi seperti IoT, smart city, dan autonomous vehicles. Operator telekomunikasi berlomba-lomba memperluas coverage 5G untuk memberikan pengalaman internet yang lebih baik kepada pengguna.',
                'image' => 'https://picsum.photos/800/600?random=6',
            ],
            [
                'title' => 'Cloud Computing untuk Bisnis Modern',
                'content' => 'Cloud computing menjadi pilihan utama bagi perusahaan modern untuk mengelola data dan infrastruktur IT mereka. Dengan cloud, perusahaan dapat mengurangi biaya operasional, meningkatkan skalabilitas, dan mengakses data dari mana saja. Layanan cloud seperti AWS, Google Cloud, dan Azure semakin populer di kalangan startup hingga enterprise.',
                'image' => 'https://picsum.photos/800/600?random=7',
            ],
            [
                'title' => 'Blockchain di Berbagai Sektor',
                'content' => 'Teknologi blockchain tidak hanya untuk cryptocurrency. Berbagai sektor seperti supply chain, healthcare, dan keuangan mulai mengadopsi blockchain untuk meningkatkan transparansi dan keamanan. Indonesia juga mulai mengeksplorasi penggunaan blockchain untuk berbagai keperluan pemerintahan dan bisnis.',
                'image' => 'https://picsum.photos/800/600?random=8',
            ],
            [
                'title' => 'Green Technology untuk Masa Depan',
                'content' => 'Kesadaran akan lingkungan mendorong perkembangan green technology atau teknologi ramah lingkungan. Dari energi terbarukan hingga kendaraan listrik, berbagai inovasi diciptakan untuk mengurangi dampak negatif terhadap lingkungan. Startup green tech di Indonesia juga mulai bermunculan dengan solusi-solusi inovatif.',
                'image' => 'https://picsum.photos/800/600?random=9',
            ],
            [
                'title' => 'Big Data dan Analytics',
                'content' => 'Big data dan analytics menjadi kunci kesuksesan bisnis di era digital. Kemampuan menganalisis data dalam jumlah besar membantu perusahaan membuat keputusan yang lebih baik dan tepat. Tools dan platform analytics semakin canggih dan mudah digunakan, memungkinkan lebih banyak perusahaan untuk memanfaatkan data mereka secara optimal.',
                'image' => 'https://picsum.photos/800/600?random=10',
            ],
        ];

        foreach ($newsList as $news) {
            News::create($news);
        }
    }
}

