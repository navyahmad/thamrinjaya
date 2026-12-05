<?php

namespace Database\Seeders;

use App\Models\Company;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Profil anak perusahaan dari "Form Pengumpulan Data Website Company Profile (Jawaban).xlsx".
 * Globalindo belum mengisi form, jadi teksnya masih draf yang perlu dikonfirmasi.
 *
 * Dijalankan manual karena MENIMPA profil, keunggulan, proses, visi/misi, kapasitas, dan klien:
 * php artisan db:seed --class=CompanyFormProfileSeeder
 */
class CompanyFormProfileSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function (): void {
            foreach ($this->profiles() as $slug => $cfg) {
                $company = Company::where('slug', $slug)->firstOrFail();
                $company->update($cfg['company']);

                $site = $company->site()->firstOrFail();
                $site->update([
                    'name' => $cfg['company']['name'],
                    'social_links' => $cfg['social_links'],
                    'footer_description' => $cfg['company']['summary'],
                ]);

                $pages = $site->pages()->with('sections.items')->get()->keyBy('slug');

                // 1. Update Hero Carousel slide 1 with authentic motto & summary
                if ($home = $pages->get('home')) {
                    if ($heroSec = $home->sections->firstWhere('type', 'carousel')) {
                        $heroSec->update(['title' => 'Selamat datang', 'is_active' => true]);
                        $firstSlide = $heroSec->items->sortBy('sort_order')->first();
                        if ($firstSlide) {
                            $firstSlide->update([
                                'title' => $cfg['hero']['title'],
                                'subtitle' => $cfg['hero']['subtitle'],
                                'body' => $cfg['hero']['body'],
                                'is_active' => true,
                            ]);
                        }
                    }

                    if ($aboutSec = $home->sections->firstWhere('type', 'about')) {
                        $aboutSec->update([
                            'title' => 'Tentang Kami',
                            'subtitle' => $cfg['company']['tagline'],
                            'is_active' => true,
                        ]);
                    }

                    // Capacity, Machinery & Facilities section
                    if ($capSec = $home->sections->firstWhere('type', 'capacity')) {
                        $capSec->update([
                            'title' => 'Kapasitas, Mesin & Fasilitas',
                            'subtitle' => 'Dukungan peralatan produksi, infrastruktur operasional, dan standar layanan di fasilitas '.$cfg['company']['short_name'].'.',
                            'is_active' => true,
                        ]);
                        $capSec->items()->delete();
                        foreach ($cfg['capacity'] as $idx => $cap) {
                            $capSec->items()->create([
                                'key' => 'cap-'.($idx + 1),
                                'title' => $cap['title'],
                                'value' => $cap['value'],
                                'unit' => $cap['unit'],
                                'body' => $cap['body'],
                                'settings' => ['icon' => $cap['icon']],
                                'sort_order' => $idx + 1,
                                'is_active' => true,
                            ]);
                        }
                    }

                    // Clients / Partners section (active only when company provided real clients in Excel)
                    if ($clientSec = $home->sections->firstWhere('type', 'clients')) {
                        $clientSec->items()->delete();
                        if (! empty($cfg['clients'])) {
                            $clientSec->update([
                                'title' => 'Mitra & Pelanggan Utama',
                                'subtitle' => 'Perusahaan yang telah mempercayakan kebutuhan produksinya kepada '.$cfg['company']['name'].'.',
                                'is_active' => true,
                            ]);
                            foreach ($cfg['clients'] as $idx => $clientName) {
                                $clientSec->items()->create([
                                    'key' => 'client-'.($idx + 1),
                                    'title' => $clientName,
                                    'subtitle' => 'Pelanggan utama',
                                    'sort_order' => $idx + 1,
                                    'is_active' => true,
                                ]);
                            }
                        } else {
                            $clientSec->update(['is_active' => false]);
                        }
                    }
                }

                // 2. About-Us page: History milestones, Vision & Mission, Pillars
                if ($aboutPage = $pages->get('about-us')) {
                    if ($histSec = $aboutPage->sections->firstWhere('type', 'history')) {
                        $histSec->update([
                            'title' => 'Sejarah & Perjalanan',
                            'is_active' => true,
                        ]);
                    }

                    if ($vmSec = $aboutPage->sections->firstWhere('type', 'vision_mission')) {
                        $vmSec->update([
                            'title' => 'Visi & Misi',
                            'subtitle' => 'Arah jangka panjang dan komitmen kerja '.$cfg['company']['name'].'.',
                            'is_active' => true,
                        ]);
                        $vmSec->items()->delete();
                        $vmSec->items()->create([
                            'key' => 'vision',
                            'title' => $cfg['vision']['title'],
                            'body' => $cfg['vision']['body'],
                            'sort_order' => 1,
                            'is_active' => true,
                        ]);
                        $vmSec->items()->create([
                            'key' => 'mission',
                            'title' => $cfg['mission']['title'],
                            'body' => $cfg['mission']['body'],
                            'sort_order' => 2,
                            'is_active' => true,
                        ]);
                    }

                    $pillarsSec = $aboutPage->sections->firstWhere('type', 'pillars');
                    if (! $pillarsSec) {
                        $pillarsSec = $aboutPage->sections()->create([
                            'key' => 'pillars',
                            'type' => 'pillars',
                            'title' => 'Keunggulan Kami',
                            'sort_order' => 5,
                            'settings' => ['source' => 'company'],
                            'is_active' => true,
                        ]);
                    } else {
                        $pillarsSec->update([
                            'title' => 'Keunggulan Kami',
                            'subtitle' => 'Nilai tambah utama yang dihadirkan '.$cfg['company']['short_name'].' bagi setiap mitra bisnis.',
                            'is_active' => true,
                        ]);
                    }
                }

                // 3. Company Pillars & Process Steps
                $company->pillars()->delete();
                foreach ($cfg['pillars'] as $idx => [$pTitle, $pDesc]) {
                    $company->pillars()->create([
                        'title' => $pTitle,
                        'description' => $pDesc,
                        'sort_order' => $idx + 1,
                        'is_active' => true,
                    ]);
                }

                $company->processSteps()->delete();
                foreach ($cfg['process'] as $idx => [$sTitle, $sDesc]) {
                    $company->processSteps()->create([
                        'title' => $sTitle,
                        'description' => $sDesc,
                        'sort_order' => $idx + 1,
                        'is_active' => true,
                    ]);
                }

                // 4. Normalize Services & Contact section headings
                if ($svcPage = $pages->get('services')) {
                    if ($procSec = $svcPage->sections->firstWhere('type', 'process')) {
                        $procSec->update([
                            'title' => 'Alur Proses Produksi',
                            'subtitle' => 'Tahapan kerja terstandarisasi untuk menjamin ketepatan spesifikasi dan kualitas hasil.',
                            'is_active' => true,
                        ]);
                    }
                    if ($prodSec = $svcPage->sections->firstWhere('type', 'products')) {
                        $prodSec->update([
                            'title' => 'Katalog Produk',
                            'is_active' => true,
                        ]);
                    }
                }

                if ($contactPage = $pages->get('contact')) {
                    if ($mapSec = $contactPage->sections->firstWhere('type', 'map')) {
                        $mapSec->update([
                            'title' => 'Lokasi & Kontak Perusahaan',
                            'subtitle' => null,
                            'is_active' => true,
                        ]);
                    }
                    if ($ctSec = $contactPage->sections->firstWhere('type', 'contact')) {
                        $ctSec->update([
                            'title' => 'Hubungi Kami',
                            'is_active' => true,
                        ]);
                    }
                }
            }
        });
    }

    /** @return array<string, array<string, mixed>> */
    private function profiles(): array
    {
        return [
            'globalindo' => [
                'company' => [
                    'name' => 'PT. Globalindo Thamrin Jaya',
                    'short_name' => 'Globalindo',
                    'sector' => 'Offset & Packaging',
                    'tagline' => 'Kemasan Presisi yang Menguatkan Identitas Merek.',
                    'summary' => 'Manufaktur cetak offset dan kemasan karton lipat (folding carton) presisi tinggi untuk industri makanan beku, agribisnis, farmasi, dan ekspor.',
                    'about' => 'PT. Globalindo Thamrin Jaya merupakan unit manufaktur cetak offset dan kemasan lipat (folding carton) di bawah PT Thamrin Jaya Group yang melayani berbagai sektor industri strategis, mulai dari makanan olahan dan seafood beku berstandar ekspor, agribisnis, farmasi, hingga produk ritel konsumen. Setiap tahapan dirancang untuk memastikan ketajaman reproduksi warna, kekuatan struktur kemasan, dan konsistensi mutu di setiap batch produksi.',
                    'history' => 'Beroperasi di kawasan industri Kemiri Sewu, Pandaan, Kabupaten Pasuruan, PT. Globalindo Thamrin Jaya menggabungkan lini pracetak (CTP/plate making), mesin cetak offset multi-warna, serta fasilitas finishing terpadu untuk memenuhi standar pengemasan korporat nasional maupun pasar ekspor.',
                    'address' => 'Ledok, Kemiri Sewu, Kec. Pandaan, Kab. Pasuruan, Jawa Timur 67156',
                    'map_query' => 'PT. GLOBALINDO THAMRIN JAYA, 9PJG+5PW, Ledok, Kemiri Sewu, Kec. Pandaan, Pasuruan, Jawa Timur 67156',
                    'hours' => null,
                    'phone' => '+62 821-3146-4648',
                    'whatsapp' => '6282131464648',
                    'email' => null,
                    'is_demo' => false,
                ],
                'social_links' => [],
                'hero' => [
                    'title' => 'Kemasan presisi yang memberi kesan.',
                    'subtitle' => 'Offset Printing & Packaging',
                    'body' => 'Solusi cetak offset dan folding carton berstandar industri untuk produk pangan beku, farmasi, agribisnis, hingga kebutuhan ekspor.',
                ],
                'vision' => [
                    'title' => 'Mitra Cetak Offset & Kemasan Terpercaya Berstandar Global',
                    'body' => 'Menjadi perusahaan manufaktur cetak offset dan kemasan karton lipat terdepan di Indonesia yang dipercaya atas ketajaman kualitas cetak, keandalan konstruksi kemasan, dan ketepatan layanan bagi industri nasional maupun ekspor.',
                ],
                'mission' => [
                    'title' => 'Komitmen Mutu, Ketepatan & Inovasi Kemasan',
                    'body' => implode("\n", [
                        'Menghasilkan kemasan cetak offset dengan akurasi warna dan kekuatan struktur yang konsisten di setiap batch produksi.',
                        'Menerapkan pengawasan kualitas berlapis mulai dari persiapan desain pracetak, pembuatan pelat, pencetakan, hingga finishing.',
                        'Memberikan layanan konsultasi struktur kemasan dan ketepatan jadwal pengiriman guna mendukung kelancaran rantai pasok mitra.',
                        'Mengembangkan kapabilitas teknologi mesin dan kompetensi sumber daya manusia secara berkelanjutan.',
                    ]),
                ],
                'pillars' => [
                    ['Akurasi Warna & Detail Cetak', 'Reproduksi warna offset yang tajam dan konsisten dari lembar pertama hingga produksi skala besar.'],
                    ['Konstruksi Kemasan Kokoh', 'Pemilihan gramatur kertas duplex, ivory, dan art carton yang tepat untuk melindungi produk hingga tujuan ekspor.'],
                    ['Lini Pracetak & Finishing Lengkap', 'Proses terintegrasi dari pembuatan pelat cetak (CTP), cetak offset, laminasi, hingga pond die-cutting presisi.'],
                    ['Ketepatan Jadwal Produksi', 'Perencanaan kapasitas dan pengawasan mutu terukur demi menjamin pengiriman tepat waktu.'],
                ],
                'capacity' => [
                    [
                        'icon' => 'factory',
                        'value' => 'Multi-Sektor',
                        'unit' => 'Skala B2B & Ekspor',
                        'title' => 'Cakupan Industri Kemasan',
                        'body' => "Kemasan seafood & makanan beku ekspor\nKemasan farmasi, suplemen & perawatan\nKemasan agribisnis, suku cadang & FMCG",
                    ],
                    [
                        'icon' => 'machine',
                        'value' => 'End-to-End',
                        'unit' => 'In-House Production',
                        'title' => 'Teknologi Pracetak hingga Finishing',
                        'body' => "Sistem Computer-to-Plate (CTP) internal\nMesin cetak offset lembaran multi-warna\nLaminasi, spot UV, hotprint, emboss & die-cut",
                    ],
                    [
                        'icon' => 'quality',
                        'value' => '100%',
                        'unit' => 'Batch Inspection',
                        'title' => 'Standar Pengawasan Mutu',
                        'body' => "Pemeriksaan kepadatan warna & registrasi cetak\nUji ketahanan lipatan & lem kemasan\nSortir akhir sebelum pengemasan pengiriman",
                    ],
                ],
                'process' => [
                    ['Konsultasi & Spesifikasi', 'Pemetaan kebutuhan ukuran, struktur material kertas, finishing, dan kuantitas pesanan bersama tim internal marketing.'],
                    ['Desain & Proofing Pracetak', 'Penyesuaian layout pisau pond (keyline), separasi warna, dan persetujuan dummy/proof sebelum naik cetak.'],
                    ['Pembuatan Pelat (Plate Making)', 'Pencetakan pelat offset presisi tinggi secara in-house untuk menjaga ketajaman titik raster dan akurasi registrasi.'],
                    ['Proses Cetak Offset', 'Pencetakan massal pada mesin offset dengan pemantauan kestabilan warna secara berkala.'],
                    ['Finishing, Die-Cut & QC Akhir', 'Pengerjaan laminasi, pond die-cutting, pengeleman (gluing), sortir kualitas ketat, dan pengiriman ke gudang mitra.'],
                ],
                'clients' => [],
            ],

            'multipack' => [
                'company' => [
                    'name' => 'PT. Multipack Thamrin Jaya',
                    'short_name' => 'Multipack',
                    'sector' => 'Kardus & Karton',
                    'tagline' => 'Super Team, Satu Tekad, Utamakan Kualitas.',
                    'summary' => 'Produsen karton box corrugated terpercaya berkapasitas 400.000 sheet/bulan dengan variasi B-Flute, C-Flute, E-Flute, dan BC-Flute sesuai kebutuhan industri.',
                    'about' => 'PT. Multipack Thamrin Jaya adalah produsen box karton terpercaya yang berfokus pada ketahanan, presisi, dan keandalan operasional. Kami melayani pembuatan segala jenis packaging berbahan karton atau kardus dalam berbagai model, ukuran, dan konstruksi gelombang seperti B-Flute, C-Flute, E-Flute, serta BC-Flute menggunakan material White Kraft maupun Brown Kraft. Dengan dukungan teknologi manufaktur mutakhir dan kontrol kualitas ketat, setiap lembar karton dirancang memiliki ketahanan ekstra, kerapian cetak terbaik, dan harga pabrik yang kompetitif.',
                    'history' => 'Didirikan pada tahun 2012 di Jl. Raya Bakalan No. 19, Pagak, Kecamatan Beji, Pasuruan, PT. Multipack Thamrin Jaya hadir sebagai mitra strategis pengemasan karton gelombang (corrugated box) berkapasitas 400.000 sheet per bulan yang telah dipercaya oleh berbagai perusahaan manufaktur berskala nasional maupun multinasional.',
                    'address' => 'Jl. Raya Bakalan No. 19, Pagak, Kec. Beji, Pasuruan, Jawa Timur 67154',
                    'map_query' => 'PT. MULTIPACK THAMRIN JAYA, Jl. Raya Bakalan No.19, Pagak, Kec. Beji, Pasuruan, Jawa Timur 67154',
                    'hours' => null,
                    'phone' => '(0343) 4503300',
                    'whatsapp' => '6282230436554',
                    'email' => 'multipackthamrinjaya@gmail.com',
                    'is_demo' => false,
                ],
                'social_links' => [
                    'instagram' => 'https://instagram.com/multipack_thamrinjaya',
                ],
                'hero' => [
                    'title' => 'Super Team, Satu Tekad, Utamakan Kualitas.',
                    'subtitle' => 'Produsen Karton Box Corrugated · Sejak 2012',
                    'body' => 'Melayani pembuatan karton box RSC, Die-Cut, Top-Bottom, OSC, dan Full Overlap (B/C/E/BC-Flute) berkapasitas 400.000 sheet per bulan.',
                ],
                'vision' => [
                    'title' => 'Manufaktur Karton Box Andal yang Mengutamakan Kualitas',
                    'body' => 'Menjadikan perusahaan manufaktur karton box yang baik dan dapat diandalkan, mengutamakan kualitas yang sesuai kebutuhan pelanggan, serta memberikan pelayanan yang memuaskan.',
                ],
                'mission' => [
                    'title' => 'Ketepatan Waktu, Inovasi Berkelanjutan & Efisiensi',
                    'body' => implode("\n", [
                        'Menyelesaikan setiap order produksi secara tepat waktu sesuai jadwal mitra.',
                        'Menjaga konsistensi kualitas produk secara menyeluruh bersama seluruh tim produksi.',
                        'Melakukan inovasi teknologi secara berkesinambungan untuk mencapai kualitas dan efisiensi maksimal.',
                        'Memberikan struktur harga pabrik yang kompetitif tanpa mengorbankan mutu material.',
                        'Memperhatikan keselamatan dan kesejahteraan seluruh karyawan.',
                    ]),
                ],
                'pillars' => [
                    ['Kustomisasi Presisi Tanpa Batas', 'Ukuran, bentuk (RSC, Die-Cut, Top-Bottom, OSC, FOL), ketebalan single/double wall, hingga desain cetak disesuaikan penuh.'],
                    ['Kualitas Terjamin & Uji Ketahanan', 'Didukung mesin berteknologi tinggi serta pengujian Bursting Test, Ring Crush Test, dan garansi kesesuaian spesifikasi sampel.'],
                    ['Harga Pabrik Kompetitif & MOQ Fleksibel', 'Solusi harga langsung dari pabrik dengan fleksibilitas jumlah pemesanan untuk bisnis berkembang hingga industri skala besar.'],
                    ['Ketepatan Waktu & Armada Mandiri', 'Dilengkapi layanan Express/Rush Order serta pengiriman langsung menggunakan armada truk pabrik ke gudang pelanggan.'],
                ],
                'capacity' => [
                    [
                        'icon' => 'factory',
                        'value' => '400.000',
                        'unit' => 'Sheet / Bulan',
                        'title' => 'Kapasitas Produksi Bulanan',
                        'body' => "Pilihan struktur B-Flute, C-Flute, E-Flute & BC-Flute\nMaterial White Kraft, Brown Kraft, Testliner & Medium\nMelayani MOQ fleksibel serta layanan Rush Order",
                    ],
                    [
                        'icon' => 'machine',
                        'value' => '6 Lini',
                        'unit' => 'Mesin Utama',
                        'title' => 'Teknologi Mesin Manufaktur',
                        'body' => "Mesin Cetak Flexo 5 Warna & Slitter Machine\nMesin Diecut Press & Diecut Sirline presisi\nAutomatic Glue Machine & Stitching Machine",
                    ],
                    [
                        'icon' => 'quality',
                        'value' => 'End-to-End',
                        'unit' => 'Fasilitas & QC',
                        'title' => 'Sampel Fisik, Finishing & Logistik',
                        'body' => "Free konsultasi desain & pembuatan dummy sample\nOpsi laminasi doff/glossy & lapisan water-repellent\nUji ketahanan (Bursting & Ring Crush) + armada mandiri",
                    ],
                ],
                'process' => [
                    ['Tahap Design', 'Proses perencanaan visual mulai dari pembuatan konsep, pemilihan warna, ukuran, struktur flute, dan layout hingga menghasilkan file siap cetak.'],
                    ['Loading Bahan Baku', 'Penyiapan dan pemasukan lembaran karton gelombang, tinta flexo, serta pelat cetak ke lini mesin produksi.'],
                    ['Slitter atau Potong', 'Pemotongan dan pembuatan garis lipatan lembaran karton secara presisi menggunakan Slitter Machine sesuai dimensi pesanan.'],
                    ['Tahap Cetak & Die-Cut', 'Pencetakan identitas visual menggunakan mesin Flexo 5 warna serta pembentukan pola potong khusus (Die-Cut) sesuai spesifikasi.'],
                    ['Finish & Loading Pengiriman', 'Proses pengeleman otomatis (auto glue) atau stitching, pengikatan rapi, inspeksi QC akhir, hingga pengiriman dengan armada pabrik.'],
                ],
                'clients' => [
                    'PT. Panasonic Gobel Life Solutions Manufacturing Indonesia',
                    'PT. Guntner Indonesia',
                    'PT. Arisu Indonesia',
                    'PT. Satu Enam Delapan Benoa',
                    'PT. Delta Hitech Textiles',
                    'PT. Sinar Bintang Mulia',
                    'PT. Agromina Wicaksana',
                    'PT. Batu Karang',
                ],
            ],

            'hte-rotopack' => [
                'company' => [
                    'name' => 'PT. HTE Rotopack Indonesia',
                    'short_name' => 'HTE Rotopack',
                    'sector' => 'Flexible Packaging',
                    'tagline' => 'Cetakan Presisi, Tampilan Menginspirasi.',
                    'summary' => 'Manufaktur kemasan fleksibel (plastik, aluminium foil, dan kertas) dengan teknologi cetak rotogravure presisi tinggi berstandar food grade.',
                    'about' => 'PT. HTE Rotopack Indonesia adalah perusahaan manufaktur di bidang flexible packaging (kemasan fleksibel) berbahan dasar plastik, aluminium foil, dan kertas yang menerapkan teknologi cetak rotogravure printing presisi tinggi. Memadukan mesin modern, kontrol kualitas (Quality Control) ketat, serta bahan baku bersertifikasi food grade, kami memastikan setiap kemasan tampil menonjol secara visual (shelf-appeal) sekaligus menjaga kualitas, keamanan, dan ketahanan produk di dalamnya. Kami juga melayani jasa die cutting dan embossing paper sheet.',
                    'history' => 'Didirikan pada tahun 2024 di Dusun Ledok, Kemirisewu, Kecamatan Pandaan, Kabupaten Pasuruan, PT. HTE Rotopack Indonesia hadir menjawab kebutuhan kemasan fleksibel modern berstandar Good Manufacturing Practice (GMP) dalam format roll stock maupun aneka model kantong pouch.',
                    'address' => 'Dusun Ledok RT 003 / RW 005, Kemirisewu, Kec. Pandaan, Kab. Pasuruan, Jawa Timur 67156',
                    'map_query' => 'PT. HTE Rotopack Indonesia, 9PHG+RF4, Ledok, Kemiri Sewu, Kec. Pandaan, Pasuruan, Jawa Timur 67156',
                    'hours' => null,
                    'phone' => '0822-6449-0519',
                    'whatsapp' => '6282264490519',
                    'email' => 'purchasing.hte@gmail.com',
                    'is_demo' => false,
                ],
                'social_links' => [],
                'hero' => [
                    'title' => 'Cetakan Presisi, Tampilan Menginspirasi.',
                    'subtitle' => 'Flexible Packaging & Rotogravure · Sejak 2024',
                    'body' => 'Solusi kemasan fleksibel bersertifikasi food grade serta layanan die cutting & embossing dengan akurasi warna tinggi.',
                ],
                'vision' => [
                    'title' => 'Pelopor Kemasan Fleksibel Rotogravure yang Inovatif & Berkelanjutan',
                    'body' => 'Menjadi perusahaan manufaktur kemasan fleksibel rotogravure terdepan di Indonesia yang dikenal atas inovasi, kualitas unggul, serta kepedulian terhadap keberlanjutan lingkungan.',
                ],
                'mission' => [
                    'title' => 'Kualitas Produk, Standar Higienitas & Kepuasan Mitra',
                    'body' => implode("\n", [
                        'Inovasi & Kualitas Produk: Menghasilkan kemasan fleksibel berkualitas tinggi melalui teknologi mutakhir dan perbaikan berkelanjutan.',
                        'Kepuasan Pelanggan: Memberikan solusi pengemasan yang efisien, tepat waktu, dan berorientasi pada kebutuhan spesifik setiap klien.',
                        'Standar Keamanan & Kehigienisan: Menerapkan sistem manajemen mutu dan standar higienitas tertinggi untuk menjamin keamanan produk akhir.',
                        'Keberlanjutan Lingkungan: Mengembangkan opsi material ramah daur ulang (recyclable packaging) dan efisiensi energi manufaktur.',
                        'Pengembangan SDM: Membangun budaya kerja aman, profesional, dan inklusif bagi seluruh karyawan.',
                    ]),
                ],
                'pillars' => [
                    ['Cetak Rotogravure Presisi Tinggi', 'Mesin rotogravure multi-warna menghasilkan gradasi tajam, detail grafis presisi, dan kestabilan warna hingga jutaan lembar.'],
                    ['Berstandar Food Grade & Higienis', 'Penerapan Good Manufacturing Practice (GMP) untuk keamanan kontak langsung produk makanan, minuman, dan farmasi.'],
                    ['Solusi End-to-End & Multi-Barrier', 'Konsultasi struktur PET, OPP, CPP, Nylon, Alu Foil, LLDPE, dan Paper untuk roll stock, standing pouch, zipper, hingga center seal.'],
                    ['Laboratorium QC & Ketepatan Delivery', 'Pengujian seal strength, bond strength, leakage test, dan solvent residue test disertai jadwal pengiriman terukur.'],
                ],
                'capacity' => [
                    [
                        'icon' => 'machine',
                        'value' => 'Rotogravure',
                        'unit' => 'Multi-Warna',
                        'title' => 'Teknologi Cetak & Converting',
                        'body' => "Mesin cetak rotogravure berkecepatan & presisi tinggi\nLayanan die cutting & embossing paper sheet\nKonversi roll stock, 3-side seal, center seal & standing pouch",
                    ],
                    [
                        'icon' => 'factory',
                        'value' => '7+ Jenis',
                        'unit' => 'Struktur Film & Foil',
                        'title' => 'Fleksibilitas Kombinasi Material',
                        'body' => "Material PET, OPP, CPP, Nylon & LLDPE\nLapisan barrier Aluminium Foil & Paper\nFormulasi ketahanan oksigen & kelembapan khusus",
                    ],
                    [
                        'icon' => 'quality',
                        'value' => '4 Uji Lab',
                        'unit' => 'Quality Assurance',
                        'title' => 'Laboratorium Pengawasan Mutu',
                        'body' => "Uji kekuatan las (seal strength) & daya rekat laminasi\nUji kebocoran kemasan (leakage test)\nPengujian residu pelarut (solvent residue test) food grade",
                    ],
                ],
                'process' => [
                    ['Konsultasi Struktur & Desain', 'Penentuan kombinasi lapisan barrier material (plastik, aluminium foil, kertas) dan persiapan silinder rotogravure.'],
                    ['Rotogravure Printing', 'Pencetakan multi-warna presisi tinggi dengan pemantauan kestabilan warna dan kerapatan tinta secara ketat.'],
                    ['Laminasi, Die-Cutting & Embossing', 'Penggabungan lapisan film pelindung serta pengerjaan potong presisi (die cutting) maupun emboss sesuai spesifikasi.'],
                    ['Bag Making, Uji Lab QC & Pengiriman', 'Pembentukan roll stock atau kantong pouch diikuti pengujian laboratorium QC sebelum dikirim tepat waktu ke mitra.'],
                ],
                'clients' => [
                    'CV. Sinar Jaya',
                    'PT. Globalindo Thamrin Jaya',
                ],
            ],

            'maxtech' => [
                'company' => [
                    'name' => 'PT Maxtech Solution Indonesia',
                    'short_name' => 'Maxtech',
                    'sector' => 'Cigarette Machinery',
                    'tagline' => 'Produksi Lebih Cepat, Hasil Lebih Banyak.',
                    'summary' => 'Penyediaan, pengembangan, layanan jasa servis mekanik, dan suku cadang mesin industri rokok (MK8, HLP, dan Wrapping) sejak tahun 2023.',
                    'about' => 'PT Maxtech Solution Indonesia adalah perusahaan yang bergerak di bidang penyediaan, pengembangan, dan layanan teknis mesin industri rokok (cigarette machinery) sejak tahun 2023. Kami hadir sebagai mitra terpercaya bagi pemilik pabrik rokok (PR) dan pelaku industri tembakau yang membutuhkan solusi mesin pembuat dan pengemas rokok yang efisien, presisi, dan berkelanjutan.',
                    'history' => 'Didirikan pada tahun 2023 di kawasan Bakalan, Pagak, Kecamatan Beji, Pasuruan, PT Maxtech Solution Indonesia fokus menghadirkan unit mesin rokok unggulan seperti Mesin Maker (MK8), Mesin HLP, dan Mesin Wrapping buatan India serta Tiongkok yang didukung fasilitas pemeriksaan mekanik dan maintenance terpadu.',
                    'address' => 'Lk. Bakalan RT 001 / RW 001, Kel. Pagak, Kec. Beji, Kab. Pasuruan, Jawa Timur 67154',
                    'map_query' => 'Jl. Raya Bakalan No.8, Pagak, Kec. Beji, Pasuruan, Jawa Timur 67154',
                    'hours' => null,
                    'phone' => '0812-3016-9949',
                    'whatsapp' => '6281230169949',
                    'email' => 'ptmaxtechsolutionindonesia@gmail.com',
                    'is_demo' => false,
                ],
                'social_links' => [],
                'hero' => [
                    'title' => 'Produksi Lebih Cepat, Hasil Lebih Banyak.',
                    'subtitle' => 'Cigarette Machinery · Sejak 2023',
                    'body' => 'Dengan mesin rokok berkualitas (Mesin Maker MK8, HLP, dan Wrapping) serta dukungan maintenance dan sparepart, bisnis Anda melesat lebih cepat.',
                ],
                'vision' => [
                    'title' => 'Penyedia Solusi Teknologi Mesin Rokok Terbaik di Indonesia',
                    'body' => 'Menjadi penyedia solusi teknologi mesin rokok terbaik di Indonesia yang mendukung peningkatan kapasitas, presisi, dan daya saing industri tembakau nasional.',
                ],
                'mission' => [
                    'title' => 'Profesionalisme Teknis & Kemitraan Jangka Panjang',
                    'body' => implode("\n", [
                        'Mengembangkan sistem kerja teknis dan mekanik yang profesional serta terstandarisasi.',
                        'Mengutamakan kepuasan klien melalui penyediaan unit mesin yang andal, presisi, dan siap produksi.',
                        'Menjalin hubungan kemitraan jangka panjang bersama pemilik pabrik rokok melalui dukungan servis dan suku cadang.',
                    ]),
                ],
                'pillars' => [
                    ['Mesin Up-to-Date & Presisi', 'Menghadirkan unit Mesin Maker (MK8), Mesin HLP, dan Mesin Wrapping modern untuk mendongkrak kecepatan dan kapasitas produksi.'],
                    ['Layanan Jasa Service Mekanik', 'Didukung tim teknis untuk pemeriksaan mekanik, instalasi, penyetelan presisi, dan perawatan berkala di lokasi pabrik.'],
                    ['Penyedia Sparepart Lengkap', 'Menjamin ketersediaan komponen dan suku cadang mesin agar meminimalkan waktu henti (downtime) lini produksi mitra.'],
                    ['Mitra Terpercaya Pemilik PR', 'Pendampingan pemilihan spesifikasi mesin yang tepat dan efisien sesuai target output pabrik rokok Anda.'],
                ],
                'capacity' => [
                    [
                        'icon' => 'machine',
                        'value' => 'MK8 · HLP',
                        'unit' => '& Wrapping',
                        'title' => 'Lini Mesin Unggulan',
                        'body' => "Mesin Maker (MK8) produksi batang rokok\nMesin HLP Hinge-Lid Packing presisi\nMesin Wrapping pembungkus film kemasan",
                    ],
                    [
                        'icon' => 'factory',
                        'value' => 'India & China',
                        'unit' => 'Origin Teknologi',
                        'title' => 'Sumber Teknologi Manufaktur',
                        'body' => "Unit mesin industri buatan India & Tiongkok\nKonstruksi mekanik tangguh untuk jam kerja tinggi\nKompatibel dengan standar material rokok nasional",
                    ],
                    [
                        'icon' => 'quality',
                        'value' => 'Full Support',
                        'unit' => 'Inspeksi & Servis',
                        'title' => 'Fasilitas Pemeriksaan & Maintenance',
                        'body' => "Fasilitas pemeriksaan mekanik pra-pengiriman\nLayanan jasa servis & kalibrasi berkala\nKetersediaan suku cadang (sparepart) resmi",
                    ],
                ],
                'process' => [
                    ['Konsultasi Kebutuhan Pabrik (PR)', 'Pemetaan target kapasitas produksi harian dan spesifikasi produk rokok mitra untuk menentukan konfigurasi mesin yang tepat.'],
                    ['Pemeriksaan Mekanik & Uji Fungsi', 'Setiap unit mesin menjalani inspeksi komponen mekanik menyeluruh dan uji jalan (trial run) oleh tim teknisi Maxtech.'],
                    ['Instalasi & Commissioning', 'Pengiriman unit, pemasangan di lantai produksi pelanggan, kalibrasi presisi, serta pelatihan pengoperasian operator.'],
                    ['Layanan Maintenance & Sparepart', 'Pendampingan purna jual berkelanjutan mencakup perawatan berkala dan penyediaan suku cadang mesin.'],
                ],
                'clients' => [],
            ],

            'sinar-jaya' => [
                'company' => [
                    'name' => 'CV. Sinar Jaya',
                    'short_name' => 'Sinar Jaya',
                    'sector' => 'Cigarette Materials',
                    'tagline' => 'One Stop Shopping Kebutuhan Bahan Pelengkap Rokok.',
                    'summary' => 'Pusat penyediaan lengkap satu pintu seluruh kebutuhan bahan baku dan kemasan pelengkap industri rokok sejak 2012 dengan pengiriman cepat dan tepat waktu.',
                    'about' => 'CV. Sinar Jaya adalah perusahaan penyedia bahan kemasan dan bahan baku pelengkap industri rokok dengan konsep One Stop Shopping (lengkap satu pintu). Kami menyediakan seluruh kebutuhan material siap pakai maupun pesanan khusus (custom order) meliputi Etiket, CTP, Filter, Bobin, Aluminium Foil, Inner Frame, OPP Pack, OPP Press, Lem Bobin/CTP/Etiket, hingga Kertas Ball untuk mendukung kelancaran produksi perusahaan rokok dari skala pemula hingga industri besar.',
                    'history' => 'Didirikan pada 12 Maret 2012 di Ledok, Kemiri Sewu, Kecamatan Pandaan, Pasuruan, CV. Sinar Jaya telah berkembang menjadi pusat distribusi bahan pelengkap rokok tepercaya yang dilengkapi gudang penyimpanan luas, sistem inventori terkomputerisasi, area Quality Control, serta armada pengiriman mandiri.',
                    'address' => 'Ledok, Kemiri Sewu, Kec. Pandaan, Kab. Pasuruan, Jawa Timur 67156',
                    'map_query' => 'Cv. Sinar Jaya Pasuruan Bongkaran Offset, 9PJG+6P, Kuburan, Kemiri Sewu, Kec. Pandaan, Pasuruan, Jawa Timur 67156',
                    'hours' => null,
                    'phone' => '0813-5789-3685',
                    'whatsapp' => '6281357893685',
                    'email' => 'cig.sinarjaya@gmail.com',
                    'is_demo' => false,
                ],
                'social_links' => [],
                'hero' => [
                    'title' => 'One Stop Shopping Bahan Pelengkap Rokok.',
                    'subtitle' => 'Cigarette Materials · Sejak 2012',
                    'body' => 'Penyediaan lengkap satu pintu dari Etiket, CTP, Filter, Bobin, Aluminium Foil, Inner Frame, OPP, Lem Industri, hingga Kertas Ball.',
                ],
                'vision' => [
                    'title' => 'Penyedia Bahan Industri Terpercaya & Terlengkap di Indonesia',
                    'body' => 'Menjadi perusahaan penyedia bahan industri terpercaya dan terlengkap di Indonesia yang mendukung pertumbuhan inovasi, presisi, dan keberlanjutan mitra usaha.',
                ],
                'mission' => [
                    'title' => 'Kelengkapan Material, Kecepatan Distribusi & Integritas',
                    'body' => implode("\n", [
                        'Menyediakan seluruh kebutuhan bahan pelengkap dengan kualitas terbaik, harga bersaing, dan pengiriman tepat waktu.',
                        'Menjadi mitra solusi yang berkomitmen membangun hubungan jangka panjang berbasis kepercayaan dan pelayanan prima.',
                        'Mendorong inovasi dalam pengadaan serta distribusi bahan untuk mendukung efisiensi produksi pelanggan.',
                        'Menjunjung tinggi integritas dan profesionalisme dalam setiap tahapan proses bisnis.',
                    ]),
                ],
                'pillars' => [
                    ['Lengkap Semua Bahan (1 Pintu)', 'Apapun kebutuhan bahan pelengkap rokok—siap pakai maupun custom order—tersedia lengkap di satu tempat.'],
                    ['Kualitas Terjamin & Terpercaya', 'Setiap material melewati pemeriksaan di area Quality Control untuk memastikan kesesuaian dimensi dan daya rekat.'],
                    ['Harga Bersaing & Kompetitif', 'Struktur harga pengadaan yang efisien bagi pabrik rokok yang baru merintis maupun pabrikan berskala besar.'],
                    ['Pengiriman Cepat & Tepat Waktu', 'Didukung sistem inventory terkomputerisasi, fasilitas loading-unloading, dan armada pengiriman mandiri.'],
                ],
                'capacity' => [
                    [
                        'icon' => 'factory',
                        'value' => '10+ Lini',
                        'unit' => 'Material Lengkap',
                        'title' => 'Rangkaian Produk Satu Pintu',
                        'body' => "Etiket, CTP, Filter, Bobin & Aluminium Foil\nInner Frame, OPP Pack & OPP Press\nLem Bobin, Lem CTP, Lem Etiket & Kertas Ball",
                    ],
                    [
                        'icon' => 'machine',
                        'value' => '6 Fasilitas',
                        'unit' => 'Operasional Utama',
                        'title' => 'Gudang & Inventori Modern',
                        'body' => "Gudang penyimpanan luas & area Quality Control\nSistem manajemen inventory terkomputerisasi\nKantor layanan & customer service center responsif",
                    ],
                    [
                        'icon' => 'quality',
                        'value' => 'On-Time',
                        'unit' => 'Armada Mandiri',
                        'title' => 'Kemudahan Order & Distribusi',
                        'body' => "Melayani bahan siap pakai maupun custom order\nFasilitas loading & unloading terintegrasi\nArmada pengiriman sendiri ke berbagai wilayah",
                    ],
                ],
                'process' => [
                    ['Konsultasi & Pemesanan 1 Pintu', 'Tim customer service membantu merinci kebutuhan bahan siap pakai maupun spesifikasi custom order pabrik Anda.'],
                    ['Pengecekan Stok Terkomputerisasi', 'Verifikasi ketersediaan batch material secara cepat melalui sistem inventori gudang terkomputerisasi.'],
                    ['Inspeksi Area Quality Control', 'Pemeriksaan mutu fisik, ukuran, dan kondisi gulungan/lembaran material sebelum proses pemuatan.'],
                    ['Loading & Pengiriman Tepat Waktu', 'Pemuatan di fasilitas loading dock dan pengiriman terjadwal menggunakan armada distribusi CV. Sinar Jaya.'],
                ],
                'clients' => [],
            ],

            'top-printing' => [
                'company' => [
                    'name' => 'Top Printing Jaya',
                    'short_name' => 'Top Printing',
                    'sector' => 'Digital Printing',
                    'tagline' => 'Your Printing Solutions.',
                    'summary' => 'Perusahaan advertising, konveksi, cetak kain sublimasi warna tajam, digital printing, serta pembuatan softbox dan rigid box kustom sejak 2022.',
                    'about' => 'Top Printing Jaya adalah perusahaan advertising, konveksi, cetak kain sublimasi, digital printing, serta pembuatan kemasan softbox dan rigid box yang berlokasi di Kecamatan Beji, Kabupaten Pasuruan. Kami memproduksi berbagai kebutuhan branding seperti jersey, hijab, sajadah, cover koper, syal, baju/kemeja, label, stiker, hingga hardbox eksklusif dengan hasil cetak tajam, tahan lama, dan tidak luntur.',
                    'history' => 'Didirikan pada tahun 2022 di Jl. Raya Bakalan No. 1A, Kelurahan Pagak, Kecamatan Beji, Kabupaten Pasuruan, Top Printing Jaya mengandalkan teknologi mesin sublimasi Grando berkapasitas 500 meter per hari serta fasilitas free design (dengan MOQ) untuk melayani perusahaan travel, instansi, korporasi, hingga event organizer.',
                    'address' => 'Jl. Raya Bakalan No. 1A, Kel. Pagak, Kec. Beji, Kab. Pasuruan, Jawa Timur 67154',
                    'map_query' => 'BOX PACKAGING PERCETAKAN & DIGITAL PRINTING, Jl. Raya Bakalan A No.1, Pagak, Kec. Beji, Pasuruan, Jawa Timur 67154',
                    'hours' => null,
                    'phone' => '0812-5953-9186',
                    'whatsapp' => '6281259539186',
                    'email' => 'boxpackaging.id@gmail.com',
                    'is_demo' => false,
                ],
                'social_links' => [
                    'instagram' => 'https://instagram.com/topprinting_id',
                    'tiktok' => 'https://tiktok.com/@topprintingjaya.id',
                ],
                'hero' => [
                    'title' => 'Your Printing Solutions.',
                    'subtitle' => 'Sublimasi, Digital Print & Rigid Box · Sejak 2022',
                    'body' => 'Solusi cetak kain sublimasi warna tajam tidak luntur, konveksi promosi, stiker/label, serta pembuatan softbox & rigid box eksklusif.',
                ],
                'vision' => [
                    'title' => 'Mitra Promosi & Percetakan yang Profesional, Berkualitas, dan Kredibel',
                    'body' => 'Menjadi sebuah perusahaan dalam bidang promosi yang profesional, berkualitas, memiliki kredibilitas, dan totalitas dalam mewujudkan keinginan customer.',
                ],
                'mission' => [
                    'title' => 'Solusi Cetak Inovatif untuk Memperkuat Brand Pelanggan',
                    'body' => implode("\n", [
                        'Memberikan solusi cetak sublimasi, digital printing, dan kemasan rigid box berkualitas tinggi yang terpercaya dan inovatif.',
                        'Mendukung kekuatan identitas brand pelanggan melalui ketajaman warna cetak yang presisi dan tahan lama.',
                        'Menyediakan kemudahan kustomisasi desain (free design sesuai MOQ) dengan jumlah pemesanan yang bersahabat.',
                        'Menjaga kecepatan proses produksi dan ketepatan waktu penyelesaian bagi perusahaan travel, instansi, dan event organizer.',
                    ]),
                ],
                'pillars' => [
                    ['Hasil Cetak Tajam & Tidak Luntur', 'Teknologi cetak sublimasi Mesin Grando menghasilkan warna kain yang hidup, detail presisi, dan awet dicuci berulang kali.'],
                    ['Bisa Custom dengan Minim Order', 'Fleksibilitas pemesanan produk konveksi, merchandise promosi, label/stiker, softbox, hingga hardbox kustom.'],
                    ['Fasilitas Free Design (MOQ)', 'Pendampingan penyesuaian desain visual gratis sesuai ketentuan MOQ untuk memudahkan branding produk konsumen.'],
                    ['Proses Cepat & Tepat Jadwal', 'Kapasitas cetak hingga 500 meter per hari menjamin ketepatan waktu untuk kebutuhan event, instansi, dan korporasi.'],
                ],
                'capacity' => [
                    [
                        'icon' => 'factory',
                        'value' => '500 m',
                        'unit' => 'Per Hari',
                        'title' => 'Kapasitas Cetak Sublimasi',
                        'body' => "Produksi jersey, hijab, sajadah, syal & baju/kemeja\nCover koper & perlengkapan atribut perusahaan travel\nWarna tajam, meresap sempurna & tidak luntur",
                    ],
                    [
                        'icon' => 'machine',
                        'value' => 'Grando',
                        'unit' => 'Digital & Box',
                        'title' => 'Teknologi Mesin & Lini Produk',
                        'body' => "Mesin cetak sublimasi Grando berpresisi tinggi\nLini cetak digital print untuk stiker, label & promosi\nPembuatan kemasan Softbox & Rigid Box / Hardbox",
                    ],
                    [
                        'icon' => 'quality',
                        'value' => 'Free Design',
                        'unit' => 'Dengan MOQ',
                        'title' => 'Kemudahan Kustomisasi Brand',
                        'body' => "Fasilitas bantuan desain gratis sesuai MOQ\nMelayani pemesanan custom dengan minimum order terjangkau\nIdeal untuk travel umrah/wisata, instansi, korporat & EO",
                    ],
                ],
                'process' => [
                    ['Konsultasi Branding & Desain', 'Diskusi kebutuhan produk (cetak kain sublim, digital print, atau rigid box) beserta penyiapan desain visual siap cetak.'],
                    ['Proses Cetak Sublim / Digital', 'Pencetakan menggunakan Mesin Grando dan mesin digital printing dengan kontrol ketajaman serta akurasi warna.'],
                    ['Transfer Press, Konveksi & Perakitan Box', 'Proses pemindahan tinta sublimasi ke serat kain, penjahitan konveksi rapi, atau pembentukan struktur hardbox/rigid box.'],
                    ['Quality Control & Pengiriman', 'Pemeriksaan kerapian jahitan, ketajaman warna, dan kekuatan box sebelum dikemas dan diserahkan kepada pelanggan.'],
                ],
                'clients' => [
                    'PT. Greenfield Indonesia',
                ],
            ],
        ];
    }
}
