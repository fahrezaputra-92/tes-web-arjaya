DOKUMENTASI

Part Migrasi Database : 
Create tabel User, Customer, Product, Sales Order dan Sales Order Item.

Relasi:
- User tidak ada relasi, khusus akun Admin.
- Customer: HasMany Sales Order.
- Product: HasMany Sales Order Item.
- Sales Order: BelongsTo Customer, HasMany Sales Order Item.
- Sales Order Item: BelongsTo Sales Order, BelongsTo Product.

Fitur Login (AuthController.php)
- Logic login, cek user redirect to dashboard. Tidak ada user show login form.
- Logic logout, cek user logout redirect to login.
- view login menggunakan layout auth.blade.php

Fitur Dashboard
- Tanpa controller, tampilan simpel hanya ada shortcut ke navigasi masing2 fitur (Customer, Produk, dan Sales Order).

Fitur Customer (CustomerController.php)
- Route index => /dashboard/customer
    - Tampilkan semua data customer mulai dari terbaru, pagination 10 item
    - Tampilkan menggunakan modal untuk tambah, edit dan hapus.
- Route store => /dashboard/customer (POST)
    - Modal popup untuk tambah data customer, wajib isi untuk nama dan email. Value is_active otomatis true
- Route edit => /dashboard/customer/{customer} (PUT)
    - Modal popup untuk edit data customer.
    - Otomatis terisi dari data customer yg ada.
- Route delete => /dashboard/customer/{customer} (DELETE)
    - Modal popup untuk hpus data customer.


Fitur Produk (ProductController.php)
- Route index => /dashboard/product
    - Tampilkan semua data product mulai dari terbaru, pagination 10 item
    - Tampilkan menggunakan modal untuk tambah, edit dan hapus.
- Route store => /dashboard/product (POST)
    - Modal popup untuk tambah data product, wajib isi untuk nama, deskripsi, harga dan stock. Value is_active otomatis true
- Route edit => /dashboard/product/{product} (PUT)
    - Modal popup untuk edit data product.
    - Otomatis terisi dari data product yg ada.
- Route delete => /dashboard/product/{product} (DELETE)
    - Modal popup untuk hpus data product.


Fitur Sales Order (SalesOrderController.php)
- Route index => /dashboard/sales-order
    - Tampilkan semua data sales order mulai dari terbaru, pagination 10 item
    - Tampilkan menggunakan modal untuk tambah, lihat detail dan hapus.
- Route store => /dashboard/sales-order (POST)
    - Modal popup untuk tambah data sales order, wajib isi untuk customer, tanggal dan item.
    - Menggunakan vanila js untuk hitung qty * price otomatis, dan total jumlah pesanan otomatis.
    - Auto decrement stok pada tabel Product.
    - Metode penyimpanan data menggunakan looping objek, menjadikan produk sebagai array dan disimpan satu per satu ke tabel Sales Order Item.
- Route delete => /dashboard/sales-order/{salesOrder} (DELETE)
    - Modal popup untuk hapus data sales order.
    - Auto increment stok pada tabel Product jika transaksi SO dihapus..
    

    
