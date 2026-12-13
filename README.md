# Tugas Pendahuluan Pemrograman Web - Laravel (Modul 11)

Repositori ini berisi hasil pengerjaan Tugas Pendahuluan Praktikum Pemrograman Web menggunakan framework **Laravel**.

---

## 📌 Modul 11: Laravel (Konsep MVC & Session)

### Jawaban Soal Teori

#### 1. Apa itu Framework Laravel?
**Laravel** adalah *framework* pengembangan aplikasi web berbasis bahasa pemrograman **PHP** yang bersifat *open-source* dan menerapkan pola arsitektur **MVC (Model-View-Controller)**. Laravel dirancang dengan sintaks yang ekspresif dan elegan untuk mempermudah proses pengembangan web modern melalui berbagai fitur bawaan seperti *routing*, manajemen *session*, autentikasi, *templating engine* (Blade), dan *database migration*.

#### 2. Istilah yang Sering Ditemui pada Framework Laravel
* **MVC (Model-View-Controller):** Pola arsitektur yang memisahkan logika pengolahan data (*Model*), antarmuka pengguna (*View*), dan pengendali alur aplikasi (*Controller*).
* **Routing:** Mekanisme untuk memetakan URL permintaan pengguna ke *Controller* atau *View* tertentu (dikonfigurasi pada `routes/web.php`).
* **Blade:** *Templating engine* bawaan Laravel untuk menulis tampilan HTML yang dinamis dengan sintaks PHP yang ringkas (`.blade.php`).
* **Artisan:** Antarmuka baris perintah (*Command Line Interface* / CLI) bawaan Laravel untuk membantu tugas pengembangan seperti membuat *controller*, *model*, *migration*, dan menjalankan server lokal.
* **Eloquent ORM:** Fitur pemetaan objek-relasional yang mempermudah interaksi dengan tabel database menggunakan model PHP tanpa harus menulis kueri SQL mentah.
* **Migration:** Sistem kontrol versi (*version control*) untuk skema database yang memungkinkan pembuatan dan perubahan struktur tabel melalui kode PHP.
* **Middleware:** Lapisan penyaring (*filter*) yang memproses permintaan HTTP sebelum masuk ke logika aplikasi (misalnya untuk validasi *session* atau proteksi CSRF).

#### 3. Apa itu Session pada Laravel dan Cara Kerjanya?
**Session** adalah mekanisme penyimpanan data sementara di sisi server untuk menyimpan informasi pengguna selama berinteraksi dengan aplikasi web, mengingat protokol HTTP bersifat *stateless* (tidak menyimpan riwayat permintaan sebelumnya).

**Cara Kerja Session:**
1. Ketika pengguna mengakses aplikasi, server membuat **Session ID** unik dan menyimpan datanya di sisi server (pada *driver* seperti `file`, `database`, atau `cookie`).
2. Server mengirimkan Session ID tersebut ke browser pengguna melalui **cookie** (`laravel_session`).
3. Pada setiap *request* berikutnya, browser mengirimkan kembali cookie berisi Session ID ke server.
4. Laravel mencocokkan Session ID tersebut dengan data yang tersimpan di server sehingga data (seperti Nama dan NIM) tetap dikenali antarhalaman.

---

### 📸 Dokumentasi Tahapan & Hasil Running (Modul 11)

#### 4. Tahapan Pembuatan Project Laravel
* **Proses Instalasi Project (`composer create-project`)**
<img width="862" height="464" alt="Screenshot 2026-12-13 201402" src="https://github.com/user-attachments/assets/c72d3ec2-b849-411f-869c-c09b9e2fc019" />
<img width="845" height="686" alt="Screenshot 2026-12-13 201947" src="https://github.com/user-attachments/assets/ec75f908-1f2a-4056-91b8-2878431b48fc" />

* **Menjalankan Server Lokal (`php artisan serve`) & Halaman Awal**
<img width="845" height="686" alt="Screenshot 2026-12-13 202300" src="https://github.com/user-attachments/assets/e8e4078b-b569-4585-b84f-bbb223aa8e46" />
<img width="930" height="686" alt="Screenshot 2026-12-13 204055" src="https://github.com/user-attachments/assets/d641777a-57f0-45b5-b9ea-eae5dc616f9c" />

#### 5. Hasil Implementasi MVC & Session Laravel
<img width="930" height="686" alt="Screenshot 2026-12-13 202847" src="https://github.com/user-attachments/assets/b84f88b4-53cc-43d5-8a43-76d42691c91c" />
<img width="930" height="686" alt="Screenshot 2026-12-13 204221" src="https://github.com/user-attachments/assets/b2f8ad5d-2208-492a-abd4-36dd7804de2b" />

