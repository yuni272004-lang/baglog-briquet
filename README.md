# EcoBriket

Website edukasi mengenai pemanfaatan limbah baglog jamur sebagai bahan baku potensial briket. Proyek ini dikembangkan dalam konteks kegiatan KKN Fakultas Teknik Universitas Hamzanwadi di Desa Beririjarak, Kecamatan Wanasaba, Kabupaten Lombok Timur.

## Tujuan website

EcoBriket menjadi media informasi untuk memperkenalkan gagasan pemanfaatan limbah baglog jamur, menjelaskan tahapan pengolahan secara edukatif, menampilkan dokumentasi kegiatan, dan menyediakan jalur komunikasi untuk pertanyaan produk.

## Teknologi

- HTML untuk struktur halaman.
- CSS pada `css/style.css` untuk tata letak, warna, tipografi, dan responsivitas.
- JavaScript native pada `index.html` untuk navigasi aktif, pratinjau galeri, tombol kembali ke atas, dan animasi saat bagian halaman terlihat.
- Tidak memerlukan framework JavaScript atau backend untuk menjalankan halaman statis.

## Struktur halaman utama

Halaman utama berada di `index.html` dan menggunakan navigasi satu halaman:

| Bagian | ID | Isi |
| --- | --- | --- |
| Beranda | `#beranda` | Pengenalan singkat EcoBriket |
| Pengenalan produk | `#produk` | Bahan baku, pengolahan, dan produk briket |
| Dampak kegiatan | `#dampak` | Potensi dampak bagi masyarakat dan lingkungan |
| Program KKN | `#program` | Konteks pelaksanaan program |
| Tutorial | `#tutorial` | Penjelasan tahapan pembuatan |
| Katalog | `#katalog` | Informasi produk dan tautan WhatsApp |
| Galeri | `#galeri` | Dokumentasi foto dan video |
| Pengembang | `#pengembang` | Identitas pengembang dan konteks KKN |

Bagian FAQ juga tersedia pada halaman utama.

## Fitur

- Navigasi utama yang tetap terlihat saat halaman digulir.
- Penanda navigasi untuk bagian yang sedang dibaca.
- Tata letak responsif untuk ponsel, tablet, dan desktop.
- Tombol pemesanan/pertanyaan melalui WhatsApp: [Hubungi EcoBriket](https://wa.me/6285955338540).
- Galeri foto dengan dialog pratinjau yang dapat ditutup melalui tombol tutup atau tombol Escape.
- Video galeri menggunakan kontrol pemutar bawaan browser.
- Tombol kembali ke bagian atas.
- Dukungan preferensi `prefers-reduced-motion` untuk mengurangi animasi.
- Tautan lewati ke konten utama untuk membantu navigasi keyboard.

## Menjalankan secara lokal melalui VS Code

1. Buka folder repositori EcoBriket di Visual Studio Code.
2. Buka file `index.html`.
3. Jalankan dengan ekstensi **Live Server** (klik kanan file, lalu pilih **Open with Live Server**).
4. Browser akan membuka halaman lokal. Simpan perubahan file untuk melihat pembaruan.

Website ini merupakan situs statis; XAMPP dan server database tidak diperlukan untuk melihat halaman utama.

## Folder dan file penting

- `index.html` — halaman utama satu halaman dan skrip interaksi.
- `css/style.css` — stylesheet utama.
- `artikel/` — halaman informasi pendukung yang masih tersedia di repositori.
- `assets/galeri/` — aset dokumentasi galeri dan catatan aset.
- `briket-EcoBriket.jpeg` — gambar utama pada bagian beranda.

Nama atau lokasi aset dapat berubah jika file proyek diperbarui. Pastikan setiap file gambar/video yang dirujuk halaman tetap tersedia pada lokasi yang sesuai.

## Identitas pengembang

**Sri Wahyuni**  
Mahasiswa Kelompok 28, KKN Fakultas Teknik, Universitas Hamzanwadi.

Pengembangan website ini berkaitan dengan kegiatan KKN di Desa Beririjarak, Kecamatan Wanasaba, Kabupaten Lombok Timur.

## Catatan akurasi konten

- Informasi harga, spesifikasi, ketersediaan, dan pemesanan perlu dikonfirmasi kepada pengelola; jangan menambahkan harga atau klaim produk yang belum ditetapkan.
- Bedakan foto/video dokumentasi kegiatan dari gambar ilustrasi.
- Jangan menyatakan dampak, hasil produksi, atau keberhasilan kegiatan sebagai fakta jika belum didukung dokumentasi atau data yang dapat diperiksa.
- Perbarui README ini apabila struktur halaman atau fitur utama berubah.
