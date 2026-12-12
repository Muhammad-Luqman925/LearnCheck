# Panduan CI/CD LearnCheck untuk Rumahweb (cPanel — Domain Utama Tanpa Terminal)

Proyek ini sudah dilengkapi 2 workflow GitHub Actions:
- **CI (`.github/workflows/ci.yml`)**: Otomatis menjalankan `php artisan test` dan `npm run build` di setiap `push` / `pull_request`.
- **CD (`.github/workflows/deploy.yml`)**: Jika seluruh test lolos saat `push` ke `main`, GitHub Actions akan menjalankan `composer install --no-dev` + `npm run build` di runner GitHub, lalu menyinkronkan ke cPanel Rumahweb via **FTPS** ke 2 folder aman:
  1. `/learncheck/` → aplikasi inti Laravel (di luar `public_html`, aman dari akses browser).
  2. `/public_html/` → isi folder `public/` (aset Vite + `index.php` khusus cPanel yang mengarah ke `../learncheck/`).

---

## Langkah 1 — Setup Pertama Kali di cPanel Rumahweb (Cukup 1 Kali)

1. **Pilih Versi PHP (8.2 atau 8.3)**:
   - Buka cPanel -> menu **Select PHP Version** (atau **MultiPHP Manager**).
   - Pilih **PHP 8.2** atau **PHP 8.3**.
   - Pastikan ekstensi berikut aktif: `pdo_mysql`, `mbstring`, `zip`, `gd`, `fileinfo`, `xml`, `ctype`, `bcmath`, `openssl`.

2. **Buat Database MySQL**:
   - Buka cPanel -> **MySQL Database Wizard**.
   - Buat database, user, dan password, lalu berikan **ALL PRIVILEGES**. Catat ketiganya.

3. **Buat Folder `learncheck` & File `.env` Produksi di File Manager**:
   - Buka cPanel -> **File Manager** -> di root `/home/<user_cpanel>/` (sejajar dengan `public_html`), buat folder baru bernama **`learncheck`**.
   - Di dalam `/home/<user_cpanel>/learncheck/`, buat file `.env` dan isi:
     ```env
     APP_NAME=LearnCheck
     APP_ENV=production
     APP_KEY=base64:... (isi key 32-byte Laravel Anda)
     APP_DEBUG=false
     APP_URL=https://domainanda.com

     DB_CONNECTION=mysql
     DB_HOST=127.0.0.1
     DB_PORT=3306
     DB_DATABASE=nama_db_cpanel
     DB_USERNAME=user_db_cpanel
     DB_PASSWORD=password_db_cpanel

     SESSION_DRIVER=database
     CACHE_STORE=database
     QUEUE_CONNECTION=sync
     ```
   - File `.env` dan folder `storage/` ini **tidak akan pernah ditimpa** oleh CI/CD.

4. **Buat Akun FTP untuk GitHub Actions**:
   - Buka cPanel -> menu **FTP Accounts**.
   - Buat akun baru (misal `deploy`), masukkan password kuat.
   - **Directory**: kosongkan agar mengarah ke root `/home/<user_cpanel>/` (penting agar 1 akun FTP bisa sync ke `/learncheck/` dan `/public_html/` sekaligus!).
   - **Quota**: Unlimited -> klik **Create FTP Account**.

---

## Langkah 2 — Isi GitHub Secrets

Buka repository GitHub Anda -> **Settings** -> **Secrets and variables** -> **Actions** -> **New repository secret**, lalu tambahkan:

| Nama Secret | Contoh Isi | Wajib? |
| :--- | :--- | :--- |
| `FTP_SERVER` | `ftp.domainanda.com` | Wajib |
| `FTP_USERNAME` | `deploy@domainanda.com` | Wajib |
| `FTP_PASSWORD` | `PasswordKuat123!` | Wajib |
| `FTP_APP_DIR` | `/learncheck/` | Opsional (default `/learncheck/`) |
| `FTP_PUBLIC_DIR` | `/public_html/` | Opsional (default `/public_html/`) |

---

## Langkah 3 — Push & Deploy Otomatis

1. Commit dan push perubahan Anda ke branch `main`:
   ```bash
   git push origin main
   ```
2. Buka tab **Actions** di GitHub dan pantau workflow **CD — Deploy to Rumahweb cPanel (Main Domain FTPS)** hingga hijau.

---

## Langkah 4 — Menjalankan Migrasi Database Tanpa Terminal (Pakai Cron Jobs)

Karena cPanel shared hosting tidak memiliki menu Terminal, jalankan migrasi (pertama kali deploy atau saat ada file migrasi baru) menggunakan menu **Cron Jobs** di cPanel:

1. Buka cPanel -> menu **Cron Jobs**.
2. Pada **Common Settings**, pilih **Once Per Minute (`* * * * *`)**.
3. Pada kolom **Command**, masukkan:
   ```bash
   /usr/local/bin/php /home/<user_cpanel>/learncheck/artisan migrate --force && ln -sfn /home/<user_cpanel>/learncheck/storage/app/public /home/<user_cpanel>/public_html/storage
   ```
   *(Jika Rumahweb memakai binary PHP 8.3 khusus, ganti `/usr/local/bin/php` dengan `/opt/alt/php83/usr/bin/php` atau `/opt/cpanel/ea-php83/root/usr/bin/php`).*
4. Klik **Add New Cron Job**, tunggu **1 menit**, lalu **HAPUS (Delete)** cron job tersebut setelah tabel muncul di phpMyAdmin!
5. Jika perlu menjalankan Seeder awal (akun admin/dosen), ulangi 1 menit dengan command:
   ```bash
   /usr/local/bin/php /home/<user_cpanel>/learncheck/artisan db:seed --force
   ```
   Lalu hapus cron job setelah 1 menit.
