<?php

/*
 * Halaman produk per layanan (tombol navbar holding). Kunci adalah slug Service.
 * Deskripsi bersifat umum, bukan spesifikasi resmi; ganti dengan data terverifikasi.
 */
return [
    'cigarette-material' => [
        'title' => 'Cigarette Material',
        'tagline' => 'Material pendukung produksi rokok',
        'hero_tiles' => ['splicing', 'cigarette-filter', 'tipping-paper', 'cigarette-rods'],
        'intro' => 'Bahan baku dan komponen untuk lini produksi rokok, dari kertas gulung hingga filter, tipping, dan batang rokok.',
        'products' => [
            [
                'key' => 'splicing-rokok', 'name' => 'Splicing Rokok', 'kicker' => 'Splicing paper',
                'headline' => 'Gulungan splicing untuk sambungan produksi',
                'body' => 'Gulungan splicing rokok dengan cetakan tepi, siap dipasang pada lini produksi untuk menyambung gulungan material.',
                'image' => 'images/products/splicing-cut.webp', 'alt' => 'Tumpukan gulungan splicing rokok dengan cetakan tepi hijau',
                'colors' => ['#1b3a8a', '#0b1a4a', '#3f7fc4'],
            ],
            [
                'key' => 'cigarette-filter', 'name' => 'Filter Rokok', 'kicker' => 'Cigarette filter',
                'headline' => 'Filter putih yang rapi dan seragam',
                'body' => 'Batang filter untuk rokok, dipasok sebagai komponen siap pakai untuk lini perakitan.',
                'image' => 'images/products/cigarette-filter-cut.webp', 'alt' => 'Tumpukan batang filter rokok berwarna putih',
                'colors' => ['#0f5a5f', '#06282b', '#2fa39b'],
            ],
            [
                'key' => 'tipping-paper', 'name' => 'Tipping Paper', 'kicker' => 'Tipping rokok',
                'headline' => 'Beragam warna dan finishing tipping',
                'body' => 'Kertas tipping untuk menyambung filter dengan batang rokok, tersedia dalam beberapa warna dan tampilan.',
                'image' => 'images/products/tipping-paper-cut.webp', 'alt' => 'Gulungan tipping paper dalam warna kuning, peach, hijau mint, dan putih',
                'colors' => ['#7a4a1d', '#2c1a0a', '#c98a3f'],
            ],
            [
                'key' => 'cigarette-rods', 'name' => 'Cigarette Rods', 'kicker' => 'Batang rokok',
                'headline' => 'Batang rokok siap proses',
                'body' => 'Batang rokok dalam susunan rapi, disiapkan sebagai material lanjutan pada proses produksi.',
                'image' => 'images/products/cigarette-rods-cut.webp', 'alt' => 'Susunan batang rokok berwarna krem',
                'colors' => ['#33402f', '#121a10', '#6f9a5e'],
            ],
        ],
    ],
    'packaging-printing' => [
        'title' => 'Packaging Printing',
        'tagline' => 'Kemasan, mesin cetak, dan hasil cetak',
        'intro' => 'Dari kemasan box dan mesin pengolah kemasan fleksibel hingga cetak jersey, koper, hijab, dan sticker.',
        'products' => [
            ['group' => 'Globalindo', 'key' => 'blue-venture', 'name' => 'Blue Venture', 'kicker' => 'Globalindo · Kemasan', 'headline' => 'Kemasan box untuk produk seafood beku', 'body' => 'Contoh kemasan box berwarna penuh untuk produk makanan beku.', 'image' => 'images/products/blue-venture-cut.webp', 'alt' => 'Kemasan box produk tuna steak dan ikan beku', 'fit' => 'cutout', 'base' => '#d99a1e'],
            ['group' => 'Globalindo', 'key' => 'mesin-cx-104', 'name' => 'Mesin Cetak Offset CX 104', 'kicker' => 'Globalindo · Mesin', 'headline' => 'Cetak offset presisi untuk kemasan', 'body' => 'Mesin cetak offset Heidelberg Speedmaster CX 104 untuk produksi cetak kemasan dengan hasil warna yang konsisten.', 'image' => 'images/products/mesin-cx-104-cut.webp', 'alt' => 'Mesin cetak offset Heidelberg Speedmaster CX 104', 'fit' => 'cutout', 'base' => '#5b6b7a'],
            ['group' => 'Globalindo', 'key' => 'food-pack', 'name' => 'Food Pack', 'kicker' => 'Globalindo · Kemasan', 'headline' => 'Kemasan box untuk beragam makanan', 'body' => 'Contoh kemasan box untuk aneka produk makanan olahan.', 'image' => 'images/products/food-pack-cut.webp', 'alt' => 'Beragam kemasan box produk makanan olahan', 'fit' => 'cutout', 'base' => '#c98324'],
            ['group' => 'Globalindo', 'key' => 'mesin-komori-6-warna-uv', 'name' => 'Mesin Komori 6 Warna + UV', 'kicker' => 'Globalindo · Mesin', 'headline' => 'Cetak offset enam warna dengan UV', 'body' => 'Mesin cetak offset Komori Lithrone G40 enam warna dengan unit UV untuk hasil cetak kemasan yang tajam dan berkilau.', 'image' => 'images/products/mesin-komori-6-warna-uv.webp', 'alt' => 'Mesin cetak offset Komori Lithrone G40 6 warna dengan UV', 'fit' => 'photo', 'base' => '#3a3f4a'],
            ['group' => 'Globalindo', 'key' => 'lesaffre', 'name' => 'Lesaffre', 'kicker' => 'Globalindo · Kemasan', 'headline' => 'Kemasan box produk bakery', 'body' => 'Contoh kemasan box dengan cetakan penuh warna untuk produk bakery.', 'image' => 'images/products/lesaffre-cut.webp', 'alt' => 'Kemasan box produk ragi instan', 'fit' => 'cutout', 'base' => '#b8701f'],
            ['group' => 'HTE Rotopack', 'key' => 'mesin-rotogravure', 'name' => 'Mesin Rotogravure 10 Warna', 'kicker' => 'HTE Rotopack · Mesin', 'headline' => 'Cetak rotogravure sepuluh warna', 'body' => 'Mesin cetak rotogravure 10 warna untuk produksi cetak pada kemasan fleksibel.', 'image' => 'images/products/mesin-rotogravure-cut.webp', 'alt' => 'Mesin rotogravure 10 warna', 'fit' => 'cutout', 'base' => '#c0272d'],
            ['group' => 'HTE Rotopack', 'key' => 'mesin-flexografis', 'name' => 'Mesin Flexografis 10 Warna', 'kicker' => 'HTE Rotopack · Mesin', 'headline' => 'Cetak flexografis sepuluh warna', 'body' => 'Mesin flexografis 10 warna untuk pencetakan label dan kemasan.', 'image' => 'images/products/mesin-flexografis-cut.webp', 'alt' => 'Mesin flexografis 10 warna', 'fit' => 'cutout', 'base' => '#3f566a'],
            ['group' => 'HTE Rotopack', 'key' => 'mesin-slitting', 'name' => 'Mesin Slitting', 'kicker' => 'HTE Rotopack · Mesin', 'headline' => 'Memotong gulungan sesuai lebar', 'body' => 'Mesin slitting untuk membagi gulungan material menjadi lebar yang dibutuhkan.', 'image' => 'images/products/mesin-slitting-cut.webp', 'alt' => 'Mesin slitting', 'fit' => 'cutout', 'base' => '#b8312f'],
            ['group' => 'HTE Rotopack', 'key' => 'mesin-slitting-hobin', 'name' => 'Mesin Slitting Hobin', 'kicker' => 'HTE Rotopack · Mesin', 'headline' => 'Slitting hobin dengan panel kontrol', 'body' => 'Mesin slitting hobin dengan panel kontrol untuk pemotongan gulungan.', 'image' => 'images/products/mesin-slitting-hobin-cut.webp', 'alt' => 'Mesin slitting hobin', 'fit' => 'cutout', 'base' => '#4a5d6a'],
            ['group' => 'HTE Rotopack', 'key' => 'mesin-die-cut', 'name' => 'Mesin Die Cut Rtech', 'kicker' => 'HTE Rotopack · Mesin', 'headline' => 'Die cut untuk label dan kemasan', 'body' => 'Mesin die cut Rtech untuk proses pemotongan bentuk pada material gulungan.', 'image' => 'images/products/mesin-die-cut-cut.webp', 'alt' => 'Mesin die cut Rtech', 'fit' => 'cutout', 'base' => '#c0272d'],
            ['group' => 'HTE Rotopack', 'key' => 'mesin-rewinding', 'name' => 'Mesin Rewinding', 'kicker' => 'HTE Rotopack · Mesin', 'headline' => 'Menggulung ulang material', 'body' => 'Mesin rewinding untuk menggulung ulang dan memeriksa hasil gulungan.', 'image' => 'images/products/mesin-rewinding-cut.webp', 'alt' => 'Mesin rewinding', 'fit' => 'cutout', 'base' => '#546a78'],
            ['group' => 'Top Printing', 'key' => 'cetak-jersey', 'name' => 'Cetak Jersey', 'kicker' => 'Top Printing · Cetak', 'headline' => 'Jersey dengan desain penuh warna', 'body' => 'Cetak desain penuh pada jersey sesuai kebutuhan tim atau komunitas.', 'image' => 'images/products/jersey-cut.webp', 'alt' => 'Jersey dengan cetak desain penuh warna', 'fit' => 'cutout', 'base' => '#15a6d1'],
            ['group' => 'Top Printing', 'key' => 'cetak-koper', 'name' => 'Cetak Koper', 'kicker' => 'Top Printing · Cetak', 'headline' => 'Cover koper dengan cetakan khas', 'body' => 'Cetak desain pada cover koper untuk identitas yang mudah dikenali.', 'image' => 'images/products/koper-cut.webp', 'alt' => 'Koper dengan cetak desain travel', 'fit' => 'cutout', 'base' => '#e04a6a'],
            ['group' => 'Top Printing', 'key' => 'cetak-hijab', 'name' => 'Cetak Hijab', 'kicker' => 'Top Printing · Cetak', 'headline' => 'Motif hijab yang lembut', 'body' => 'Cetak motif pada kain hijab dengan warna yang halus.', 'image' => 'images/products/hijab-cut.webp', 'alt' => 'Hijab bermotif bunga', 'fit' => 'cutout', 'base' => '#7b5cc4'],
            ['group' => 'Top Printing', 'key' => 'cetak-sticker', 'name' => 'Cetak Sticker', 'kicker' => 'Top Printing · Cetak', 'headline' => 'Sticker potong sesuai bentuk', 'body' => 'Cetak sticker dengan potongan sesuai desain untuk label dan promosi.', 'image' => 'images/products/sticker.webp', 'alt' => 'Sticker bulat bergambar jeruk', 'fit' => 'photo', 'base' => '#e8892f'],
            ['group' => 'Top Printing', 'key' => 'automatic-heat-transfer-press', 'name' => 'Automatic Heat Transfer Press Machine', 'kicker' => 'Top Printing · Mesin', 'headline' => 'Transfer panas otomatis untuk kain', 'body' => 'Mesin heat transfer press otomatis dengan sistem roll untuk memindahkan hasil cetak sublimasi ke kain secara merata, tajam, dan konsisten.', 'image' => 'images/products/mesin-hotpress-cut.webp', 'alt' => 'Automatic heat transfer press machine untuk cetak sublimasi pada kain', 'fit' => 'cutout', 'base' => '#a8282f'],
            ['group' => 'Top Printing', 'key' => 'mesin-laser-cutting', 'name' => 'Mesin Laser Cutting', 'kicker' => 'Top Printing · Mesin', 'headline' => 'Potong kain mengikuti pola cetak', 'body' => 'Mesin laser cutting dengan meja berjalan untuk memotong kain hasil cetak sesuai pola dengan rapi dan presisi.', 'image' => 'images/products/mesin-laser-cutting-cut.webp', 'alt' => 'Mesin laser cutting untuk kain hasil cetak', 'fit' => 'cutout', 'base' => '#4a5568'],
            ['group' => 'Top Printing', 'key' => 'mesin-jwei-cutting', 'name' => 'JWEI Cutting Machine', 'kicker' => 'Top Printing · Mesin', 'headline' => 'Potong digital presisi untuk berbagai material', 'body' => 'Mesin cutting digital JWEI dengan kepala potong otomatis di atas meja berjalan, untuk memotong, membuat garis lipat, dan membentuk pola pada karton serta material lembaran dengan akurat dan cepat.', 'image' => 'images/products/mesin-jwei-cutting-cut.webp', 'alt' => 'Mesin JWEI cutting digital dengan meja berjalan', 'fit' => 'cutout', 'base' => '#3d4a63'],
            ['group' => 'Top Printing', 'key' => 'laminating-machine', 'name' => 'Laminating Machine', 'kicker' => 'Top Printing · Mesin', 'headline' => 'Laminasi rapi untuk hasil cetak', 'body' => 'Mesin laminating roll dengan panel kontrol digital untuk melapisi hasil cetak dengan film, sehingga lebih awet, tahan gores, dan tampil lebih menarik.', 'image' => 'images/products/mesin-laminating-cut.webp', 'alt' => 'Laminating machine dengan roll film dan panel kontrol', 'fit' => 'cutout', 'base' => '#b5532f'],
            ['group' => 'Top Printing', 'key' => 'groove-cutting-v-cut', 'name' => 'Groove Cutting Machine V-Cut Board', 'kicker' => 'Top Printing · Mesin', 'headline' => 'Alur V-cut untuk lipatan board yang presisi', 'body' => 'Mesin groove cutting semi otomatis untuk membuat alur V-cut pada board, sehingga hasil lipatan kotak lebih rapi, tajam, dan presisi.', 'image' => 'images/products/mesin-groove-cutting-cut.webp', 'alt' => 'Groove cutting machine untuk V-cut board', 'fit' => 'cutout', 'base' => '#c28a1f'],
            ['group' => 'Top Printing', 'key' => 'manual-forming-pressing', 'name' => 'Manual Forming Pressing Machine', 'kicker' => 'Top Printing · Mesin', 'headline' => 'Pembentuk dan penekan kotak secara manual', 'body' => 'Mesin forming pressing manual dengan panel layar sentuh untuk membentuk dan menekan kotak kemasan, sehingga sudut dan lipatan lebih rapi, kokoh, dan seragam.', 'image' => 'images/products/mesin-manual-forming-pressing-cut.webp', 'alt' => 'Manual forming pressing machine dengan panel layar sentuh', 'fit' => 'cutout', 'base' => '#5a6b7d'],
            ['group' => 'Top Printing', 'key' => 'semi-auto-forming-pressing', 'name' => 'Semi Auto Forming Pressing Machine', 'kicker' => 'Top Printing · Mesin', 'headline' => 'Forming kotak semi otomatis, lebih cepat', 'body' => 'Mesin forming pressing semi otomatis untuk membentuk dan menekan kotak kemasan dengan lebih cepat, konsisten, dan hasil yang presisi pada setiap produksi.', 'image' => 'images/products/mesin-semi-auto-forming-pressing-cut.webp', 'alt' => 'Semi auto forming pressing machine', 'fit' => 'cutout', 'base' => '#46586b'],
            ['group' => 'Top Printing', 'key' => 'digital-printing', 'name' => 'Digital Printing Machine', 'kicker' => 'Top Printing · Mesin', 'headline' => 'Cetak digital cepat tanpa pembuatan plat', 'body' => 'Mesin digital printing untuk produksi cetak jumlah kecil hingga menengah dengan cepat, warna tajam, dan tanpa pembuatan plat, cocok untuk kebutuhan desain yang sering berganti.', 'image' => 'images/products/mesin-digital-printing-cut.webp', 'alt' => 'Mesin digital printing dengan layar kontrol', 'fit' => 'cutout', 'base' => '#8a5a6b'],
            ['group' => 'Top Printing', 'key' => 'sublimation-printer-grando', 'name' => 'Sublimation Printer Grando', 'kicker' => 'Top Printing · Mesin', 'headline' => 'Cetak sublimasi lebar untuk kain', 'body' => 'Printer sublimasi format lebar Grando untuk mencetak desain pada kertas transfer dengan warna cerah dan detail halus, siap dipindahkan ke kain melalui heat transfer press.', 'image' => 'images/products/mesin-sublimation-printer-grando-cut.webp', 'alt' => 'Sublimation printer Grando format lebar', 'fit' => 'cutout', 'base' => '#2f3f55'],
        ],
    ],
    'tobacco-machine' => [
        'title' => 'Tobacco Machine',
        'tagline' => 'Mesin teknologi produksi terdepan',
        'intro' => 'Mesin pembuat rokok hingga mesin pengemasan: wrapper, over wrapper, boxer, dan stamper.',
        'products' => [
            ['key' => 'mk8', 'name' => 'MK8 Machine', 'kicker' => 'Maxtech · Mesin', 'headline' => 'Mesin pembuat rokok kecepatan menengah', 'body' => 'Mesin Pembuat Rokok MK8 mengadopsi prinsip pembentukan tembakau yang dihisap oleh vakum dan kontrol berat badan rata-rata, dan menjadi mesin pembuat rokok dengan ujung saringan dalam kecepatan medium yang lebih tinggi.', 'image' => 'images/products/tm-mk8.webp', 'alt' => 'Mesin pembuat rokok MK8', 'fit' => 'cutout', 'base' => '#414b92'],
            ['key' => 'hlp', 'name' => 'HLP (Hinge Lid Packer)', 'kicker' => 'Maxtech · Mesin', 'headline' => 'Mesin pengemas batangan rokok', 'body' => 'HLP (Hinge Lid Packer) adalah mesin yang berfungsi mengemas batangan rokok. Pada tahap quality control, material input berupa material uji coba (Cigarette Tow). Pemisahan material uji coba dari kemasan rokok saat quality control perlu dilakukan karena material uji coba yang terbatas.', 'image' => 'images/products/tm-hlp.webp', 'alt' => 'Mesin Hinge Lid Packer', 'fit' => 'cutout', 'base' => '#2f6f8f'],
            ['key' => 'mk9', 'name' => 'MK9 Machine', 'kicker' => 'Maxtech · Mesin', 'headline' => 'Pisau ganda dan rotasi lebih senyap', 'body' => 'MK 9 memiliki sistem pisau ganda untuk memotong batang rokok, sistem pemotong seimbang secara dinamis, dan menggunakan bahan berkualitas tinggi untuk memudahkan rotasi pada kecepatan lebih tinggi dengan tingkat kebisingan lebih rendah.', 'image' => 'images/products/tm-mk9.webp', 'alt' => 'Mesin pembuat rokok MK9', 'fit' => 'cutout', 'base' => '#5a4a9a'],
            ['key' => 'wrapper', 'name' => 'Wrapper', 'kicker' => 'Maxtech · Mesin', 'headline' => 'Pembungkus bungkus rokok dengan plastik', 'body' => 'Wrapper ini didesain khusus untuk membungkus bungkus rokok dengan plastik. Mesin pembungkus plastik kami membuat kemasannya halus dan cantik. Lapisan plastik yang membungkus bungkusnya melindungi rokok dari kelembapan dan segala jenis kontaminasi.', 'image' => 'images/products/tm-wrapper.webp', 'alt' => 'Mesin wrapper', 'fit' => 'cutout', 'base' => '#2d7d7a'],
            ['key' => 'over-wrapper', 'name' => 'Over Wrapper', 'kicker' => 'Maxtech · Mesin', 'headline' => 'Pembungkus karton rokok dengan film plastik', 'body' => 'Mesin Over-Wrapping dirancang dan dikembangkan khusus untuk mengemas karton rokok dengan film plastik. Mesin pembungkus karton plastik kami mampu membungkus karton dengan lancar dan sempurna. Produk kemasan jadi berkualitas tinggi di area pengemasan.', 'image' => 'images/products/tm-over-wrapper.webp', 'alt' => 'Mesin over wrapper', 'fit' => 'cutout', 'base' => '#8a4a3a'],
            ['key' => 'boxer', 'name' => 'Boxer', 'kicker' => 'Maxtech · Mesin', 'headline' => 'Pengemasan karton otomatis', 'body' => 'Mesin boxer adalah integrasi teknologi tinggi antara cahaya, listrik, dan gas, yang cocok untuk karton otomatis berbagai produk. Prosesnya meliputi pemindahan produk mentah, pembukaan otomatis dan pengangkutan kotak, pemuatan bahan mentah ke dalam kotak karton, serta penyegelan dan penutupan kedua ujung kotak karton.', 'image' => 'images/products/tm-boxer.webp', 'alt' => 'Mesin boxer', 'fit' => 'cutout', 'base' => '#3a5f9a'],
            ['key' => 'stamper', 'name' => 'Stamper', 'kicker' => 'Maxtech · Mesin', 'headline' => 'Penyegelan dengan label pajak tembakau', 'body' => 'Stamper dirancang dan dikembangkan sendiri, di mana bungkus rokok akan disegel dengan label stempel pajak tembakau, yang dilanjutkan dengan mesin pembungkus.', 'image' => 'images/products/tm-stamper.webp', 'alt' => 'Mesin stamper', 'fit' => 'cutout', 'base' => '#6a4a7a'],
        ],
    ],
    'carton-converting' => [
        'title' => 'Carton & Converting',
        'tagline' => 'Mesin produksi karton dan converting',
        'intro' => 'Mesin cetak, potong, die-cut, perekat, dan penyambung untuk produksi kemasan karton.',
        'products' => [
            ['key' => 'flexo', 'name' => 'Flexo Machine', 'kicker' => 'Multipack · Mesin', 'headline' => 'Mesin cetak flexo untuk kemasan karton', 'body' => 'Mesin cetak flexo bertingkat untuk produksi kemasan karton.', 'image' => 'images/products/cc-flexo.webp', 'alt' => 'Mesin flexo dengan beberapa unit cetak', 'fit' => 'cutout', 'base' => '#1f8fb0'],
            ['key' => 'slitter', 'name' => 'Slitter Machine', 'kicker' => 'Multipack · Mesin', 'headline' => 'Memotong material sesuai lebar', 'body' => 'Mesin slitter untuk memotong material gulungan sesuai lebar yang dibutuhkan.', 'image' => 'images/products/cc-slitter.webp', 'alt' => 'Mesin slitter dengan rol dan panel putih', 'fit' => 'cutout', 'base' => '#2b6f8a'],
            ['key' => 'gluer', 'name' => 'Automatic Gluer Machine', 'kicker' => 'Multipack · Mesin', 'headline' => 'Perekat sambungan kotak otomatis', 'body' => 'Mesin gluer otomatis untuk merekatkan sambungan kotak karton.', 'image' => 'images/products/cc-gluer.webp', 'alt' => 'Mesin automatic gluer di area produksi', 'fit' => 'cutout', 'base' => '#3a8fa5'],
            ['key' => 'die-cut-sirline', 'name' => 'Die-Cut Sirline', 'kicker' => 'Multipack · Mesin', 'headline' => 'Die-cut untuk lembaran karton', 'body' => 'Mesin die-cut Sirline untuk memotong dan membentuk lembaran karton.', 'image' => 'images/products/cc-die-cut-sirline.webp', 'alt' => 'Mesin die-cut Sirline', 'fit' => 'cutout', 'base' => '#25788f'],
            ['key' => 'die-cut-press', 'name' => 'Die-Cut Press', 'kicker' => 'Multipack · Mesin', 'headline' => 'Press untuk membentuk pola potong', 'body' => 'Mesin die-cut press untuk membentuk pola potong pada karton.', 'image' => 'images/products/cc-die-cut-press.webp', 'alt' => 'Mesin die-cut press berwarna hijau', 'fit' => 'cutout', 'base' => '#4a7f8f'],
            ['key' => 'stitching', 'name' => 'Stitching Machine', 'kicker' => 'Multipack · Mesin', 'headline' => 'Menyambung kotak dengan jahitan kawat', 'body' => 'Mesin stitching untuk menyambung sisi kotak karton.', 'image' => 'images/products/cc-stitching.webp', 'alt' => 'Mesin stitching berwarna biru', 'fit' => 'cutout', 'base' => '#1d6f91'],
        ],
    ],
];
