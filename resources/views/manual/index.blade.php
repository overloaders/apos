<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manual Book - APOS POS Supermarket</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f8f9fa;
            color: #333;
            line-height: 1.6;
        }
        .manual-header {
            background: linear-gradient(135deg, #0d6efd 0%, #0a58ca 100%);
            color: #fff;
            padding: 3rem 0 2rem;
            margin-bottom: 2rem;
        }
        .manual-header h1 {
            font-weight: 700;
            margin-bottom: 0.5rem;
        }
        .manual-header p {
            opacity: 0.9;
            margin-bottom: 0;
        }
        .sidebar {
            position: sticky;
            top: 1rem;
            height: fit-content;
        }
        .sidebar .nav-link {
            color: #495057;
            padding: 0.6rem 1rem;
            border-radius: 0.5rem;
            margin-bottom: 0.25rem;
            transition: all 0.2s;
            font-size: 0.9rem;
            display: block;
        }
        .sidebar .nav-link:hover, .sidebar .nav-link.active {
            background: #0d6efd;
            color: #fff;
        }
        .content-area {
            background: #fff;
            border-radius: 0.75rem;
            box-shadow: 0 0.5rem 1rem rgba(0,0,0,0.05);
            padding: 2rem;
            min-height: 600px;
        }
        .content-area h2 {
            color: #0d6efd;
            border-bottom: 2px solid #0d6efd;
            padding-bottom: 0.5rem;
            margin-top: 2rem;
        }
        .content-area h3 {
            color: #0a58ca;
            margin-top: 1.5rem;
        }
        .content-area h4 {
            color: #495057;
            margin-top: 1rem;
        }
        .content-area p, .content-area li {
            font-size: 0.95rem;
        }
        .content-area table {
            width: 100%;
            border-collapse: collapse;
            margin: 1rem 0;
            font-size: 0.85rem;
        }
        .content-area table th, .content-area table td {
            border: 1px solid #dee2e6;
            padding: 0.5rem 0.75rem;
            vertical-align: top;
        }
        .content-area table th {
            background: #f1f3f5;
            color: #495057;
        }
        .feature-card {
            border: 1px solid #dee2e6;
            border-radius: 0.5rem;
            padding: 1.25rem;
            margin-bottom: 1rem;
            background: #fff;
        }
        .feature-card h5 {
            color: #0d6efd;
            margin-bottom: 0.75rem;
            font-size: 1rem;
        }
        .alert-info {
            background: #e7f1ff;
            border-color: #b8d4ff;
            color: #0a58ca;
            border-radius: 0.5rem;
            padding: 1rem;
            margin: 1.5rem 0;
        }
        .alert-warning {
            background: #fff3cd;
            border-color: #ffeeba;
            color: #856404;
            border-radius: 0.5rem;
            padding: 1rem;
            margin: 1.5rem 0;
        }
        .flow-step {
            display: inline-block;
            background: #0d6efd;
            color: #fff;
            padding: 0.5rem 1rem;
            border-radius: 2rem;
            margin: 0.25rem;
            font-size: 0.85rem;
            font-weight: 600;
        }
        .flow-arrow {
            color: #6c757d;
            margin: 0 0.5rem;
        }
        .screenshot {
            border: 1px solid #dee2e6;
            border-radius: 0.5rem;
            margin: 1rem 0;
            overflow: hidden;
            background: #fff;
        }
        .screenshot img {
            width: 100%;
            height: auto;
            display: block;
        }
        .screenshot-caption {
            padding: 0.75rem 1rem;
            font-size: 0.85rem;
            color: #6c757d;
            background: #f8f9fa;
            border-top: 1px solid #dee2e6;
        }
        .relation-badge {
            display: inline-block;
            background: #e9ecef;
            color: #495057;
            padding: 0.25rem 0.5rem;
            border-radius: 0.25rem;
            font-size: 0.75rem;
            margin: 0.125rem;
        }
        .modul-card {
            border: 1px solid #dee2e6;
            border-left: 4px solid #0d6efd;
            border-radius: 0.5rem;
            padding: 1rem;
            margin-bottom: 1rem;
            background: #fff;
        }
        .modul-card h4 {
            color: #0d6efd;
            margin-top: 0;
        }
        .modul-card .badge {
            font-size: 0.7rem;
        }
        @media (max-width: 768px) {
            .sidebar {
                position: static;
                margin-bottom: 2rem;
            }
        }
    </style>
</head>
<body>
    <header class="manual-header">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h1><i class="fas fa-book-open mr-2"></i>Manual Book APOS</h1>
                    <p>Panduan lengkap penggunaan sistem Point of Sale APOS untuk ritel dan supermarket, termasuk kegunaan setiap modul dan hubungan antar modul.</p>
                </div>
                <div class="col-md-4 text-md-right">
                    <a href="{{ url('login') }}" class="btn btn-light mr-2"><i class="fas fa-sign-in-alt mr-1"></i>Masuk ke Aplikasi</a>
                    <a href="/" class="btn btn-light"><i class="fas fa-home mr-1"></i>Beranda</a>
                </div>
            </div>
        </div>
    </header>

    <div class="container">
        <div class="row">
            <div class="col-lg-3">
                <nav class="sidebar">
                    <ul class="nav flex-column">
                        <li class="nav-item"><a class="nav-link active" href="#tentang"><i class="fas fa-info-circle mr-2"></i>1. Tentang APOS</a></li>
                        <li class="nav-item"><a class="nav-link" href="#alur"><i class="fas fa-arrows-alt-h mr-2"></i>2. Alur Kerja Bisnis</a></li>
                        <li class="nav-item"><a class="nav-link" href="#hubungan"><i class="fas sitemap mr-2"></i>3. Hubungan Antar Modul</a></li>
                        <li class="nav-item"><a class="nav-link" href="#dashboard"><i class="fas fa-tachometer-alt mr-2"></i>4. Dashboard</a></li>
                        <li class="nav-item"><a class="nav-link" href="#master"><i class="fas fa-database mr-2"></i>5. Master Data</a></li>
                        <li class="nav-item"><a class="nav-link" href="#pembelian"><i class="fas fa-shopping-cart mr-2"></i>6. Pembelian</a></li>
                        <li class="nav-item"><a class="nav-link" href="#inventori"><i class="fas fa-box mr-2"></i>7. Inventori</a></li>
                        <li class="nav-item"><a class="nav-link" href="#pos"><i class="fas fa-cash-register mr-2"></i>8. POS Kasir</a></li>
                        <li class="nav-item"><a class="nav-link" href="#member"><i class="fas fa-user-tag mr-2"></i>9. Member & Promosi</a></li>
                        <li class="nav-item"><a class="nav-link" href="#keuangan"><i class="fas fa-money-bill-wave mr-2"></i>10. Keuangan</a></li>
                        <li class="nav-item"><a class="nav-link" href="#laporan"><i class="fas fa-chart-bar mr-2"></i>11. Laporan</a></li>
                        <li class="nav-item"><a class="nav-link" href="#pengaturan"><i class="fas fa-cog mr-2"></i>12. Pengaturan</a></li>
                        <li class="nav-item"><a class="nav-link" href="#role"><i class="fas fa-user-shield mr-2"></i>13. Role & Hak Akses</a></li>
                    </ul>
                </nav>
            </div>

            <div class="col-lg-9">
                <div class="content-area" id="manual-content">

                    <section id="tentang">
                        <h2><i class="fas fa-store mr-2"></i>1. Tentang APOS</h2>
                        <p><strong>APOS - POS Supermarket</strong> adalah aplikasi Point of Sale (POS) berbasis web yang dirancang untuk manajemen ritel dan supermarket. Sistem ini menggabungkan semua aspek operasional toko — dari penjualan di kasir, pembelian dari supplier, manajemen stok, hingga laporan keuangan — dalam satu platform terintegrasi.</p>
                        <p>Tujuan utama APOS adalah membantu pemilik toko dan staf dalam:</p>
                        <ul>
                            <li><strong>Mencatat transaksi penjualan</strong> secara akurat dan cepat di kasir</li>
                            <li><strong>Mengelola stok barang</strong> sehingga tidak ada kekurangan atau kelebihan stok yang tidak tercatat</li>
                            <li><strong>Mencatat pembelian</strong> dari supplier dan melacak penerimaan barang</li>
                            <li><strong>Mengelola member</strong> dengan diskon dan poin loyalitas</li>
                            <li><strong>Menghasilkan laporan</strong> penjualan, pembelian, stok, dan keuangan untuk pengambilan keputusan</li>
                        </ul>
                        <div class="alert alert-info">
                            <strong><i class="fas fa-info-circle mr-2"></i>Catatan Penting:</strong> Manual book ini bersifat publik dan tidak memerlukan login. Namun, semua fitur dalam aplikasi APOS tetap memerlukan autentikasi user dengan role dan hak akses yang sesuai.
                        </div>
                        <div class="screenshot">
                            <img src="{{ asset('screenshots/manual/dashboard.png') }}" alt="Dashboard APOS">
                            <div class="screenshot-caption">Gambar 1: Tampilan Dashboard APOS — pusat komando utama sistem</div>
                        </div>
                    </section>

                    <section id="alur">
                        <h2><i class="fas fa-arrows-alt-h mr-2"></i>2. Alur Kerja Bisnis (Business Process Flow)</h2>
                        <p>Sebelum memahami setiap modul, penting untuk memahami alur data di APOS. Data mengalir dari satu modul ke modul lain secara otomatis, sehingga satu transaksi dapat mempengaruhi beberapa modul sekaligus.</p>

                        <h3>Alur Utama: Dari Pembelian hingga Penjualan</h3>
                        <div style="text-align:center; margin: 1rem 0;">
                            <span class="flow-step">Master Data Produk</span>
                            <span class="flow-arrow">→</span>
                            <span class="flow-step">Pembelian (PO)</span>
                            <span class="flow-arrow">→</span>
                            <span class="flow-step">Penerimaan Stok</span>
                            <span class="flow-arrow">→</span>
                            <span class="flow-step">Inventori (Stok)</span>
                            <span class="flow-arrow">→</span>
                            <span class="flow-step">POS Kasir (Penjualan)</span>
                            <span class="flow-arrow">→</span>
                            <span class="flow-step">Laporan & Keuangan</span>
                        </div>

                        <div class="modul-card">
                            <h4><i class="fas fa-database mr-2"></i>Langkah 1: Master Data Produk</h4>
                            <p>Semua barang yang akan dijual harus terlebih dahulu diinput ke Master Data Produk. Produk mencakup nama, barcode, SKU, kategori, brand, unit, harga jual, harga member, dan minimal stok. Data ini menjadi acuan untuk semua modul lain.</p>
                        </div>

                        <div class="modul-card">
                            <h4><i class="fas fa-shopping-cart mr-2"></i>Langkah 2: Pembelian (Purchase Order)</h4>
                            <p>Ketika stok menipis, toko membuat Purchase Order (PO) ke supplier untuk memesan barang. PO mencantumkan produk yang dibeli, jumlah, dan harga belian. PO dapat dalam status draft, ordered, partial, received, atau cancelled.</p>
                        </div>

                        <div class="modul-card">
                            <h4><i class="fas fa-truck mr-2"></i>Langkah 3: Penerimaan Stok (Receiving)</h4>
                            <p>Barang yang diterima dari supplier dicatat melalui modul Penerimaan. Saat penerimaan dikonfirmasi, stok di Inventori otomatis bertambah. Ini adalah titik di mana pembelian berdampak pada stok fisik.</p>
                        </div>

                        <div class="modul-card">
                            <h4><i class="fas fa-box mr-2"></i>Langkah 4: Manajemen Inventori</h4>
                            <p>Stok barang dikelola per produk per gudang. Toko dapat melakukan adjustment stok, mutasi antar gudang, dan opname stok untuk mencocokkan stok sistem dengan stok fisik.</p>
                        </div>

                        <div class="modul-card">
                            <h4><i class="fas fa-cash-register mr-2"></i>Langkah 5: POS Kasir (Penjualan)</h4>
                            <p>Ketika pelanggan membeli barang, transaksi dicatat di POS Kasir. Sistem memotong stok otomatis, mencatat penjualan, dan jika pelanggan adalah member, poin serta diskon member akan diterapkan. Struk dicetak sebagai bukti transaksi.</p>
                        </div>

                        <div class="modul-card">
                            <h4><i class="fas fa-chart-bar mr-2"></i>Langkah 6: Laporan & Keuangan</h4>
                            <p>Semua transaksi penjualan, pembelian, dan pengeluaran dikumpulkan untuk dibuat laporan. Laporan penjualan, laba rugi, arus kas, dan pergerakan stok membantu pemilik toko menilai kinerja bisnis.</p>
                        </div>
                    </section>

                    <section id="hubungan">
                        <h2><i class="fas fa-sitemap mr-2"></i>3. Hubungan Antar Modul</h2>
                        <p>APOS bukan sekumpulan modul yang berdiri sendirian. Setiap modul saling terhubung — satu tindakan di satu modul dapat secara otomatis memperbarui data di modul lain. Berikut adalah peta hubungan antar modul:</p>

                        <div class="alert alert-warning">
                            <strong><i class="fas fa-exclamation-triangle mr-2"></i>Penting:</strong> Memahami hubungan antar modul sangat penting agar tidak terjadi kesalahan pencatatan. Misalnya, jika Anda menerima barang di Penerimaan tanpa ada PO, stok akan bertambah tapi tidak ada catatan pembelian yang mendukung.
                        </div>

                        <h3>Tabel Hubungan Antar Modul</h3>
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Modul Sumber</th>
                                    <th>Aksi</th>
                                    <th>Modul yang Terpengaruh</th>
                                    <th>Apa yang Terjadi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><strong>Master Data Produk</strong></td>
                                    <td>Menambah/mengedit produk</td>
                                    <td>POS Kasir, Pembelian, Inventori, Laporan</td>
                                    <td>Produk muncul di daftar kasir, dapat dibeli di PO, dan dapat dilacak stoknya di inventori</td>
                                </tr>
                                <tr>
                                    <td><strong>Pembelian (PO)</strong></td>
                                    <td>Membuat PO baru</td>
                                    <td>Penerimaan, Keuangan</td>
                                    <td>PO menunggu penerimaan; jika sudah diterima, dapat mencatat expense biaya pembelian</td>
                                </tr>
                                <tr>
                                    <td><strong>Penerimaan Stok</strong></td>
                                    <td>Menerima barang dari PO</td>
                                    <td>Inventori (Stok)</td>
                                    <td>Stok barang bertambah di gudang yang ditentukan</td>
                                </tr>
                                <tr>
                                    <td><strong>POS Kasir</strong></td>
                                    <td>Transaksi penjualan</td>
                                    <td>Inventori, Member, Laporan, Keuangan</td>
                                    <td>Stok berkurang; member dapat poin & diskon; penjualan masuk laporan & arus kas</td>
                                </tr>
                                <tr>
                                    <td><strong>Member & Promosi</strong></td>
                                    <td>Member berbelanja di POS</td>
                                    <td>POS Kasir, Laporan</td>
                                    <td>Diskon member & poin diterapkan; riwayat transaksi member tersimpan</td>
                                </tr>
                                <tr>
                                    <td><strong>Inventori (Opname)</strong></td>
                                    <td>Approve hasil opname</td>
                                    <td>Inventori (Stok), Keuangan</td>
                                    <td>Stok disesuaikan; selisih opname otomatis jadi expense di keuangan</td>
                                </tr>
                                <tr>
                                    <td><strong>Keuangan (Expense)</strong></td>
                                    <td>Mencatat pengeluaran</td>
                                    <td>Laporan (Arus Kas, Laba Rugi)</td>
                                    <td>Pengeluaran muncul di laporan arus kas & laba rugi</td>
                                </tr>
                            </tbody>
                        </table>

                        <h3>Contoh Skenario Lengkap</h3>
                        <div class="feature-card">
                            <h5><i class="fas fa-shopping-basket mr-2"></i>Skenario: Toko menjual beras ke pelanggan member</h5>
                            <ol>
                                <li><strong>Master Data:</strong> Beras 5kg sudah diinput sebagai produk dengan stok minimal 10 pcs</li>
                                <li><strong>Pembelian:</strong> Kasir/gudang membuat PO ke supplier beras sebanyak 50 pcs</li>
                                <li><strong>Penerimaan:</strong> Barang beras diterima → stok di Inventori bertambah 50 pcs</li>
                                <li><strong>POS Kasir:</strong> Pelanggan member beli 2 pcs beras → stok berkurang jadi 48 pcs, member dapat poin & diskon 2% (Silver)</li>
                                <li><strong>Laporan:</strong> Penjualan beras muncul di Laporan Penjualan & Laba Rugi; poin member tercatat di Member</li>
                            </ol>
                        </div>
                        <div class="screenshot">
                            <img src="{{ asset('screenshots/manual/pos-cashier.png') }}" alt="POS Kasir">
                            <div class="screenshot-caption">Gambar 2: Antarmuka POS Kasir — tempat terjadinya transaksi penjualan yang mempengaruhi stok, member, dan laporan</div>
                        </div>
                    </section>

                    <section id="dashboard">
                        <h2><i class="fas fa-tachometer-alt mr-2"></i>4. Dashboard</h2>
                        <p><strong>Kegunaan:</strong> Dashboard adalah pusat komando utama yang menampilkan ringkasan kinerja toko dalam satu layar. Digunakan untuk pemantauan cepat tanpa perlu membuka setiap modul satu per satu.</p>
                        <h3>Informasi yang Ditampilkan:</h3>
                        <ul>
                            <li><strong>Total penjualan hari ini</strong> dan jumlah transaksi — dari modul POS Kasir</li>
                            <li><strong>Barang stok rendah</strong> — peringatan produk yang stoknya di bawah minimal stok (dari Inventori)</li>
                            <li><strong>Total member aktif</strong> — jumlah member terdaftar (dari Member & Promosi)</li>
                            <li><strong>Grafik penjualan mingguan</strong> — tren penjualan 7 hari terakhir (dari Laporan Penjualan)</li>
                            <li><strong>10 transaksi terakhir</strong> hari ini — daftar transaksi kasir terbaru (dari POS Kasir)</li>
                        </ul>
                        <p><strong>Modul terkait:</strong> Semua modul (Dashboard menampilkan data agregat dari seluruh modul)</p>
                        <div class="screenshot">
                            <img src="{{ asset('screenshots/manual/dashboard.png') }}" alt="Dashboard APOS">
                            <div class="screenshot-caption">Gambar 3: Dashboard menampilkan ringkasan penjualan, stok rendah, dan grafik mingguan</div>
                        </div>
                    </section>

                    <section id="master">
                        <h2><i class="fas fa-database mr-2"></i>5. Master Data</h2>
                        <p><strong>Kegunaan:</strong> Master Data adalah fondasi dari seluruh sistem APOS. Semua data referensi dasar yang akan digunakan di modul lain harus diinput terlebih dahulu di sini. Tanpa Master Data yang lengkap, modul lain tidak dapat berfungsi dengan optimal.</p>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <div class="modul-card">
                                    <h4><i class="fas fa-box mr-2"></i>Produk</h4>
                                    <p>Data barang yang dijual: nama, barcode, SKU, gambar, harga jual, harga member, kategori, brand, unit, dan minimal stok. Produk adalah acuan untuk POS Kasir, Pembelian, dan Inventori.</p>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="modul-card">
                                    <h4><i class="fas fa-tag mr-2"></i>Kategori</h4>
                                    <p>Pengelompokan produk (misalnya: Sembako, Minuman, Sembako Basah). Memudahkan pencarian dan laporan per kategori.</p>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="modul-card">
                                    <h4><i class="fas fa-truck mr-2"></i>Supplier</h4>
                                    <p>Data pemasok barang: nama, kontak, alamat. Digunakan untuk membuat Purchase Order di modul Pembelian.</p>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="modul-card">
                                    <h4><i class="fas fa-weight mr-2"></i>Unit</h4>
                                    <p>Satuan barang: pcs, kg, box, dus, dll. Digunakan untuk menentukan satuan jual dan beli produk.</p>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="modul-card">
                                    <h4><i class="fas fa-copyright mr-2"></i>Brand</h4>
                                    <p>Merek produk. Digunakan untuk filtering dan pelaporan berdasarkan merek.</p>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="modul-card">
                                    <h4><i class="fas fa-warehouse mr-2"></i>Warehouse / Gudang</h4>
                                    <p>Lokasi penyimpanan stok. Stok dikelola per gudang, sehingga toko dengan beberapa cabang atau ruang gudang dapat memisahkan stok.</p>
                                </div>
                            </div>
                        </div>
                        <p><strong>Hubungan:</strong> Master Data berhubungan dengan <em>semua modul lain</em>. Produk yang tidak ada di Master Data tidak dapat dijual di POS, tidak dapat dibeli di PO, dan tidak dapat dilacak di Inventori.</p>
                        <div class="screenshot">
                            <img src="{{ asset('screenshots/manual/products.png') }}" alt="Master Data Produk">
                            <div class="screenshot-caption">Gambar 4: Halaman Master Data Produk dengan daftar barang, barcode, harga, dan stok</div>
                        </div>
                    </section>

                    <section id="pembelian">
                        <h2><i class="fas fa-shopping-cart mr-2"></i>6. Pembelian (Purchasing)</h2>
                        <p><strong>Kegunaan:</strong> Modul Pembelian digunakan untuk mengelola proses pembelian barang dari supplier. Ini adalah titik awal barang masuk ke toko sebelum dijual di kasir.</p>
                        <h3>Fitur Utama:</h3>
                        <ul>
                            <li><strong>Purchase Order (PO)</strong> — Membuat pesanan pembelian dengan memilih supplier, produk, jumlah, dan harga belian. PO memiliki alur status: draft → ordered → partial/received → cancelled.</li>
                            <li><strong>Penerimaan (Receiving)</strong> — Menerima barang yang sudah dipesan. Saat barang diterima, stok di Inventori otomatis bertambah.</li>
                            <li><strong>Retur Pembelian</strong> — Mengembalikan barang ke supplier dengan penyesuaian stok yang otomatis berkurang.</li>
                        </ul>
                        <p><strong>Hubungan:</strong></p>
                        <ul>
                            <li>← <strong>Master Data:</strong> Memerlukan produk dan supplier yang sudah ada di Master Data</li>
                            <li>→ <strong>Inventori:</strong> Penerimaan otomatis menambah stok di Inventori</li>
                            <li>→ <strong>Keuangan:</strong> Biaya pembelian dapat dicatat sebagai expense</li>
                            <li>→ <strong>Laporan:</strong> Riwayat pembelian muncul di Laporan Pembelian</li>
                        </ul>
                    </section>

                    <section id="inventori">
                        <h2><i class="fas fa-box mr-2"></i>7. Inventori (Inventory)</h2>
                        <p><strong>Kegunaan:</strong> Modul Inventori digunakan untuk memantau dan mengelola stok barang di setiap gudang. Ini adalah pusat data stok yang dikonfigurasi oleh modul lain.</p>
                        <h3>Fitur Utama:</h3>
                        <ul>
                            <li><strong>Stok</strong> — Melihat stok per produk per gudang, dengan indikator stok rendah jika di bawah minimal stok</li>
                            <li><strong>Mutasi Stok</strong> — Memindahkan stok dari satu gudang ke gudang lain (misalnya dari gudang pusat ke cabang)</li>
                            <li><strong>Opname Stok</strong> — Membuat opname fisik stok, input jumlah stok nyata, hitung selisih, dan approve. Saat diapprove, sistem otomatis menyesuaikan stok dan membuat expense di Keuangan untuk selisih</li>
                        </ul>
                        <p><strong>Hubungan:</strong></p>
                        <ul>
                            <li>← <strong>Master Data:</strong> Mengetahui produk dan gudang yang terdaftar</li>
                            <li>← <strong>Pembelian:</strong> Menerima tambahan stok dari penerimaan PO</li>
                            <li>← <strong>POS Kasir:</strong> Stok berkurang setiap kali ada penjualan</li>
                            <li>→ <strong>Keuangan:</strong> Opname yang diapprove membuat expense otomatis</li>
                            <li>→ <strong>Laporan:</strong> Data stok digunakan di Laporan Stok & Pergerakan Stok</li>
                        </ul>
                    </section>

                    <section id="pos">
                        <h2><i class="fas fa-cash-register mr-2"></i>8. POS Kasir</h2>
                        <p><strong>Kegunaan:</strong> POS Kasir adalah modul inti tempat transaksi penjualan langsung terjadi. Modul ini paling sering digunakan oleh kasir dalam operasi harian toko.</p>
                        <h3>Tampilan Kasir:</h3>
                        <p>Layout dua kolom: daftar produk di kiri (grid dengan gambar, nama, harga, stok) dan keranjang belanja di kanan. Pencarian produk real-time via AJAX. Scan barcode otomatis melalui kamera (modal global html5-qrcode).</p>
                        <h3>Sistem Shift (Peralihan Kasir):</h3>
                        <ul>
                            <li>Shift harus dibuka sebelum kasir dapat bertransaksi</li>
                            <li>Shift dibuka dengan mengisi kas awal (<em>opening_cash</em>)</li>
                            <li>Kasir hanya bisa melihat dan menutup shift miliknya sendiri</li>
                            <li>Saat menutup shift, sistem menghitung selisih kas (<em>actual_cash</em> vs <em>expected_cash</em>)</li>
                        </ul>
                        <h3>Member Benefits di POS:</h3>
                        <ul>
                            <li><strong>Harga Member:</strong> Jika produk memiliki member_price, harga khusus akan diterapkan untuk member</li>
                            <li><strong>Diskon Level:</strong> Silver 2%, Gold 5%, Platinum 10%</li>
                            <li><strong>Poin:</strong> 1 poin per Rp1.000 belanja, 1 poin = Rp1, dapat ditukar sebagai diskon di kasir</li>
                        </ul>
                        <h3>Cetak Struk:</h3>
                        <p>Preview struk mencakup nama toko, alamat, tanggal, item, total, bayar, kembalian, dan pesan footer dari pengaturan perusahaan.</p>
                        <p><strong>Hubungan:</strong></p>
                        <ul>
                            <li>← <strong>Master Data:</strong> Mengambil data produk dan harga</li>
                            <li>← <strong>Member & Promosi:</strong> Menerapkan diskon dan poin member</li>
                            <li>→ <strong>Inventori:</strong> Mengurangi stok setelah transaksi</li>
                            <li>→ <strong>Laporan:</strong> Transaksi masuk ke Laporan Penjualan & Laba Rugi</li>
                            <li>→ <strong>Keuangan:</strong> Pendapatan masuk ke Arus Kas</li>
                        </ul>
                        <div class="screenshot">
                            <img src="{{ asset('screenshots/manual/pos-cashier.png') }}" alt="POS Kasir">
                            <div class="screenshot-caption">Gambar 5: Antarmuka kasir dengan pencarian produk, daftar produk, dan keranjang belanja</div>
                        </div>
                    </section>

                    <section id="member">
                        <h2><i class="fas fa-user-tag mr-2"></i>9. Member & Promosi</h2>
                        <p><strong>Kegunaan:</strong> Modul ini digunakan untuk mengelola pelanggan setia (member) dan program promosi yang dapat meningkatkan penjualan dan loyalitas pelanggan.</p>
                        <h3>Manajemen Member:</h3>
                        <ul>
                            <li>Kelola data member: nama, kontak, level, poin, dan riwayat transaksi</li>
                            <li>Level member: Silver, Gold, Platinum dengan diskon yang berbeda</li>
                            <li>Poin terakumulasi dapat ditukar sebagai diskon saat belanja di kasir</li>
                            <li>Kartu member dengan QR code untuk identifikasi cepat di POS</li>
                        </ul>
                        <h3>Promosi:</h3>
                        <table class="table table-sm">
                            <thead><tr><th>Tipe Promosi</th><th>Keterangan</th></tr></thead>
                            <tbody>
                                <tr><td>Discount Percent</td><td>Diskon persentase untuk produk tertentu</td></tr>
                                <tr><td>Discount Amount</td><td>Diskon nominal tetap</td></tr>
                                <tr><td>Buy X Get Y</td><td>Beli X dapat Y gratis (misalnya beli 1 dapat 1)</td></tr>
                                <tr><td>Bundle</td><td>Paket harga khusus untuk beberapa produk</td></tr>
                                <tr><td>Member Discount</td><td>Diskon khusus untuk member dengan level tertentu</td></tr>
                            </tbody>
                        </table>
                        <p><strong>Hubungan:</strong></p>
                        <ul>
                            <li>→ <strong>POS Kasir:</strong> Diskon dan poin member diterapkan saat transaksi</li>
                            <li>→ <strong>Laporan:</strong> Riwayat member muncul di laporan terkait</li>
                        </ul>
                    </section>

                    <section id="keuangan">
                        <h2><i class="fas fa-money-bill-wave mr-2"></i>10. Keuangan (Finance)</h2>
                        <p><strong>Kegunaan:</strong> Modul Keuangan digunakan untuk mencatat dan mengelola pengeluaran toko (expense), serta memonitoring arus kas. Modul ini membantu pemilik toko mengetahui keuangan keluar dan masuk.</p>
                        <h3>Fitur Utama:</h3>
                        <ul>
                            <li><strong>Biaya/Expenses</strong> — Mencatat pengeluaran operasional (gaji karyawan, listrik, sewa, dll.) dengan approval bertingkat (pending → approved/rejected)</li>
                            <li><strong>Kategori Biaya</strong> — Mengelompokkan pengeluaran berdasarkan kategori (gaji, utilitas, sewa, dll.)</li>
                            <li><strong>Selisih Opname</strong> — Saat opname stok diapprove, selisih stok otomatis menjadi expense di Keuangan</li>
                            <li><strong>Selisih Shift</strong> — Saat kasir menutup shift, selisih kas dicatat</li>
                        </ul>
                        <p><strong>Hubungan:</strong></p>
                        <ul>
                            <li>← <strong>Inventori:</strong> Opname stok membuat expense otomatis</li>
                            <li>← <strong>POS Kasir:</strong> Selisih shift kasir dicatat sebagai pengeluaran/pendapatan</li>
                            <li>← <strong>Pembelian:</strong> Biaya pembelian dapat dicatat di sini</li>
                            <li>→ <strong>Laporan:</strong> Data keuangan digunakan di Laporan Arus Kas & Laba Rugi</li>
                        </ul>
                    </section>

                    <section id="laporan">
                        <h2><i class="fas fa-chart-bar mr-2"></i>11. Laporan (Reports)</h2>
                        <p><strong>Kegunaan:</strong> Modul Laporan adalah tempat semua data dari seluruh modul dikumpulkan dan diproses menjadi informasi yang berguna untuk pengambilan keputusan. Laporan dapat difilter berdasarkan tanggal, kasir, kategori, dan mode pembayaran.</p>
                        <table class="table table-sm">
                            <thead><tr><th>Laporan</th><th>Keterangan</th><th>Sumber Data</th></tr></thead>
                            <tbody>
                                <tr><td><strong>Penjualan</strong></td><td>Detail per-item, export CSV, tampilan print</td><td>POS Kasir</td></tr>
                                <tr><td><strong>Pembelian</strong></td><td>Riwayat PO & receiving, print</td><td>Pembelian</td></tr>
                                <tr><td><strong>Stok</strong></td><td>Stok akhir, stok rendah, print</td><td>Inventori</td></tr>
                                <tr><td><strong>Laba Rugi</strong></td><td>Profit kotor/bersih, filter tanggal, print</td><td>POS + Keuangan</td></tr>
                                <tr><td><strong>Pergerakan Stok</strong></td><td>Mutasi barang masuk/keluar, print</td><td>Inventori</td></tr>
                                <tr><td><strong>Retur Pembelian</strong></td><td>Riwayat retur, print</td><td>Pembelian</td></tr>
                                <tr><td><strong>Penerimaan</strong></td><td>Histori receiving, print</td><td>Pembelian</td></tr>
                                <tr><td><strong>Margin Produk</strong></td><td>Analisis margin per produk</td><td>Master Data + POS</td></tr>
                                <tr><td><strong>PPN</strong></td><td>Laporan pajak PPN</td><td>POS + Pembelian</td></tr>
                                <tr><td><strong>Arus Kas</strong></td><td>Cash flow, print</td><td>POS + Keuangan</td></tr>
                                <tr><td><strong>Pengeluaran</strong></td><td>Laporan expense, print</td><td>Keuangan</td></tr>
                            </tbody>
                        </table>
                        <p><strong>Hubungan:</strong> Laporan adalah modul akhir yang mengkonsolidasikan data dari <em>semua modul lain</em>. Tanpa data dari modul operasional, laporan akan kosong.</p>
                        <div class="screenshot">
                            <img src="{{ asset('screenshots/manual/reports-sales.png') }}" alt="Laporan Penjualan">
                            <div class="screenshot-caption">Gambar 6: Halaman laporan penjualan dengan filter tanggal, kasir, kategori, dan mode bayar</div>
                        </div>
                    </section>

                    <section id="pengaturan">
                        <h2><i class="fas fa-cog mr-2"></i>12. Pengaturan (Settings)</h2>
                        <p><strong>Kegunaan:</strong> Modul Pengaturan digunakan untuk mengkonfigurasi perusahaan, mengelola user, dan memantau aktivitas sistem. Modul ini biasanya hanya dapat diakses oleh Administrator dan Manager.</p>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <div class="modul-card">
                                    <h4><i class="fas fa-building mr-2"></i>Perusahaan</h4>
                                    <p>Mengatur profil perusahaan: nama, logo, alamat, telepon, email, website, NPWP, tarif pajak, dan pesan footer struk. Data ini digunakan di cetak struk dan laporan.</p>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="modul-card">
                                    <h4><i class="fas fa-users mr-2"></i>User</h4>
                                    <p>CRUD user: menambah, mengedit, dan menghapus user. Setiap user ditetapkan role yang menentukan hak aksesnya.</p>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="modul-card">
                                    <h4><i class="fas fa-key mr-2"></i>Role</h4>
                                    <p>Kelola role dan permission (hak akses). Menentukan modul dan fitur apa yang dapat diakses oleh setiap role.</p>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="modul-card">
                                    <h4><i class="fas fa-history mr-2"></i>Activity Log</h4>
                                    <p>Melihat log aktivitas user: siapa, kapan, dan melakukan apa di dalam sistem. Berguna untuk audit dan pelacakan kesalahan.</p>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="modul-card">
                                    <h4><i class="fas fa-credit-card mr-2"></i>Gift Card</h4>
                                    <p>Kelola dan top-up gift card untuk pelanggan.</p>
                                </div>
                            </div>
                        </div>
                        <div class="screenshot">
                            <img src="{{ asset('screenshots/manual/settings-company.png') }}" alt="Pengaturan Perusahaan">
                            <div class="screenshot-caption">Gambar 7: Halaman pengaturan profil perusahaan (nama, telepon, email, alamat, website)</div>
                        </div>
                    </section>

                    <section id="role">
                        <h2><i class="fas fa-user-shield mr-2"></i>13. Role & Hak Akses</h2>
                        <p><strong>Kegunaan:</strong> APOS menggunakan sistem Role-Based Access Control (RBAC). Setiap user memiliki role yang menentukan modul dan fitur apa yang dapat diakses. Ini menjamin keamanan dan membatasi user hanya pada area yang relevan dengan tugasnya.</p>
                        <table class="table table-sm">
                            <thead><tr><th>Role</th><th>Slug</th><th>Hak Akses Utama</th></tr></thead>
                            <tbody>
                                <tr><td><strong>Administrator</strong></td><td>admin</td><td>* (semua akses ke semua modul dan fitur)</td></tr>
                                <tr><td><strong>Manager</strong></td><td>manager</td><td>Laporan, pengaturan, approve expense & opname</td></tr>
                                <tr><td><strong>Kasir</strong></td><td>kasir</td><td>POS, history penjualan, member</td></tr>
                                <tr><td><strong>Gudang</strong></td><td>gudang</td><td>Stok, pembelian, penerimaan</td></tr>
                                <tr><td><strong>Purchasing</strong></td><td>purchasing</td><td>Purchase order, supplier</td></tr>
                            </tbody>
                        </table>
                        <p><strong>Contoh:</strong> Kasir tidak dapat mengakses modul Keuangan atau Pengaturan, sehingga tidak dapat mencatat expense atau mengubah profil perusahaan. Purchasing tidak dapat mengakses POS Kasir, sehingga tidak dapat melakukan transaksi penjualan.</p>
                    </section>

                </div>
            </div>
        </div>
    </div>

    <footer class="py-4 bg-white border-top mt-5">
        <div class="container text-center">
            <p class="mb-0 text-muted small">&copy; {{ date('Y') }} APOS - POS Supermarket. Manual Book untuk pengguna umum.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        $(document).on('click', '.nav-link', function(e) {
            $('.nav-link').removeClass('active');
            $(this).addClass('active');
        });
    </script>
</body>
</html>