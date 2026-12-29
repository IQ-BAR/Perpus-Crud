Judul Proyek Sistem Perpus

Desc Singkat
Ini merupakan aplikasi peminjaman buku. yang di mana pengunjung sebagai peminjam/melihat daftar pinjam. Petugas sebagai Menambahkan,menghapus, atau mengupdate buku.

Cara Menjalankan
1. Simpan folder projek di `htdocs` ubah nama menjadi `perpus`.
2. Nyalakan Apache dan MySQL di XAMPP.
3. Buat database bernama `perpus` di phpMyAdmin, lalu import `perpus.sql`.
4. Buka http://localhost/perpus/


Cara masuk di applikasi perpus.

1. Copy link ini 'http://localhost/perpus/auth/login.php'
2. Setelah masuk silahkan login sebagai petugas/pengguna

Username dan password peminjam dan petugas
1. username: fairus Pass: fairus - peminjam
2. petugas: petugas Pass: petugas - petugas


Cara Menggunakan CRUD pada applikasi perpus.

Langkah-Langkah Menambahkan Buku:
1. Login Sebagai Petugas (username:petugas / password:petugas).
2. Setelah masuk ke dash board petugas, klik tambah buku/+.
3. Setelah itu ketik judul,penulis,penerbit.
4. Ketika sudah maka tekan button "Tambah".

Langkah-langkah mengedit Buku:
1. Klik edit yang ada di table aksi.
2. Masukkan judul,penulis,penerbit.
3. Klik tombol "Update".

Cara menghapus row pada table.
1. Klik hapus pada bagian table aksi.




Cara meminjam dan mengembalikan buku sebagai pengunjung.
1. Login Sebagai Pengunjung (username:pengunjung / password:pengunjung).
2. Setelah masukke dashboard, Klik button pinjam.
3. Setelah itu masukkan id pengguna(2 = pengunjung 1 = petugas)
4. Masukkan id buku.
5. Masukkan tanggal.
6. Setelah itu Klik button "Pinjam".
7. Jika ingin mengembalikan buku klik mengembalikan yang ada di table aksi.