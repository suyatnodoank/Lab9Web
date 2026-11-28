# Lab9Web: Praktikum 9 PHP Modular

**Mata Kuliah:** Pemrograman Web

**Nama:** Suyatno

**NIM:** 312510129

**Kelas:** I253C

---

## 1. Tujuan Project

Repository ini berisi hasil Praktikum 9 (PHP Modular). Tujuannya adalah menerapkan modularisasi program PHP dengan memisahkan kode ke dalam file-file yang memiliki tanggung jawab jelas, meliputi:

1. Template layout (header dan footer) yang digunakan bersama oleh beberapa halaman.
2. Function PHP yang dikelompokkan dalam file helper.
3. Struktur direktori aplikasi yang modular.
4. Routing sederhana dengan whitelist rute dan halaman 404.
5. Refactoring aplikasi CRUD (data barang) dari praktikum sebelumnya ke struktur modular.

## 2. Kebutuhan Perangkat

| Kebutuhan | Keterangan |
|---|---|
| Web server dan database lokal | XAMPP (Apache dan MySQL) |
| Bahasa pemrograman | PHP |
| Editor kode | Visual Studio Code |
| Browser | Google Chrome (atau browser lain) |
| Version control | Git dan GitHub |

## 3. Cara Menjalankan Aplikasi

1. Clone atau salin repository ini ke dalam folder `htdocs` XAMPP, sehingga path-nya menjadi `C:\xampp\htdocs\Lab9Web`.
2. Jalankan modul **Apache** melalui XAMPP Control Panel.
3. Buka browser dan akses URL berikut:

| Latihan | URL |
|---|---|
| Latihan 1 | `http://localhost/Lab9Web/latihan1/home.php` |
| Latihan 2 (Produk) | `http://localhost/Lab9Web/latihan2/produk.php` |
| Latihan 2 (Kontak) | `http://localhost/Lab9Web/latihan2/kontak.php` |
| Latihan 3 (Router) | `http://localhost/Lab9Web/latihan3/index.php` |
| Latihan 4 (CRUD modular) | `http://localhost/Lab9Web/latihan4/index.php` |

> File PHP harus diakses melalui `localhost`, bukan dengan membuka file secara langsung (`file:///`), karena PHP hanya dieksekusi oleh web server.

**Persiapan khusus Latihan 4:**

1. Jalankan modul **MySQL** di XAMPP Control Panel (selain Apache).
2. Gunakan database `latihan1` dengan tabel `data_barang` dari praktikum sebelumnya (kolom: `id_barang`, `nama`, `kategori`, `harga_jual`, `harga_beli`, `stok`, `gambar`). Pengaturan koneksi ada di `latihan4/config/database.php`.
3. Salin gambar barang lama (jika ada) ke folder `latihan4/assets/uploads/`.

## 4. Struktur Direktori

```
Lab9Web/
├── latihan1/
│   ├── header.php
│   ├── footer.php
│   ├── style.css
│   ├── home.php
│   ├── profil.php
│   └── kontak.php
├── latihan2/
│   ├── helpers/
│   │   └── functions.php
│   ├── header.php
│   ├── footer.php
│   ├── style.css
│   ├── produk.php
│   └── kontak.php
├── latihan3/
│   ├── index.php
│   ├── helpers/
│   │   └── functions.php
│   ├── views/
│   │   ├── header.php
│   │   ├── footer.php
│   │   ├── home.php
│   │   ├── profil.php
│   │   ├── produk.php
│   │   ├── kontak.php
│   │   ├── tentang.php
│   │   └── 404.php
│   └── assets/
│       └── css/
│           └── style.css
├── latihan4/
│   ├── index.php
│   ├── config/
│   │   └── database.php
│   ├── helpers/
│   │   └── functions.php
│   ├── views/
│   │   ├── header.php
│   │   ├── footer.php
│   │   ├── dashboard.php
│   │   ├── form_barang.php
│   │   └── 404.php
│   ├── modules/
│   │   └── barang/
│   │       ├── list.php
│   │       ├── add.php
│   │       ├── edit.php
│   │       └── delete.php
│   └── assets/
│       ├── css/
│           └── style.css
│  
├── screenshots/
│   ├── latihan 1/
│   ├── latihan 2/
│   ├── latihan 3/
│   └── latihan 4/
└── README.md
```

## 5. Daftar Rute

Latihan 1 dan 2 belum menggunakan router, sehingga halaman diakses langsung melalui nama file. Router mulai digunakan pada Latihan 3 (`latihan3/index.php`) dengan parameter `page`.

| Rute (`?page=`) | File yang dimuat | Keterangan |
|---|---|---|
| `home` | `views/home.php` | Halaman beranda (rute default jika `page` tidak diisi) |
| `profil` | `views/profil.php` | Halaman profil |
| `produk` | `views/produk.php` | Halaman produk (memakai `formatRupiah()`) |
| `kontak` | `views/kontak.php` | Halaman kontak |
| `tentang` | `views/tentang.php` | Halaman tentang aplikasi |
| *(selain di atas)* | `views/404.php` | Rute tidak terdaftar, status HTTP 404 |

Rute pada Latihan 4 (`latihan4/index.php`):

| Rute (`?page=`) | File yang dimuat | Metode | Keterangan |
|---|---|---|---|
| `dashboard` | `views/dashboard.php` | GET | Ringkasan jumlah jenis barang dan total stok (rute default) |
| `barang/list` | `modules/barang/list.php` | GET | Daftar data barang |
| `barang/add` | `modules/barang/add.php` | GET, POST | Form dan proses tambah barang |
| `barang/edit` | `modules/barang/edit.php` | GET, POST | Form dan proses ubah barang (`&id=...`) |
| `barang/delete` | `modules/barang/delete.php` | POST | Proses hapus barang (hanya POST dengan token CSRF) |
| *(selain di atas)* | `views/404.php` | | Rute tidak terdaftar, status HTTP 404 |

---

## 6. Langkah Praktikum

### Latihan 1: Template Multi-Halaman

**Tujuan:** membuat tiga halaman (Home, Profil, Kontak) yang memakai header dan footer yang sama tanpa menyalin kode layout ke setiap halaman.

#### Langkah 1: Membuat folder dan file

Dibuat folder `latihan1` beserta file `header.php`, `footer.php`, `style.css`, `home.php`, `profil.php`, dan `kontak.php`.

<img width="912" height="739" alt="1  membuat folder dan file" src="https://github.com/user-attachments/assets/5c779bde-6776-4cea-b571-fb5d358bee15" />
#### Langkah 2: Membuat `header.php`

`header.php` berisi bagian pembuka dokumen HTML: `<!DOCTYPE>`, `<head>` (judul dan CSS), `<body>`, `<div class="container">`, judul situs, navigasi, dan tag pembuka `<main>`. Tag-tag tersebut sengaja **belum ditutup**.

<img width="1143" height="683" alt="2  header" src="https://github.com/user-attachments/assets/ce04e4fe-a63e-4f34-b805-643c3b4ad78a" />
#### Langkah 3: Membuat `footer.php`

`footer.php` berisi bagian penutup: `</main>`, `<footer>`, serta penutup `</div>`, `</body>`, dan `</html>`. File ini menutup tag yang dibuka pada `header.php`.

<img width="1138" height="521" alt="3  footer" src="https://github.com/user-attachments/assets/1056badd-ad8e-459b-8a35-c2dc1a7feb8a" />
#### Langkah 4: Membuat halaman Home, Profil, dan Kontak

Setiap halaman hanya berisi konten khusus halaman, dengan `header.php` dan `footer.php` dipanggil menggunakan `require_once __DIR__ . '/...'`. Dengan cara ini tidak ada salinan kode layout pada file halaman.

<img width="1139" height="560" alt="4  home" src="https://github.com/user-attachments/assets/b8570548-7e0b-46fb-a1ec-bd2c08885ba7" />
<img width="1141" height="680" alt="5  kontak" src="https://github.com/user-attachments/assets/a2e573ef-12c3-4162-b4dd-c57895a1b462" />
<img width="1145" height="777" alt="6  profil" src="https://github.com/user-attachments/assets/0288955f-d491-4412-ad39-46371a7677c7" />

#### Langkah 5: Hasil di browser

Ketiga halaman menampilkan header, navigasi, dan footer yang sama, sedangkan konten utamanya berbeda.

<img width="1143" height="703" alt="7   Hasil Home" src="https://github.com/user-attachments/assets/fcffe9e8-4663-4915-ab56-1ad82693c227" />
<img width="1149" height="768" alt="7   Hasil profil" src="https://github.com/user-attachments/assets/b184d218-3a5a-4778-8c37-513233e4ed5d" />
<img width="1149" height="768" alt="7   Hasil profil" src="https://github.com/user-attachments/assets/63a6a722-54f8-4a67-a543-08fdf4e910a3" />
**Pemenuhan kriteria:**

- Tidak ada salinan kode header/footer pada file halaman.
- Navigasi berfungsi pada ketiga halaman.
- Tampilan konsisten pada seluruh halaman.

---

### Latihan 2: Library Function

**Tujuan:** membuat file `helpers/functions.php` berisi minimal empat function dan menggunakannya pada minimal dua halaman.

#### Langkah 1: Membuat folder dan file

Dibuat folder `latihan2` beserta subfolder `helpers/` dan file `functions.php`, `header.php`, `footer.php`, `style.css`, `produk.php`, dan `kontak.php`.

<img width="1140" height="856" alt="1  membuat folder   file" src="https://github.com/user-attachments/assets/8e4b20a6-9d37-4cc5-92c8-b441ea9ee290" />
#### Langkah 2: Membuat `helpers/functions.php`

File ini berisi function berikut:

| Function | Parameter | Return | Fungsi |
|---|---|---|---|
| `formatRupiah()` | `float $angka` | `string` | Memformat angka menjadi format Rupiah, misalnya `Rp 150.000` |
| `hitungDiskon()` | `float $harga`, `float $persen = 10` | `float` | Menghitung nilai potongan diskon |
| `validasiEmail()` | `string $email` | `bool` | Memeriksa format email dengan `filter_var()` |
| `ringkasTeks()` | `string $teks`, `int $batas = 100` | `string` | Memotong teks panjang dan menambahkan `...` |
| `e()` | `string $nilai` | `string` | Escaping output dengan `htmlspecialchars()` untuk mencegah XSS |

<img width="1136" height="964" alt="2  functions" src="https://github.com/user-attachments/assets/09a01bcb-8010-425f-9ec0-29712e6173ae" />
#### Langkah 3: Membuat `header.php` dan `footer.php`

Template layout dibuat dengan pola yang sama seperti Latihan 1, dengan menu navigasi disesuaikan menjadi Produk dan Kontak.

<img width="1141" height="848" alt="3  header" src="https://github.com/user-attachments/assets/752946a0-a8f3-4523-acc0-c6d3a2ee6e65" />
<img width="1140" height="659" alt="3  footer" src="https://github.com/user-attachments/assets/2afe7f03-b225-4038-839d-f08686ce845c" />
#### Langkah 4: Membuat `kontak.php`

Halaman ini berisi form email dan pesan. Function yang digunakan: `validasiEmail()` untuk memvalidasi input, `ringkasTeks()` untuk meringkas pesan, dan `e()` untuk escaping output.

<img width="1136" height="921" alt="4  kontak" src="https://github.com/user-attachments/assets/60b58541-719b-4598-a6b7-b34ab810c139" />
#### Langkah 5: Membuat `produk.php`

Halaman ini menampilkan daftar produk dengan perulangan `foreach`. Function yang digunakan: `hitungDiskon()` untuk menghitung potongan, `formatRupiah()` untuk menampilkan harga, `ringkasTeks()` untuk meringkas deskripsi, dan `e()` untuk escaping output.

<img width="1139" height="841" alt="5   produk" src="https://github.com/user-attachments/assets/2cae40e9-790c-47c0-acda-58fe529df8b9" />
#### Langkah 6: Hasil halaman Produk

<img width="1138" height="1026" alt="6  hasil function produk" src="https://github.com/user-attachments/assets/a44aab3c-b0d2-4858-9438-bccca7e93f5c" />
#### Langkah 7: Hasil validasi email

Input email dengan format tidak valid menampilkan pesan error, sedangkan input yang valid menampilkan pesan sukses beserta ringkasan pesan.

<img width="1145" height="906" alt="7  hasil function email error" src="https://github.com/user-attachments/assets/caca975e-bb12-460b-ba85-f0ccd3d7bba5" />
<img width="1135" height="751" alt="7 1 hasil function email berhasil" src="https://github.com/user-attachments/assets/5fd89287-4eda-4450-868e-1aa31f02dca1" />
**Pemenuhan kriteria:**

- Setiap function memiliki tujuan yang jelas dan parameter sesuai.
- Nilai `return` digunakan kembali, misalnya hasil `hitungDiskon()` dipakai untuk menghitung harga akhir.
- Function digunakan pada dua halaman berbeda (`produk.php` dan `kontak.php`) tanpa penulisan ulang, karena dimuat dengan `require_once`.

---

### Latihan 3: Router Aman

**Tujuan:** membuat router dengan minimal lima rute, halaman 404, dan memastikan input URL tidak digunakan langsung sebagai path file.

#### Langkah 1: Membuat folder dan file

Dibuat folder `latihan3` beserta `index.php`, folder `helpers/`, `views/`, dan `assets/css/`. File `functions.php` dan `style.css` disalin dari Latihan 2.

<img width="1141" height="990" alt="1  membuat folder dan file" src="https://github.com/user-attachments/assets/e995a30b-2d78-4fec-a5b8-59b87646e034" />
#### Langkah 2: Membuat router `index.php`

`index.php` menjadi titik masuk aplikasi. Alurnya:

1. Memuat `helpers/functions.php`.
2. Mendefinisikan array `$routes` (whitelist) yang memetakan nama rute ke path file yang ditentukan aplikasi.
3. Membaca parameter `page` dari URL (`$_GET['page'] ?? 'home'`).
4. Memeriksa dengan `is_string()` dan `array_key_exists()` apakah nilai `page` terdaftar. Jika tidak, status HTTP diatur ke 404 dan `views/404.php` dimuat.
5. Memuat `header.php`, file konten, dan `footer.php` secara berurutan.

Nilai `page` hanya dipakai sebagai **kunci** pencarian pada array `$routes`. Path file selalu berasal dari array yang ditulis oleh aplikasi, bukan dari input pengguna.

<img width="1134" height="753" alt="2  index html" src="https://github.com/user-attachments/assets/57e12c69-0da4-4c9c-bf16-db269d9bfff1" />
#### Langkah 3: Membuat `header.php` dan `footer.php`

`header.php` berisi navigasi dengan tautan berpola `index.php?page=...` serta penanda menu aktif (class `active`) berdasarkan rute yang sedang dibuka. `footer.php` menutup tag yang dibuka pada header.

<img width="1142" height="744" alt="3 header" src="https://github.com/user-attachments/assets/b9e3bb48-407e-4168-99f5-b2b6fbd4c694" />
<img width="1140" height="597" alt="4  footer" src="https://github.com/user-attachments/assets/2a826906-5f62-46ab-a373-4978f573ca8a" />
#### Langkah 4: Membuat halaman konten dan halaman 404

Dibuat lima halaman rute (`home`, `profil`, `produk`, `kontak`, `tentang`) dan satu halaman `404.php` di folder `views/`. File konten tidak memuat header atau footer karena sudah ditangani router.

<img width="1143" height="593" alt="5  home" src="https://github.com/user-attachments/assets/404042e7-17e6-4bfd-856e-f2120e100b40" />

#### Langkah 5: Hasil pengujian rute valid

Kelima rute dapat diakses dan menu aktif berubah sesuai halaman yang dibuka.

<img width="1026" height="819" alt="11 1 tampilan index" src="https://github.com/user-attachments/assets/c3c45126-9505-4fcd-b18f-020c3b819e4b" />
<img width="1027" height="725" alt="11 1 tampilan kontak" src="https://github.com/user-attachments/assets/7e6f55e7-85fc-427d-ba44-966cdc9f5ff8" />
<img width="1030" height="703" alt="11 1 tampilan produk" src="https://github.com/user-attachments/assets/853e0064-664a-4bda-b849-b30e457b42fd" />
<img width="1030" height="807" alt="11 1 tampilan profil" src="https://github.com/user-attachments/assets/fe80e388-0070-4492-aaf4-12bafdebc710" />
<img width="1021" height="775" alt="11 1 tampilan tentang" src="https://github.com/user-attachments/assets/25c86024-a224-4b33-b7a3-d83a02c08e01" />

#### Langkah 6: Hasil pengujian rute tidak dikenal

Rute yang tidak terdaftar (misalnya `?page=admin/rahasia`) menampilkan halaman 404.

<img width="1027" height="805" alt="12  404" src="https://github.com/user-attachments/assets/6fc740e4-b376-4498-a2f3-e3b9ac86eb14" />

#### Langkah 7: Pengujian input tidak wajar

| URL yang diuji | Hasil |
|---|---|
| `index.php` | Halaman Home tampil (rute default) |
| `index.php?page=admin/rahasia` | 404 |
| `index.php?page=../../config/database` | 404, percobaan path traversal gagal |

<img width="1015" height="694" alt="12 1 bukti traversal gagal" src="https://github.com/user-attachments/assets/6c3b9b28-64d9-4c43-ab8b-da71532f30d9" />
**Pemenuhan kriteria:**

- Rute valid (lima rute) dapat diakses.
- Rute tidak dikenal menghasilkan status 404.
- Input URL tidak digunakan langsung sebagai path file, karena hanya berfungsi sebagai kunci whitelist.
- Struktur kode terpisah berdasarkan tanggung jawab (router, view, helper, aset).

**Catatan keamanan:** jika router ditulis dengan `require $_GET['page'] . '.php'`, penyerang dapat menyisipkan path seperti `../` (*path traversal*) untuk memuat file di luar yang dimaksudkan aplikasi. Whitelist mencegah hal ini karena input hanya dapat memilih dari daftar rute yang sudah ditentukan.

### Latihan 4: Refactoring CRUD

**Tujuan:** merefaktor aplikasi CRUD data barang dari praktikum sebelumnya ke struktur direktori modular (bagian F modul), sehingga seluruh halaman memakai template bersama dan diakses melalui router.

#### Langkah 1: Menyalin project dan membuat struktur direktori

Project CRUD sebelumnya disalin sebagai project baru (`latihan4`) agar salinan asli tidak berubah. Kemudian dibuat direktori `config/`, `helpers/`, `views/`, `modules/barang/`, dan `assets/`. Folder modul diberi nama `barang` karena domain datanya adalah barang.

Pemetaan file dari project lama ke struktur baru:

| File lama | File baru | Tanggung jawab |
|---|---|---|
| `koneksi.php` | `config/database.php` | Koneksi database (satu-satunya tempat) |
| `index.php` (daftar data) | `modules/barang/list.php` | Menampilkan daftar barang |
| `tambah.php` | `modules/barang/add.php` | Tambah barang |
| `ubah.php` | `modules/barang/edit.php` | Ubah barang |
| `hapus.php` | `modules/barang/delete.php` | Hapus barang |
| `style.css` | `assets/css/style.css` | Gaya tampilan |
| *(baru)* | `index.php` | Router |
| *(baru)* | `helpers/functions.php` | Function umum |
| *(baru)* | `views/header.php`, `footer.php`, `dashboard.php`, `form_barang.php`, `404.php` | Template dan tampilan bersama |

<img width="1028" height="869" alt="1  folder dan routing index php" src="https://github.com/user-attachments/assets/dcd8acb6-d53e-4b49-9dd0-5cd73dd03295" />
#### Langkah 2: Memindahkan koneksi ke `config/database.php`

Kode koneksi dipindahkan ke satu file konfigurasi dan tetap memakai **MySQLi** seperti project sebelumnya. Jika koneksi gagal, detail error dicatat dengan `error_log()` dan pengguna hanya menerima pesan umum dengan status HTTP 500. File ini dimuat satu kali oleh router melalui `require_once`, sehingga modul lain memakai variabel `$conn` yang sama.

<img width="1006" height="682" alt="1 1 database php" src="https://github.com/user-attachments/assets/2b7a80c3-ee9c-475a-80a2-f1676956b37d" />
#### Langkah 3: Membuat `helpers/functions.php`

Function umum dikelompokkan dalam satu file:

| Function | Fungsi |
|---|---|
| `e()` | Escaping output dengan `htmlspecialchars()` |
| `formatRupiah()` | Format harga menjadi `Rp 150.000` |
| `redirect()` | Pengalihan ke rute di dalam aplikasi |
| `setFlash()`, `getFlash()` | Pesan sukses atau gagal setelah operasi CRUD |
| `csrfToken()`, `csrfField()`, `csrfValid()` | Perlindungan CSRF untuk operasi POST |
| `daftarKategori()`, `validasiBarang()` | Daftar kategori yang diizinkan dan validasi input di server |
| `uploadGambar()`, `hapusFileGambar()` | Upload gambar yang divalidasi dan penghapusan file gambar |
| `renderErrors()` | Menampilkan daftar pesan error |

<img width="1018" height="983" alt="image" src="https://github.com/user-attachments/assets/9c913e45-b688-4721-8656-fec35ae54a2d" />

#### Langkah 4: Membuat router `index.php`

`index.php` menjadi titik masuk aplikasi. Router mendefinisikan whitelist lima rute (`dashboard`, `barang/list`, `barang/add`, `barang/edit`, `barang/delete`). Parameter `page` hanya dipakai sebagai kunci pada array `$routes`; rute yang tidak terdaftar menghasilkan status 404 dan memuat `views/404.php`.

Konten modul dijalankan lebih dahulu dan ditampung dengan `ob_start()` sebelum `header.php` dicetak. Hal ini diperlukan karena modul tambah, ubah, dan hapus memakai `header('Location: ...')` untuk redirect. Jika `header.php` dicetak lebih dulu, redirect akan gagal dengan error *headers already sent*.

<img width="1028" height="869" alt="2  index php" src="https://github.com/user-attachments/assets/ce6eb102-e2e4-4da5-a9c6-cf31902df4a8" />
#### Langkah 5: Membuat template `header.php` dan `footer.php`

`header.php` berisi awal dokumen HTML, navigasi dengan penanda menu aktif, dan area pesan flash. `footer.php` menutup tag yang dibuka pada header. Judul halaman dan lebar container diatur oleh masing-masing modul melalui variabel `$pageTitle` dan `$containerClass`.

<img width="954" height="842" alt="image" src="https://github.com/user-attachments/assets/00861d1a-2a33-47c3-b4ab-026cda8182e8" />
<img width="957" height="844" alt="image" src="https://github.com/user-attachments/assets/af7ceca1-a5ed-4bc8-851f-d0dd2949dbae" />

#### Langkah 6: Membuat modul CRUD di `modules/barang/`

| Modul | Penjelasan |
|---|---|
| `list.php` | Menampilkan data dengan `SELECT`. Tautan Ubah memakai pola `index.php?page=barang/edit&id=...`, sedangkan Hapus berupa form POST |
| `add.php` | Memvalidasi input, mengunggah gambar, lalu `INSERT` dengan prepared statement |
| `edit.php` | Mengambil data berdasarkan `id` yang divalidasi sebagai bilangan bulat, lalu `UPDATE`. Gambar lama dihapus jika diganti |
| `delete.php` | Hanya menerima POST dengan token CSRF yang valid, lalu `DELETE` dengan prepared statement |

Form tambah dan ubah memakai komponen bersama `views/form_barang.php` agar tidak ada duplikasi kode.

<img width="1211" height="969" alt="image" src="https://github.com/user-attachments/assets/1b1b3788-20ff-4344-9725-f56b964ce1fa" />

<img width="1207" height="980" alt="image" src="https://github.com/user-attachments/assets/fba5351e-adea-4182-bf2f-38f6c3130c7a" />
<img width="1223" height="996" alt="image" src="https://github.com/user-attachments/assets/1f329f07-a4c7-420d-9869-64bc61b85a45" />
<img width="1177" height="881" alt="image" src="https://github.com/user-attachments/assets/f3ead9ad-352c-4c72-8c62-9d000471574d" />

#### Langkah 7: Pengujian CRUD

| Pengujian | Hasil yang diharapkan |
|---|---|
| Membuka `index.php` | Dashboard tampil dengan ringkasan data |
| Tambah barang (tanpa gambar) | Pesan sukses tampil, data masuk ke daftar |
| Ubah barang dan ganti gambar | Data berubah, gambar lama terhapus |
| Hapus barang | Muncul konfirmasi, data terhapus |
| Membuka `index.php?page=admin/rahasia` | Halaman 404 |

<img width="955" height="731" alt="image" src="https://github.com/user-attachments/assets/17b124f3-116d-4f9e-8eb7-b50a9f924bad" />
<img width="953" height="787" alt="image" src="https://github.com/user-attachments/assets/4592f13d-85ae-4b3a-9f52-7819d6ad8692" />
<img width="948" height="848" alt="image" src="https://github.com/user-attachments/assets/2fa6938d-7e9f-4179-a5ae-b6b72f3bf589" />
<img width="898" height="915" alt="image" src="https://github.com/user-attachments/assets/135e05a2-d0ca-4eab-aba6-079d43721658" />
<img width="958" height="996" alt="image" src="https://github.com/user-attachments/assets/01763271-e109-444a-a3f4-0f3360aaba45" />
<img width="962" height="880" alt="image" src="https://github.com/user-attachments/assets/43d87d10-3912-41e3-b889-99173e25114f" />
<img width="955" height="821" alt="image" src="https://github.com/user-attachments/assets/d8c4aea3-3424-4425-a7b8-a4e7b1cd8eab" />

**Pemenuhan kriteria:**

- Operasi CRUD (tambah, lihat, ubah, hapus) tetap berjalan melalui struktur modular.
- Koneksi database hanya dikelola pada satu file konfigurasi (`config/database.php`).
- Semua halaman memakai template bersama (`header.php` dan `footer.php`) dan tautan antarhalaman menggunakan routing `index.php?page=...`.

**Peningkatan keamanan (pengayaan sesuai catatan pada modul):**

| Kode sebelumnya | Risiko | Perbaikan |
|---|---|---|
| Query dibentuk dengan menyisipkan input langsung ke string SQL | SQL injection | Prepared statement (`mysqli_prepare` dan `mysqli_stmt_bind_param`) |
| Penghapusan lewat tautan GET (`hapus.php?id=...`) | Data dapat terhapus lewat URL (CSRF) | Penghapusan lewat form POST dengan token CSRF |
| Upload file tanpa pemeriksaan | File berbahaya (misalnya `.php`) dapat diunggah | Pemeriksaan isi gambar dengan `getimagesize()`, whitelist tipe, batas 2 MB, nama file diacak |
| Output data tanpa escaping (di halaman ubah) | XSS | Seluruh output melalui `e()` |
| Tidak ada validasi input | Data tidak konsisten | Validasi di server (`validasiBarang()`) |
| Modul dapat dibuka langsung lewat URL | Eksekusi di luar router | Pemeriksaan konstanta `APP_RUNNING` pada setiap modul |

---

## 7. Kendala dan Cara Mengatasinya

| No | Kendala | Penyebab | Solusi |
|---|---|---|---|
| 1 | `Syntax error: unexpected token '}'` pada `func.php` | Statement `echo` tidak diakhiri titik koma (`;`), sehingga PHP membaca baris berikutnya sebagai kelanjutan statement | Menambahkan `;` di akhir statement. Pesan error PHP sering menunjuk baris setelah sumber masalah yang sebenarnya |
| 2 | `Failed to open stream: No such file or directory` untuk `views/404.php`, disusul `Fatal error` | File `404.php` tersimpan di `modules/user/`, padahal router mencari di `views/` | Memindahkan `404.php` ke folder `views/` sesuai path pada router |
| 3 | Error sintaks pada `index.php` (parse error) | Koma kurang pada elemen array `$routes`, tanda `;` nyasar sebelum operator `??`, dan `;` kurang pada `$contentFile = ...` | Memperbaiki sintaks: koma antar elemen array, `$_GET['page'] ?? 'home';`, dan titik koma di akhir statement |
| 4 | `Failed opening required` untuk header dan footer | Penulisan path `__DIR__ . 'views/header.php'` tanpa `/` di depan, sehingga path tersambung tanpa pemisah | Mengubah menjadi `__DIR__ . '/views/header.php'` |

## 8. Kesimpulan

Modularisasi memisahkan layout, function, dan konten ke dalam file masing-masing. Perubahan pada `header.php` atau `functions.php` cukup dilakukan satu kali dan langsung berlaku pada seluruh halaman yang memuatnya. Router dengan whitelist menjadikan satu file (`index.php`) sebagai pintu masuk sekaligus mencegah input URL dipakai langsung sebagai path file. Penggunaan `require_once` mencegah pemuatan ganda (misalnya error *function already declared*), sedangkan `__DIR__` menjaga path file tetap benar dari lokasi pemanggilan mana pun. Pada Latihan 4, pemisahan konfigurasi, helper, tampilan, dan modul membuat aplikasi CRUD lebih mudah dipelihara: koneksi database cukup diubah di satu file, dan setiap fitur berada di berkas dengan tanggung jawab yang jelas.
