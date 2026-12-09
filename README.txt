APLIKASI DATA SISWA SEKOLAH
Teknologi: HTML, CSS, PHP, MySQL (mysqli)

CARA MENJALANKAN:
1. Install dan jalankan Apache serta MySQL melalui XAMPP.
2. Ekstrak folder data-siswa ke C:\xampp\htdocs\
3. Buka http://localhost/phpmyadmin
4. Pilih menu Import, lalu import file database.sql.
   File tersebut membuat database db_sekolah dan tabel siswa.
5. Pastikan pengaturan database di config/koneksi.php sesuai XAMPP:
   host localhost, user root, password kosong, database db_sekolah.
6. Buka http://localhost/data-siswa/

MENU ABSENSI:
- http://localhost/data-siswa/absensi.php untuk input kehadiran.
- http://localhost/data-siswa/rekap_absensi.php untuk rekap bulanan dan cetak.

FITUR:
- Dashboard jumlah total siswa, laki-laki, perempuan.
- Tambah, tampilkan, cari, edit, hapus data siswa.
- Upload foto siswa (JPG, JPEG, PNG, WEBP maksimal 2 MB).
- Halaman detail dan cetak data siswa.
- Absensi harian per kelas dan tanggal (Hadir, Izin, Sakit, Alpa).
- Keterangan absensi, edit status dengan menyimpan ulang, dan cegah duplikasi siswa/tanggal.
- Rekap bulanan per siswa atau per kelas, persentase kehadiran, dan cetak laporan.

CATATAN:
- Folder uploads digunakan untuk menyimpan foto. Pastikan folder dapat ditulisi oleh PHP.
- Ini versi dasar untuk pembelajaran/lokal. Sebelum dipakai online, tambahkan login admin,
  proteksi CSRF, pembatasan akses hapus, dan konfigurasi server yang aman.

MODUL UJIAN SISWA PER JENIS PELATIHAN:
1. Buka phpMyAdmin, pilih database db_sekolah, lalu jalankan bagian tambahan
   pada database.sql (atau impor ulang database.sql jika masih tahap awal).
2. Buka pelatihan.php untuk menambahkan jenis pelatihan, misalnya Digital Marketing,
   Komputer, atau Pemrograman Web.
3. Buka soal_ujian.php untuk memasukkan pertanyaan pilihan ganda A-D dan kunci jawaban.
4. Buka ujian.php, pilih siswa dan jenis pelatihan, lalu siswa mengerjakan soal.
5. Sistem menghitung nilai otomatis: (jawaban benar / jumlah soal) x 100.
6. Buka hasil_ujian.php untuk melihat skor setiap siswa, jumlah benar/salah/kosong,
   status lulus (nilai minimal 75), rata-rata, nilai tertinggi dan terendah per pelatihan.

CATATAN MODUL UJIAN:
- Setiap pengerjaan ujian disimpan sebagai riwayat baru.
- Jenis pelatihan dapat ditambah sendiri oleh admin.
- Penghapusan jenis pelatihan akan menghapus soal dan hasil ujian yang terkait.
- Versi ini menggunakan pilihan identitas siswa pada halaman ujian. Untuk penggunaan
  publik/produksi, sebaiknya ditambahkan login siswa, batas waktu, pengacakan soal,
  token ujian, dan pembatasan akses bank soal/kunci jawaban untuk admin.


FITUR LOGIN ADMIN DAN SISWA:
1. Jika database lama sudah ada, import update_login.sql di phpMyAdmin. Jika instalasi baru, import database.sql.
   Setelah itu buka http://localhost/data-siswa/login.php
2. Login admin awal: username admin, password admin12345. Segera ganti password admin
   sebelum aplikasi dipakai bersama atau dipasang online.
3. Admin membuka menu Akun Siswa untuk membuat atau reset akun. Username siswa
   otomatis menggunakan NIS, password awal ditentukan oleh admin (minimal 6 karakter).
4. Siswa login memakai NIS dan password yang diberikan admin. Siswa hanya dapat
   mengerjakan ujian atas namanya sendiri dan melihat riwayat skor miliknya.
5. Siswa dapat mengganti password melalui menu Ganti Password.
6. Admin dapat mengelola data, jenis pelatihan, bank soal, dan melihat seluruh hasil.
7. Gunakan menu Keluar untuk mengakhiri sesi.

MODUL KARTU UJIAN:
1. Import file update_kartu_ujian.sql melalui phpMyAdmin setelah database db_sekolah tersedia.
2. Login admin, buka menu Kartu Ujian, pilih siswa dan jenis pelatihan, isi tanggal, waktu, ruang, dan nomor peserta.
3. Admin dapat mencetak semua kartu atau satu kartu. Siswa login untuk melihat dan mencetak kartu miliknya.

DETAIL KARTU UJIAN LENGKAP:
- Kartu menampilkan foto peserta dan identitas lengkap: nama, NIS, jenis kelamin,
  tempat/tanggal lahir, kelas, jurusan, alamat, nomor HP, dan email.
- Kartu juga memuat jenis pelatihan, nomor kartu, nomor peserta, tanggal, jam,
  ruang ujian, serta token/kode verifikasi.
- Foto kartu diambil dari foto siswa yang diunggah melalui menu Tambah/Edit Siswa.
- Admin dapat menerbitkan atau memperbarui kartu untuk setiap siswa dan jenis pelatihan.
- Siswa hanya dapat melihat dan mencetak kartu miliknya sendiri.
- Pastikan folder uploads dapat ditulisi oleh PHP untuk menyimpan foto siswa.


FITUR SERTIFIKAT SISWA
1. Import file update_sertifikat.sql melalui phpMyAdmin ke database db_sekolah.
2. Login sebagai admin, buka menu Sertifikat Siswa.
3. Hasil ujian dengan nilai minimal 75 dapat diterbitkan sebagai sertifikat.
4. Isi nama dan jabatan pimpinan, lalu unggah tanda tangan pimpinan format PNG/JPG/WEBP maksimal 2 MB.
5. Logo LPK Mutiara Komputer sudah disertakan pada folder assets/logo-lpk.png.
6. Siswa login ke portal dan membuka menu Sertifikat Saya untuk melihat serta mencetak sertifikat.
7. Sertifikat berisi identitas siswa, foto, jenis pelatihan, nilai akhir, predikat, nomor sertifikat, tanggal terbit, dan tanda tangan pimpinan.
8. Tampilan sertifikat menggunakan tema biru elegan dengan logo LPK, ukuran cetak A4 landscape.
9. Gunakan tombol Cetak Sertifikat Ini untuk mencetak satu sertifikat siswa saja.
10. Pada dialog cetak, pilih ukuran kertas A4, orientasi Landscape, dan aktifkan Background graphics
    agar warna biru tercetak sesuai desain.
