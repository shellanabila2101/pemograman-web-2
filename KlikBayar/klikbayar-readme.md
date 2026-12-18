# KlikBayar

Aplikasi web simulasi pembayaran tagihan multi-layanan, biaya kuliah/SPP, pulsa & paket data, serta top-up saldo berbasis HTML, Tailwind CSS, dan JavaScript murni (`localStorage`).

## Deskripsi Singkat

KlikBayar memungkinkan pengguna mensimulasikan alur autentikasi (masuk, daftar, dan mode tamu), mengisi saldo simulasi, mengecek serta membayar tagihan rutin dan SPP, membeli pulsa/paket data dengan deteksi provider otomatis, melihat riwayat transaksi dengan filter kategori dan rentang tanggal, serta mencetak atau mengunduh struk dan laporan dalam format PDF.

## Cara Menjalankan

1. Unduh atau *clone* folder proyek ini.
2. Pastikan `index.html` berada di folder utama.
3. Klik dua kali `index.html` untuk membukanya langsung di browser (Chrome, Edge, Firefox, dll.), atau jalankan menggunakan perintah npm live-server di terminal vscode.

## Fitur yang Sudah Diimplementasikan

1. Autentikasi & Profile: Login (akun demo `user@klikbayar.id` / `password123`), registrasi akun baru, mode tamu (*Guest*), *toggle* tampilkan/sembunyikan password, dan *logout*.
2. Dashboard & Top-Up Saldo: Tampilan saldo simulasi, promo banner, akses cepat layanan, serta modal isi saldo dengan nominal cepat, nominal *custom*, QRIS (timer 5 menit), dan Virtual Account.
3. Bayar Tagihan Rutin : Cek dan bayar tagihan PLN, PDAM, Internet, dan Seminar/Event.
4. Biaya Kuliah / SPP : Cek tagihan berdasarkan NIM (pilih beberapa cicilan sekaligus) atau kode tagihan langsung.
5. Pulsa & Paket Data : Deteksi provider otomatis dari awalan nomor HP serta pilihan produk pulsa dan paket data.
6. Metode Pembayaran Simulasi : Virtual Account, QRIS, dan kode bayar Teller/Kasir.
7. Riwayat & Laporan : Penyimpanan di `localStorage`, filter kategori, filter tanggal (`Dari` / `Sampai` + `Reset`), *Grand Total*, *Print Laporan* dan *PDF Laporan*.
8. Struk Transaksi : Modal bukti pembayaran dengan fitur cetak dan unduh PDF per transaksi.
9. Tema & Responsivitas : Dukungan Dark/Light Mode serta navigasi *desktop* dan *mobile bottom nav*.


## Link Demo

* GitHub Pages / Netlify / Vercel: *(isikan URL live demo di sini jika sudah di-deploy)*

## Catatan

Seluruh saldo, tagihan, nomor VA, QRIS, dan transaksi bersifat simulasi sisi klien tanpa pemrosesan uang sungguhan.