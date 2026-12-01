<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Sistem Pakar Rekomendasi Laptop</title>
</head>

<body>

    <div class="container">
        <div class="header">
            <h1>Sistem Pakar Laptop</h1>
            <p>Rekomendasi laptop terbaik sesuai kebutuhan kuliahmu.</p>
        </div>

        <form action="" method="POST">
            <div class="form-group">
                <label>1. Apa Jurusan Kamu?</label>
                <select name="jurusan" required>
                    <option value="" disabled selected>-- Pilih Jurusan --</option>
                    <option value="Informatika">Informatika</option>
                    <option value="DKV">Desain Komunikasi Visual</option>
                    <option value="Teknik Elektro">Teknik Elektro</option>
                </select>
            </div>

            <div class="form-group">
                <label>2. Berapa Budget Maksimalmu?</label>
                <select name="budget" required>
                    <option value="" disabled selected>-- Pilih Rentang Harga --</option>
                    <option value="murah">Rp 3,5 Juta - 5 Juta (Entry Level)</option>
                    <option value="menengah">Rp 5 Juta - 8 Juta (Mid-Range)</option>
                    <option value="atas">Rp 8 Juta - 20 Juta (High Performance)</option>
                </select>
            </div>

            <div class="form-group">
                <label>3. Bagaimana Tingkat Mobilitasmu?</label>
                <select name="mobilitas" required>
                    <option value="" disabled selected>-- Pilih Tingkat Mobilitas --</option>
                    <option value="tinggi">Mobilitas Tinggi (Butuh Ringan & Awet)</option>
                    <option value="rendah">Mobilitas Rendah (Butuh Layar Lega & Performa)</option>
                </select>
            </div>

            <button type="submit" name="submit" class="btn-submit">Cari Rekomendasi</button>
        </form>

        <?php
        // JIKA TOMBOL SUBMIT DITEKAN
        if (isset($_POST['submit'])) {
            // Menangkap fakta dari user
            $jurusan = $_POST['jurusan'];
            $budget = $_POST['budget'];
            $mobilitas = $_POST['mobilitas'];

            // 1. REPRESENTASI PENGETAHUAN (Decision Table)
            // Struktur Array: [Jurusan][Budget][Mobilitas]
            // 1. REPRESENTASI PENGETAHUAN LENGKAP (Decision Table)
            $knowledge_base = [
                "Informatika" => [
                    "murah" => [
                        "tinggi" => [
                            ["nama" => "Lenovo IdeaPad Slim 1", "harga" => "Rp 4.500.000", "spek" => "RAM 8GB, SSD 256GB. Ringan (1.2kg), baterai awet untuk coding HTML/PHP di kampus.", "gambar" => "images/lenovo-slim1.jpg"],
                            ["nama" => "HP 14s", "harga" => "Rp 4.800.000", "spek" => "Intel N-Series/Ryzen 3, RAM 8GB. Build quality solid, mudah dibawa di tas ransel.", "gambar" => "images/hp-14s.jpg"],
                            ["nama" => "Axioo Hype 5", "harga" => "Rp 4.900.000", "spek" => "Core i5, RAM 8GB. Spesifikasi tinggi di harga murah, portabilitas lumayan.", "gambar" => "images/axioo-hype5.jpg"]
                        ],
                        "rendah" => [
                            ["nama" => "Axioo MyBook Z10", "harga" => "Rp 4.900.000", "spek" => "RAM 8GB, bodi metal, layar lega. Cocok untuk multitasking buka Laragon & Browser di kos.", "gambar" => "images/axioo-z10.jpg"],
                            ["nama" => "Lenovo V15", "harga" => "Rp 4.700.000", "spek" => "Layar 15.6 inci, RAM 8GB. Ruang baca baris kode lebih luas.", "gambar" => "images/lenovo-v15.jpg"],
                            ["nama" => "Acer Aspire 3", "harga" => "Rp 4.600.000", "spek" => "Layar 15.6 inci, SSD 256GB. Performa stabil, bodi agak tebal.", "gambar" => "images/acer-aspire3.jpg"]
                        ]
                    ],
                    "menengah" => [
                        "tinggi" => [
                            ["nama" => "MSI Modern 14", "harga" => "Rp 7.200.000", "spek" => "Core i5, RAM 8GB. Keyboard sangat nyaman untuk mengetik kode berjam-jam, sangat ringan.", "gambar" => "images/msi-modern-14.jpg"],
                            ["nama" => "Asus Vivobook 14", "harga" => "Rp 7.500.000", "spek" => "Ryzen 5, RAM 8GB/16GB. Kencang untuk menjalankan Virtual Machine.", "gambar" => "images/asus-vivobook-14.jpg"],
                            ["nama" => "Acer Swift 3", "harga" => "Rp 7.800.000", "spek" => "Sasis aluminium tipis, baterai tahan seharian untuk ngoding di kafe.", "gambar" => "images/acer-swift-3.jpg"]
                        ],
                        "rendah" => [
                            ["nama" => "Lenovo IdeaPad Gaming 3", "harga" => "Rp 7.900.000", "spek" => "Ryzen 5, GTX 1650. Mesin tangguh dengan pendingin ganda untuk kompilasi kode berat.", "gambar" => "images/ideapad-gaming3.jpg"],
                            ["nama" => "Acer Nitro 5 (Bekas/Promo)", "harga" => "Rp 7.500.000", "spek" => "Sistem pendingin besar, performa maksimal tapi bobot cukup berat (2.3kg).", "gambar" => "images/acer-nitro-5.jpg"],
                            ["nama" => "Asus TUF F15 (Bekas)", "harga" => "Rp 7.800.000", "spek" => "Standar militer, kuat untuk running database besar dan main game di kos.", "gambar" => "images/asus-tuf-f15.jpg"]
                        ]
                    ],
                    "atas" => [
                        "tinggi" => [
                            ["nama" => "MacBook Air M1", "harga" => "Rp 12.500.000", "spek" => "Chip M1, RAM 8GB. Standar emas programmer, Unix-based, baterai tiada tanding.", "gambar" => "images/macbook-air-m1.jpg"],
                            ["nama" => "Asus Zenbook 14", "harga" => "Rp 15.000.000", "spek" => "Layar OLED, RAM 16GB. Sangat portabel dengan performa tinggi.", "gambar" => "images/asus-zenbook-14.jpg"],
                            ["nama" => "Lenovo Yoga Slim 7", "harga" => "Rp 14.500.000", "spek" => "Desain premium, tipis, sangat responsif untuk running Docker/Subnetting.", "gambar" => "images/lenovo-yoga-slim7.jpg"]
                        ],
                        "rendah" => [
                            ["nama" => "Lenovo Legion 5", "harga" => "Rp 18.000.000", "spek" => "Desktop replacement. CPU rata kanan untuk melatih model Machine Learning lokal.", "gambar" => "images/lenovo-legion-5.jpg"],
                            ["nama" => "Asus ROG Strix G15", "harga" => "Rp 19.500.000", "spek" => "Sistem pendingin liquid metal, tidak akan panas meski dipakai kompilasi berjam-jam.", "gambar" => "images/asus-rog-strix.jpg"],
                            ["nama" => "Acer Predator Helios", "harga" => "Rp 19.000.000", "spek" => "GPU RTX 40-series, performa workstation, bobot cukup berat.", "gambar" => "images/acer-predator.jpg"]
                        ]
                    ]
                ],

                "DKV" => [
                    "murah" => [
                        "tinggi" => [
                            ["nama" => "Advan Workpro", "harga" => "Rp 4.900.000", "spek" => "Core i5, RAM 8GB, Layar IPS 14 inci. Akurasi warna cukup baik untuk Photoshop dasar.", "gambar" => "images/advan-workpro.jpg"],
                            ["nama" => "Infinix Inbook X2", "harga" => "Rp 4.800.000", "spek" => "Layar sRGB 100%, bodi metal ringan. Sangat langka di harga ini, cocok untuk desain.", "gambar" => "images/infinix-x2.jpg"],
                            ["nama" => "Asus E410", "harga" => "Rp 4.500.000", "spek" => "Desain unik, sangat ringan. Cukup untuk sketch ringan atau Figma.", "gambar" => "images/asus-e410.jpg"]
                        ],
                        "rendah" => [
                            ["nama" => "HP 15s", "harga" => "Rp 4.900.000", "spek" => "Layar 15.6 inci IPS. Memberikan ruang kanvas/timeline yang lega untuk editing.", "gambar" => "images/hp-15s.jpg"],
                            ["nama" => "Lenovo V15 (IPS)", "harga" => "Rp 4.800.000", "spek" => "Layar anti-glare 15 inci. Nyaman untuk melihat warna dalam waktu lama.", "gambar" => "images/lenovo-v15-ips.jpg"],
                            ["nama" => "Acer Aspire 3 (15\")", "harga" => "Rp 4.700.000", "spek" => "Layar besar, performa standar untuk corel draw dan ilustrasi.", "gambar" => "images/acer-aspire3-15.jpg"]
                        ]
                    ],
                    "menengah" => [
                        "tinggi" => [
                            ["nama" => "Asus Vivobook Go 14 OLED", "harga" => "Rp 7.800.000", "spek" => "Layar OLED murni. Warna hitam pekat, sangat direkomendasikan untuk akurasi warna DKV.", "gambar" => "images/asus-vivobook-oled.jpg"],
                            ["nama" => "HP Pavilion Aero 13", "harga" => "Rp 7.900.000", "spek" => "Bobot di bawah 1kg, layar sRGB tinggi. Mudah dipindah-pindah saat presentasi karya.", "gambar" => "images/hp-aero-13.jpg"],
                            ["nama" => "Lenovo IdeaPad Slim 5", "harga" => "Rp 7.700.000", "spek" => "Layar IPS tajam, sasis aluminium, baterai kuat untuk rendering ringan di luar.", "gambar" => "images/ideapad-slim5.jpg"]
                        ],
                        "rendah" => [
                            ["nama" => "Asus Vivobook 15X OLED", "harga" => "Rp 8.000.000", "spek" => "Layar 15.6 OLED. Ruang kerja visual luar biasa tajam dan lega.", "gambar" => "images/asus-vivobook-15x.jpg"],
                            ["nama" => "MSI Bravo 15", "harga" => "Rp 7.900.000", "spek" => "GPU Radeon RX. Tangguh untuk render video Premiere Pro, layar cukup memadai.", "gambar" => "images/msi-bravo-15.jpg"],
                            ["nama" => "Acer Swift 3 (15\")", "harga" => "Rp 7.500.000", "spek" => "Layar besar 100% sRGB, performa stabil untuk editing foto/video berjam-jam.", "gambar" => "images/acer-swift3-15.jpg"]
                        ]
                    ],
                    "atas" => [
                        "tinggi" => [
                            ["nama" => "MacBook Pro 14 (M2/M3)", "harga" => "Rp 19.500.000", "spek" => "Layar Liquid Retina XDR. Standar wajib industri kreatif, render video tanpa hambatan.", "gambar" => "images/macbook-pro-14.jpg"],
                            ["nama" => "Asus Zenbook 14X OLED", "harga" => "Rp 17.000.000", "spek" => "Layar 2.8K OLED. Visual luar biasa tajam, sangat portabel untuk desainer nomaden.", "gambar" => "images/asus-zenbook-14x.jpg"],
                            ["nama" => "Lenovo Yoga Pro 7", "harga" => "Rp 16.500.000", "spek" => "Diciptakan khusus untuk kreator konten, color gamut luas dan CPU kencang.", "gambar" => "images/lenovo-yoga-pro7.jpg"]
                        ],
                        "rendah" => [
                            ["nama" => "Asus ROG Zephyrus G14/G15", "harga" => "Rp 18.500.000", "spek" => "Layar Pantone Validated. Rendering 3D (Blender/Maya) super cepat, desain elegan.", "gambar" => "images/rog-zephyrus.jpg"],
                            ["nama" => "Lenovo Legion 5 Pro", "harga" => "Rp 19.000.000", "spek" => "Layar 16 inci WQXGA 100% sRGB. Visual super lega dan GPU berdaya tinggi.", "gambar" => "images/legion-5-pro.jpg"],
                            ["nama" => "MSI Creator M16", "harga" => "Rp 18.000.000", "spek" => "Layar 16:10 rasio emas untuk desainer, kartu grafis khusus rendering.", "gambar" => "images/msi-creator.jpg"]
                        ]
                    ]
                ],

                "Teknik Elektro" => [
                    "murah" => [
                        "tinggi" => [
                            ["nama" => "HP 14s", "harga" => "Rp 4.700.000", "spek" => "Desain ringkas, bodi plastik kokoh. Mudah diselipkan saat bolak-balik lab fisika.", "gambar" => "images/hp-14s-elektro.jpg"],
                            ["nama" => "Lenovo V14", "harga" => "Rp 4.600.000", "spek" => "Durabilitas lumayan tangguh untuk penggunaan keras di lingkungan praktikum.", "gambar" => "images/lenovo-v14.jpg"],
                            ["nama" => "Acer TravelMate Spin", "harga" => "Rp 4.900.000", "spek" => "Engsel kuat, cocok untuk mobilitas tinggi anak teknik.", "gambar" => "images/acer-travelmate.jpg"]
                        ],
                        "rendah" => [
                            ["nama" => "Dell Inspiron 15", "harga" => "Rp 4.900.000", "spek" => "Mesin bandel, dilengkapi numpad penuh untuk input data hitungan matematis sirkuit.", "gambar" => "images/dell-inspiron-15.jpg"],
                            ["nama" => "Asus VivoBook 15", "harga" => "Rp 4.800.000", "spek" => "Layar lega, keyboard empuk dengan numpad. Cocok dikerjakan di meja kos.", "gambar" => "images/asus-vivobook-15.jpg"],
                            ["nama" => "Lenovo IdeaPad 3 (15\")", "harga" => "Rp 4.700.000", "spek" => "Performa stabil dan sirkulasi udara baik untuk simulasi Proteus ringan.", "gambar" => "images/ideapad-3-15.jpg"]
                        ]
                    ],
                    "menengah" => [
                        "tinggi" => [
                            ["nama" => "Lenovo ThinkPad E14", "harga" => "Rp 7.900.000", "spek" => "Standar militer (MIL-STD). Tahan banting, tahan tumpahan air, pilihan wajib anak teknik.", "gambar" => "images/thinkpad-e14.jpg"],
                            ["nama" => "Dell Vostro 14", "harga" => "Rp 7.500.000", "spek" => "Sasis kokoh, performa CPU sangat stabil untuk menjalankan MATLAB.", "gambar" => "images/dell-vostro.jpg"],
                            ["nama" => "MSI Modern 14", "harga" => "Rp 7.200.000", "spek" => "Ringan tapi kuat, port cukup lengkap untuk menyambung ke mikrokontroler (Arduino).", "gambar" => "images/msi-modern-14-elektro.jpg"]
                        ],
                        "rendah" => [
                            ["nama" => "HP Victus 15", "harga" => "Rp 7.900.000", "spek" => "Desain kalem dengan GPU tambahan. Lancar untuk AutoCAD 2D dan 3D dasar.", "gambar" => "images/hp-victus-15.jpg"],
                            ["nama" => "Acer Nitro 5", "harga" => "Rp 7.800.000", "spek" => "Kipas kencang, suhu terjaga walau sedang simulasi kelistrikan berjam-jam.", "gambar" => "images/acer-nitro-5-elektro.jpg"],
                            ["nama" => "Lenovo IdeaPad Gaming 3", "harga" => "Rp 7.900.000", "spek" => "Sangat tangguh menjalankan software engineering berat dengan harga terjangkau.", "gambar" => "images/ideapad-gaming3-elektro.jpg"]
                        ]
                    ],
                    "atas" => [
                        "tinggi" => [
                            ["nama" => "Lenovo ThinkPad T14", "harga" => "Rp 17.500.000", "spek" => "Ketahanan ekstrem, keyboard terbaik. Laptop teknik paling legendaris sepanjang masa.", "gambar" => "images/thinkpad-t14.jpg"],
                            ["nama" => "Dell XPS 13", "harga" => "Rp 18.000.000", "spek" => "Bodi serat karbon, sangat premium, ringan dibawa ke lapangan/pabrik.", "gambar" => "images/dell-xps-13.jpg"],
                            ["nama" => "Asus ExpertBook B9", "harga" => "Rp 19.000.000", "spek" => "Super ringan (di bawah 1kg) dengan standar militer, keamanan tingkat enterprise.", "gambar" => "images/asus-expertbook.jpg"]
                        ],
                        "rendah" => [
                            ["nama" => "Lenovo ThinkPad P Series", "harga" => "Rp 19.500.000", "spek" => "Mobile workstation murni. Dirancang untuk perhitungan medan elektromagnetik rumit.", "gambar" => "images/thinkpad-p.jpg"],
                            ["nama" => "HP Omen 16", "harga" => "Rp 18.500.000", "spek" => "Layar besar, CPU Intel H-Series. Kalkulasi data lab langsung selesai dalam hitungan detik.", "gambar" => "images/hp-omen-16.jpg"],
                            ["nama" => "Acer Nitro 16", "harga" => "Rp 17.500.000", "spek" => "Pendingin raksasa, mesin siap disiksa untuk mendesain PCB kompleks non-stop.", "gambar" => "images/acer-nitro-16.jpg"]
                        ]
                    ]
                ]
            ];

            // 2. MESIN INFERENSI DENGAN FALLBACK (Pelacakan Berjenjang)
            $hasil_rekomendasi = [];
            $pesan_status = "";

            if (isset($knowledge_base[$jurusan][$budget][$mobilitas])) {
                // LEVEL 1: Exact Match (Sangat Akurat)
                $hasil_rekomendasi = $knowledge_base[$jurusan][$budget][$mobilitas];
                $pesan_status = "Berdasarkan kebutuhan <strong>$jurusan</strong> dengan budget <strong>$budget</strong> dan mobilitas <strong>$mobilitas</strong>, berikut 3 pilihan terbaikmu:";
            } elseif (isset($knowledge_base[$jurusan][$budget])) {
                // LEVEL 2: Relaxed Constraint (Pelonggaran Syarat Mobilitas)
                // AI akan mengambil data mobilitas apa saja yang tersedia di budget tersebut
                $mobilitas_tersedia = array_key_first($knowledge_base[$jurusan][$budget]);
                $hasil_rekomendasi = $knowledge_base[$jurusan][$budget][$mobilitas_tersedia];
                $pesan_status = "<span style='color: #D97706;'>Peringatan: Kriteria mobilitas spesifik belum tersedia. Menampilkan rekomendasi alternatif terbaik untuk <strong>$jurusan</strong> di rentang harga <strong>$budget</strong>.</span>";
            } else {
                // LEVEL 3: Aturan Sapu Jagat (Default Rule)
                $hasil_rekomendasi = [
                    ["nama" => "Lenovo IdeaPad Slim 3", "harga" => "Rp 6.500.000", "spek" => "Laptop standar mahasiswa. RAM 8GB, SSD 512GB. Aman untuk segala tugas.", "gambar" => "images/default1.jpg"],
                    ["nama" => "Asus Vivobook 14", "harga" => "Rp 6.800.000", "spek" => "Core i3/Ryzen 3, RAM 8GB. Awet dan performa stabil.", "gambar" => "images/default2.jpg"],
                    ["nama" => "Acer Aspire 5", "harga" => "Rp 6.300.000", "spek" => "Tangguh untuk nugas sehari-hari dan portnya lengkap.", "gambar" => "images/default3.jpg"]
                ];
                $pesan_status = "<span style='color: #DC2626;'>Maaf, data untuk kombinasi <strong>$jurusan</strong> dan <strong>$budget</strong> belum dimasukkan. Namun, berikut 3 laptop 'Sapu Jagat' standar yang pasti cocok untuk mahasiswa mana pun:</span>";
            }

            // 3. OUTPUT HASIL (Mencetak Keputusan AI)
            echo "<div class='result-container'>";
            echo "<h2>Hasil Keputusan Sistem Pakar:</h2>";
            echo "<p>$pesan_status</p>";

            foreach ($hasil_rekomendasi as $laptop) {
                echo "
                <div class='laptop-card'>
                    <img src='{$laptop['gambar']}' alt='{$laptop['nama']}' class='laptop-img'>
                    <div class='laptop-info'>
                        <h3>{$laptop['nama']}</h3>
                        <p class='harga'>{$laptop['harga']}</p>
                        <p class='spek'>{$laptop['spek']}</p>
                    </div>
                </div>
                ";
            }
            echo "</div>";
        }
        ?>

    </div>
</body>

</html>