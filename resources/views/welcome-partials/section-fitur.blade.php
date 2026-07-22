<section id="fitur" class="features-section">
    <div class="container">
        <div class="text-center">
            <p class="section-label">Fitur Unggulan</p>
            <h2 class="section-title">Semua yang Anda Butuhkan</h2>
            <p class="section-subtitle">
                Dari pencatatan hingga pelaporan, semuanya tersedia dalam satu platform yang mudah digunakan.
            </p>
        </div>

        <div class="row g-4">
            @php
                $fiturs = [
                    [
                        'icon'      => 'bi-box-seam-fill',
                        'icon_cls'  => 'feature-icon-1',
                        'judul'     => 'Manajemen Barang',
                        'deskripsi' => 'Tambah, edit, dan hapus data barang dengan mudah. Lengkap dengan kode barang, kategori, lokasi, jumlah, kondisi, hingga foto barang.',
                    ],
                    [
                        'icon'      => 'bi-bar-chart-line-fill',
                        'icon_cls'  => 'feature-icon-2',
                        'judul'     => 'Laporan Real-Time',
                        'deskripsi' => 'Pantau kondisi stok barang secara langsung. Cetak laporan inventaris lengkap hanya dalam satu klik untuk kebutuhan administrasi.',
                    ],
                    [
                        'icon'      => 'bi-people-fill',
                        'icon_cls'  => 'feature-icon-3',
                        'judul'     => 'Kontrol Akses Multi-User',
                        'deskripsi' => 'Kelola tim dengan role Admin dan Staff yang berbeda. Setiap pengguna memiliki hak akses yang sesuai dengan tanggung jawabnya.',
                    ],
                    [
                        'icon'      => 'bi-search',
                        'icon_cls'  => 'feature-icon-4',
                        'judul'     => 'Pencarian & Filter Instan',
                        'deskripsi' => 'Cari aset Anda secara instan berdasarkan nama atau kode barang, lengkap dengan sistem filter kategori dan lokasi penempatan terintegrasi.',
                    ],
                    [
                        'icon'      => 'bi-tags-fill',
                        'icon_cls'  => 'feature-icon-5',
                        'judul'     => 'Kategori & Lokasi Kustom',
                        'deskripsi' => 'Buat klasifikasi penempatan lokasi dan kategori barang tak terbatas untuk kemudahan pengelompokan aset di sekolah.',
                    ],
                    [
                        'icon'      => 'bi-shield-lock-fill',
                        'icon_cls'  => 'feature-icon-6',
                        'judul'     => 'Keamanan Sesi & Data',
                        'deskripsi' => 'Keamanan terjamin dengan enkripsi password modern, proteksi CSRF di setiap form, serta pembatasan middleware role yang ketat.',
                    ],
                ];
            @endphp

            @foreach ($fiturs as $fitur)
                <x-card-fitur
                    :icon="$fitur['icon']"
                    :icon-cls="$fitur['icon_cls']"
                    :judul="$fitur['judul']"
                    :deskripsi="$fitur['deskripsi']"
                />
            @endforeach
        </div>
    </div>
</section>
