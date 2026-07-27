# DocArchive - Digital Document Management Solution (DDMS) 📂

**DocArchive (DDMS)** adalah aplikasi manajemen dokumen digital berbasis web yang dirancang untuk memudahkan penyimpanan, pengelolaan, dan pengamanan arsip perusahaan secara terintegrasi antar departemen. 

Project ini dikembangkan menggunakan **Laravel** dan Vanilla CSS, dengan fokus pada UI/UX yang modern, performa cepat, serta sistem keamanan berlapis untuk dokumen rahasia.

---

## 🌟 Fitur Utama (Phase 1)

### 1. Multi-Role Dashboard
Aplikasi menyediakan tampilan dashboard yang disesuaikan dengan peran/hak akses masing-masing pengguna:
* **Staff:** Dapat mengunggah dokumen baru, melihat dokumen umum, serta mengakses dokumen rahasia yang dibagikan khusus (*for me*).
* **QMS (Quality Management System):** Memiliki hak akses menyeluruh untuk mengawasi seluruh dokumen dari berbagai departemen, melakukan filter, serta memantau statistik arsip perusahaan.
* **PIC & Manager:** Dashboard khusus untuk pengawasan arsip departemen dan persetujuan dokumen (*approval*).

### 2. Manajemen & Upload Dokumen
* **Upload PDF via Drag & Drop:** Dukungan unggah berkas PDF dengan pengisian metadata lengkap (Judul, Kategori, Nomor Dokumen Manual, Tanggal Expired, dll).
* **Create from Template:** Fitur pembuatan dokumen instan menggunakan standar template yang sudah disiapkan untuk departemen tertentu.
* **Filter & Pencarian Cepat:** Pencarian dokumen instan berbasis kata kunci (keyword), filter berdasarkan departemen/folder, dan tab **"For Me"** untuk melihat dokumen rahasia yang dibagikan ke user yang sedang login.

### 3. Keamanan & Privasi Berlapis (Document Security)
* **Tingkat Keamanan (Security Level):**
  * 🟢 **Open:** Bisa diakses dan diunduh oleh seluruh karyawan.
  * 🟡 **Confidential:** Hanya bisa diakses oleh pembuat dan user yang diberi izin (*Authorized Users*).
  * 🔴 **Top Secret:** Tingkat keamanan tertinggi untuk dokumen sangat rahasia.
* **Verifikasi PIN 6-Digit:** Pengamanan ekstra di mana user (QMS/Manager) wajib memasukkan 6 digit PIN keamanan rahasia sebelum mengupload atau memproses dokumen berstatus Confidential/Top Secret.
* **Dynamic PDF Watermark:** Sistem otomatis menempelkan *watermark* besar di tengah halaman PDF secara dinamis saat dokumen Confidential/Top Secret dibuka dalam mode *view-only*, untuk mencegah penyebaran informasi tanpa izin.

### 4. Pelacakan & Serah Terima (Audit Trail & Handover)
* **Serah Terima Dokumen (Handover):** Fitur konfirmasi penerimaan dokumen rahasia oleh *Authorized Users*, lengkap dengan pencatatan waktu pertama kali dokumen diakses (`first_accessed_at`).
* **Pelacakan Aktivitas (Last Seen):** Sistem mencatat secara otomatis siapa pengguna yang terakhir kali membuka atau melihat dokumen (`last_seen_by` & `last_seen_at`).

---

## 🛠️ Teknologi yang Digunakan

* **Backend:** PHP / Laravel 11
* **Frontend:** Blade Templating + Vanilla CSS (Custom Design System, tanpa framework UI berat)
* **Icons:** Lucide Icons
* **Database:** PostgreSQL / MySQL

---

## 🚀 Cara Menjalankan Project (Local Development)

1. **Clone repository ini:**
   ```bash
   git clone https://github.com/PT-Ewindo-IT-Team/DDMS.git
   cd DDMS

2. **Install dependency PHP & Node.js:**
    ```bash
    composer install
    npm install

3. **Duplikat file konfigurasi lingkungan (.env):**
    ```bash
    cp .env.example .env
    php artisan key:generate

4. **Sesuaikan koneksi database di file .env, lalu jalankan migrasi & seeder:**
    ```bash
    php artisan migrate --seed

5. **Jalankan server lokal:**
    ```bash
    php artisan serve
