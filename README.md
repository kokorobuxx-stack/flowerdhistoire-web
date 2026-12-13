# flowerdhistoire.ktb — Aplikasi Web Manajemen Pesanan UMKM

Aplikasi web manajemen katalog dan pesanan berbasis **PHP Native (Arsitektur MVC Ringan)** dan **MySQL (PDO)** untuk UMKM florist **flowerdhistoire.ktb**.

## Fitur Utama & Bonus

1. **Autentikasi & Pemisahan Peran:** Login/Logout berbasis session dengan hashing `bcrypt`, pembatasan 5x gagal login (lockout 5 menit), serta pemisahan hak akses **Admin** (CRUD penuh) dan **Staf** (operasional pesanan & chat).
2. **CRUD Produk & Unggah Foto:** Manajemen katalog bunga lengkap dengan validasi MIME type foto asli (`finfo_file`) untuk format JPG, PNG, dan WebP.
3. **CRUD Pesanan & Kalkulasi Otomatis:** Pembuatan pesanan multi-item dengan kalkulasi subtotal & total otomatis di frontend sekaligus verifikasi ulang harga dari database di server, manajemen stok transaksional, dan pembaruan status.
4. **Algoritma & Struktur Data Riwayat Pesanan:**
   - **Hash Map (Associative Array):** Mengelompokkan item pesanan ke pesanan induk dalam kompleksitas $O(n + m)$ untuk menghindari query berulang (_N+1 query_).
   - **Linear Search ($O(n)$):** Pencarian multi-atribut (kode pesanan, nama pelanggan, nomor WhatsApp, dan nama produk).
   - **Merge Sort ($O(n \log n)$):** Pengurutan riwayat pesanan secara stabil berdasarkan tanggal transaksi, total harga, atau nama pelanggan.
5. **Widget Live Chat CS AI:** Terintegrasi dengan API AI melalui backend PHP, membaca katalog & stok produk real-time dari database, serta dilengkapi _rate limiter_ maksimal 5 pesan per menit per sesi.
6. **Konfirmasi Instan WhatsApp & Ekspor CSV:** Tombol **Kirim ke WA** dengan format pesan rincian pesanan terisi otomatis serta fitur ekspor laporan pesanan ke format `.csv`.

## Entity Relationship Diagram (ERD)

```text
+---------------+       1:N       +-------------------+       1:N       +---------------+
|     users     |---------------->|      orders       |---------------->|  order_items  |
+---------------+                 +-------------------+                 +---------------+
| PK id         |                 | PK id             |                 | PK id         |
|    name       |                 |    order_code     |                 | FK order_id   |
|    username   |                 |    customer_name  |                 | FK product_id |
|    password   |                 |    customer_phone |                 |    unit_price |
|    role       |                 |    status         |                 |    quantity   |
+---------------+                 |    total_price    |                 |    subtotal   |
        |                         | FK created_by     |                 +---------------+
        | 1:N                     +-------------------+                         |
        v                                                                       | N:1
+---------------+                                                       +---------------+
|   chat_logs   |                                                       |   products    |
+---------------+                                                       +---------------+
| PK id         |                                                       | PK id         |
| FK user_id    |                                                       |    sku        |
|    session_key|                                                       |    name       |
|    user_msg   |                                                       |    category   |
|    bot_reply  |                                                       |    price      |
+---------------+                                                       |    stock      |
                                                                        +---------------+
```
