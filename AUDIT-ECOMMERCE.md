# Audit ecommerce MOZÉRA

MOZÉRA berfokus pada penjualan outerwear dan scarf. Pelanggan bisa masuk dari kategori, pencarian, atau lookbook, lalu membeli sebagai tamu. Tim toko mengurus ketersediaan varian, pembayaran, pengiriman, dan retur langsung dari admin. Fitur gudang dihapus dari operasional toko.

## Susunan storefront

Navbar laptop menampilkan Shop, Try The Look, dan Bantuan di samping logo. Di ponsel ketiganya tersedia melalui Menu. Pencarian dan keranjang tetap mudah dijangkau.

| Halaman | Isi dan tindakan pelanggan |
| --- | --- |
| Beranda | Try The Look menampilkan pilihan tampak depan, samping, dan belakang. New Arrivals, Shop by Collection, dan panduan ukuran menyusul. |
| Katalog | Produk aktif, filter kategori dan seri, pencarian nama atau bahan, urutan terbaru atau harga, jumlah hasil, dan cara mereset filter. |
| Detail produk | Galeri, harga, pilihan warna dan ukuran, stok per varian, jumlah pembelian, deskripsi, bahan, panjang, perawatan, dan informasi pengiriman serta retur. Rating bawaan dan klaim pengiriman yang belum terverifikasi dihapus. |
| Keranjang | Ubah jumlah, hapus item, masukkan atau lepas voucher, lihat subtotal, dan lanjutkan ke checkout. |
| Checkout | Kontak, alamat, kurir dan ongkir, ringkasan total, serta persetujuan marketing opsional. Stok dan status varian diperiksa kembali sebelum pesanan dibuat. |
| Pembayaran | Nomor pesanan, total, status pembayaran, dan pilihan metode dari Midtrans jika tersedia. |
| Lacak pesanan | Verifikasi nomor pesanan dan kontak, lalu lihat status, nama kurir, dan nomor resi. Informasi kontak dan alamat disamarkan. |
| Bantuan dan retur | Informasi ongkir, pembayaran, resi, dan ukuran. Retur menampilkan rincian produk setelah verifikasi, lalu menerima pilihan item, jumlah, dan alasan. |

Identitas visual menggunakan tipografi serif, warna netral hangat, dan foto model yang sudah tersedia di proyek. Foto dan harga mendapat ruang utama. Runway dapat digeser untuk memilih model. Memilih model di tengah membuka tiga sudut sekaligus. Tautan di bawah runway mengikuti pilihan produk atau varian. Panduan panjang memberi estimasi berdasarkan tinggi dan ukuran busana.

## Susunan admin

| Bagian | Isi dan pekerjaan |
| --- | --- |
| Ringkasan | Nilai penjualan, pesanan lunas yang perlu disiapkan, varian dengan stok rendah, pelanggan, pesanan terbaru, dan tindakan tertunda. |
| Pesanan | Cari dan filter pesanan, lihat rincian item dan alamat, perbarui status, masukkan resi, dan catat paket diterima. |
| Produk dan stok | Buat atau edit produk, seri, harga, foto, serta varian. Ubah stok jual per varian di detail produk. Reservasi pelanggan tetap terhitung dan perubahan stok masuk ke audit log. |
| Retur | Tinjau permintaan, terima barang, catat pemeriksaan, pilih pengembalian ke stok jual, lalu tutup pengajuan. |
| Voucher dan Drops | Buat voucher dan kelola rilisan serta daftar tunggu yang sudah tercatat. |
| Pelanggan dan pemasaran | Profil pelanggan, segmen, persetujuan kampanye, poin, afiliasi, dan pencatatan permintaan terkait data pelanggan. |

Pemilik membuka Ringkasan dan dapat menyetujui kampanye. Admin toko masuk ke Pesanan dan mengurus produk, pengiriman, retur, voucher, serta drops. Tim pemasaran masuk ke Pelanggan dan dapat melihat kampanye. Rute dan halaman gudang, inbound, pemindaian barcode, stock opname, impor CSV, dan purchase order dicabut. Akun dengan peran gudang lama kehilangan akses admin. Skema dan riwayat stok lama dipertahankan untuk transaksi yang sudah tercatat. Stok yang ditampilkan dan diperiksa saat checkout berasal dari saldo toko online lama dengan kode `PUSAT`.

## Alur operasional

1. Pelanggan memilih varian, memasukkan produk ke keranjang, dan mengisi checkout. Pesanan menunggu bayar menahan stok per varian.
2. Pembayaran terkonfirmasi mengubah status ke **Lunas**. Admin menyiapkan barang dan pindah ke **Siap dikirim**. Pada tahap ini reservasi diubah menjadi pengurangan stok fisik.
3. Admin mencatat resi untuk mengubah status ke **Dalam pengiriman**. Pelanggan melihat resi dari Lacak Pesanan. Admin kemudian mencatat **Terkirim** dan dapat menutup pesanan sebagai **Selesai**.
4. Pembatalan sebelum pengiriman mengembalikan stok jual. Pesanan berbayar yang dibatalkan perlu rekonsiliasi pengembalian dana.
5. Untuk paket yang sudah diterima, pelanggan mengajukan retur melalui portal. Admin mencatat hasil pemeriksaan dan bisa mengembalikan barang yang layak jual ke stok sekali per item.

## Temuan sebelum rilis

| Prioritas | Temuan | Kebutuhan rilis |
| --- | --- | --- |
| Kritis | Entrypoint Vercel sebelumnya memuat kunci aplikasi dan Midtrans bawaan. Nilai bawaan dan rincian error startup sudah dihapus dari kode aktif. | Rotasi kunci yang pernah masuk Git. Isi kunci aplikasi dan konfigurasi Midtrans melalui environment deployment. Pastikan akun demo yang sudah telanjur tersedia dinonaktifkan. |
| Kritis | Konfigurasi Vercel masih memiliki fallback SQLite di penyimpanan sementara. Jalur startup Railway sekarang menjalankan migrasi tanpa seed demo. | Gunakan database, sesi, dan cache persisten pada target rilis. Pada instalasi baru, siapkan akun pemilik dan data toko secara terkontrol. |
| Tinggi | Checkout memakai ongkir tetap per kurir. Status pengiriman dan resi berasal dari input admin. | Tentukan tarif yang berlaku dan cara tim mencatat pengiriman. Uji alur riil mulai dari pembayaran sampai resi dapat dibuka pelanggan. |
| Tinggi | Webhook pembatalan melepaskan reservasi. Belum ada pembersihan terjadwal untuk checkout yang ditinggalkan sebelum gateway mengirim status. | Selaraskan batas pembayaran dengan gateway, lalu lepaskan reservasi yang benar-benar kedaluwarsa. |
| Tinggi | Alur retur mencatat pemeriksaan dan restock. Pengembalian dana dan pengiriman barang pengganti belum terhubung ke layanan eksternal. | Siapkan prosedur refund dan tukar barang, jalur bantuan, serta kebijakan retur yang bisa diterbitkan. |
| Tinggi | Kampanye menyimpan persetujuan. Pengiriman email transaksi dan kampanye belum terhubung ke layanan pengiriman. | Uji pengiriman konfirmasi, resi, dan notifikasi retur. Untuk pesan marketing, periksa persetujuan pelanggan ketika pesan akan dikirim. |
| Sedang | Admin memiliki hak akses per peran dan pencatatan tindakan. Pengelolaan permintaan data belum mencakup ekspor dan koreksi menyeluruh pada seluruh salinan data transaksi. | Tetapkan proses verifikasi permintaan, ekspor atau koreksi, serta cakupan penghapusan atau penyamaran data. |
| Sedang | Foto lookbook berasal dari sejumlah PNG dalam proyek dan pemetaan seri masih dikurasi di kode. | Siapkan ukuran gambar yang sesuai untuk perangkat seluler dan pastikan foto, warna, materi, dan stok katalog sesuai dengan produk yang dijual. |

Akun pelanggan, wishlist, ulasan terverifikasi, dan laporan penjualan lanjutan dapat mengikuti kebutuhan bisnis setelah alur belanja dan layanan purnajual siap. Checkout tamu, lacak pesanan, dan retur sudah memberi jalur inti tanpa akun pelanggan.

