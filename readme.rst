#########
Co-Sentra
#########

Co-Sentra menggunakan PHP 8.2 atau lebih baru dengan ekstensi mysqli, mbstring,
fileinfo, curl dan session, serta MySQL/MariaDB dengan InnoDB. Edit hostname,
username, password dan database langsung di ``application/config/database.php``.
TCPDF 6.7.5 disertakan di ``application/third_party/tcpdf`` untuk ekspor PDF;
lisensi pustaka tersedia dalam direktori tersebut. Composer tidak diperlukan
untuk ekspor PDF.
Skema dan akun awal diimpor secara terpisah; tidak ada berkas SQL di repositori.
Gunakan hash yang dihasilkan oleh ``password_hash`` untuk password akun awal.
Database lokal menggunakan nama ``cosentra``. Untuk instalasi yang sudah ada,
cadangkan dan ekspor database lama, lalu impor ke database ``cosentra``.
URL lokal dikonfigurasi sebagai ``http://localhost/co-sentra/``; sesuaikan
nama direktori instalasi atau alias Apache dengan URL tersebut. Pada Apache,
aktifkan ``mod_rewrite`` dan izinkan ``AllowOverride All`` untuk direktori
aplikasi agar tautan tanpa ``index.php`` dapat berfungsi. Untuk server lain,
konfigurasi rewrite ke ``index.php`` perlu disesuaikan.
Pilihan pada formulir dan filter menggunakan Select2 yang disertakan di
``assets/vendor/select2``; tanpa JavaScript, pilihan tetap tersedia secara biasa.

Atur URL produksi di ``application/config/config.php`` dan sesuaikan
``RewriteBase`` di ``.htaccess`` jika lokasi aplikasi berubah, jalankan dengan
``CI_ENV=production``, gunakan HTTPS, dan set ``APP_HTTPS=1`` agar cookie hanya
dikirim melalui HTTPS. Pastikan direktori ``application/cache`` dapat ditulis
oleh server. Direktori ``application``
harus ditolak dari akses web langsung (termasuk pada Nginx); lampiran diakses
melalui controller setelah pemeriksaan hak akses. Batasi juga akses ke
``system``, konfigurasi dan file tersembunyi pada web server.

Lampiran disimpan pada tabel ``media`` di database, maksimal 2 MB per berkas,
dan hanya dapat diunduh melalui proyek yang diizinkan. Bukti beban baru hanya
menerima JPG/PNG; bukti tahapan menerima JPG/PNG/PDF. Bukti beban PDF yang
sudah tersimpan tetap dapat dilihat dan diunduh.
Lampiran tahapan yang diganti tetap tersimpan di database sebagai arsip,
meskipun hanya lampiran terbaru ditampilkan pada proyek.
Pastikan ``upload_max_filesize`` dan ``post_max_size`` PHP cukup besar,
serta ``max_allowed_packet`` MySQL/MariaDB minimal 8 MB.

Sertakan tabel ``media`` dalam backup database.

Owner dapat melihat laba; akses laba untuk admin dapat diaktifkan melalui
``application/config/cosentra.php``. Progres adalah jumlah bobot tahapan
berstatus selesai; bobot proyek harus tepat 100%. Margin tidak tersedia jika
nominal deal nol. Filter periode dashboard dan laporan menggunakan tanggal
mulai proyek. Laporan PDF menggunakan TCPDF, dengan rekap keseluruhan pada
halaman pertama dan setiap proyek dimulai pada halaman baru. Rekap mencakup
proyek yang dibatalkan; margin gabungan adalah total laba dibagi total deal.
Halaman laporan menampilkan ringkasan sesuai filter yang diterapkan; rincian
tahapan dan beban dapat dibuka per proyek, dengan pratinjau dan unduhan bukti
melalui modal. Ekspor PDF memakai filter tersebut.
Foto lampiran JPG/PNG tahapan dan beban disematkan setelah rekap masing-masing
proyek, terpisah menurut jenis bukti dan maksimal empat gambar per halaman.
PNG transparan memerlukan ekstensi GD atau Imagick. Dokumen PDF dan gambar
yang tidak dapat disematkan tetap tersedia melalui tautan pada kolom bukti.
Waktu perubahan laporan PDF menggunakan zona waktu browser pengakses.
Laporan juga dapat dicetak melalui browser.
Data pegawai dikelola oleh owner dan admin. Pegawai yang masih menjadi PIC
atau memiliki riwayat beban tidak dapat dihapus agar data proyek tetap utuh.
Setiap penyimpanan edit beban mencatat akun dan waktu perubahan terakhir (UTC),
sementara pencatat awal tetap tersimpan. Perubahan sebelum fitur ini tidak dapat
direkonstruksi. Fitur ini bukan riwayat lengkap perubahan dan tidak dengan
sendirinya mencegah kecurangan. Kolom ``expenses.updated_by`` dan
``expenses.updated_at`` harus ditambahkan ke database sebelum versi ini dipakai.
Waktu perubahan pada halaman dan laporan cetak ditampilkan sesuai zona waktu
browser; tanpa JavaScript ditampilkan dalam UTC. Ekspor CSV dan PDF menggunakan UTC.
Tampilan mengadaptasi aset layout, tombol, dan master dari proyek Co-Balance
(``anantaricalista/cobalance``, lisensi MIT).

###################
What is CodeIgniter
###################

CodeIgniter is an Application Development Framework - a toolkit - for people
who build web sites using PHP. Its goal is to enable you to develop projects
much faster than you could if you were writing code from scratch, by providing
a rich set of libraries for commonly needed tasks, as well as a simple
interface and logical structure to access these libraries. CodeIgniter lets
you creatively focus on your project by minimizing the amount of code needed
for a given task.

*******************
Release Information
*******************

This repo contains in-development code for future releases. To download the
latest stable release please visit the `CodeIgniter Downloads
<https://codeigniter.com/download>`_ page.

**************************
Changelog and New Features
**************************

You can find a list of all changes for each release in the `user
guide change log <https://github.com/bcit-ci/CodeIgniter/blob/develop/user_guide_src/source/changelog.rst>`_.

*******************
Server Requirements
*******************

Co-Sentra requires PHP 8.2 or newer and the extensions listed above.

************
Installation
************

Please see the `installation section <https://codeigniter.com/userguide3/installation/index.html>`_
of the CodeIgniter User Guide.

*******
License
*******

Please see the `license
agreement <https://github.com/bcit-ci/CodeIgniter/blob/develop/user_guide_src/source/license.rst>`_.

*********
Resources
*********

-  `User Guide <https://codeigniter.com/docs>`_
-  `Contributing Guide <https://github.com/bcit-ci/CodeIgniter/blob/develop/contributing.md>`_
-  `Language File Translations <https://github.com/bcit-ci/codeigniter3-translations>`_
-  `Community Forums <http://forum.codeigniter.com/>`_
-  `Community Wiki <https://github.com/bcit-ci/CodeIgniter/wiki>`_
-  `Community Slack Channel <https://codeigniterchat.slack.com>`_

Report security issues to our `Security Panel <mailto:security@codeigniter.com>`_
or via our `page on HackerOne <https://hackerone.com/codeigniter>`_, thank you.

***************
Acknowledgement
***************

The CodeIgniter team would like to thank EllisLab, all the
contributors to the CodeIgniter project and you, the CodeIgniter user.
