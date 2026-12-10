judul aplikasi: healtask
deskripsi: aplikasi pengatur jadwal tugas dan pengingat kesehatan untuk mahasiswa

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


