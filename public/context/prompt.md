judul aplikasi: healtask
deskripsi: aplikasi pengatur jadwal tugas dan pengingat kesehatan untuk mahasiswa

konsep aplikasi:
sebagai aplikasi manajemen waktu antara tugas, kegiatan, dan pola hidup sehat untuk mahasiswa.

fitur utama: ada fitur kalender untuk mengatur jadwal apa yang akan dilakukan untuk mahasiswa pada tanggal tersebut lenkap serta estimasi waktunya.

data utama dibagi menjadi 3 kelompok besar: tugas, kegiatan lainnya (bisa diisi sendiri contoh: kegiatan organisasi, ukm, dll), dan kesehatan (rekomendasi aktivitas fisik yang dapat dipilih pada halaman khusus.). yang kemudian data tersebut digunakan pada fitur kalender


tech stack:
    Laravel
    Blade
    Tailwind CSS
    Alpine.js
    MySQL


design:
-Minimalist
-Responsive
-Mobile-first
-simple

coding rules:

    Gunakan Laravel best practices.
    Gunakan Blade untuk frontend.
    Gunakan Tailwind CSS untuk styling.
    Hindari kode yang tidak diperlukan.
    Gunakan reusable components.
    Jangan membuat file baru jika masih bisa menggunakan component yang sudah ada.
    sertakan dokumentasi pada setiap fungsi dan hindari memakai emote
    gunakan syntaks yang ramah pemula, jangan yang terlalu kompleks
    gunakan folder public/context/referensi sebagai referensi awal membuat ui halaman berupa mobile


UI Prioritaskan:
-User experience
-Responsive design
-Accessibility
-Clean layout
-sedikit animasi

database:
    Gunakan struktur tabel dari file SQL di folder public/context/referensi/database sebagai acuan migrasi awal Laravel.
    Buat dan kelola migrasi di folder database/migrations untuk membangun struktur tersebut pada database MySQL proyek.
    File SQL hanya menjadi referensi skema awal; aplikasi harus terhubung ke database proyek, bukan ke file atau database sumber.
    Perubahan skema berikutnya harus dikelola melalui migrasi Laravel di proyek ini.


