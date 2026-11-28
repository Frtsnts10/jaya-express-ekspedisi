# jaya-express-ekspedisi

Situs PT. Jaya Express (PHP 8, tanpa framework) dengan pelacakan resi dan halaman admin.
Konten, logo, dan foto berasal dari situs jaya-express.com yang ada.

## Menjalankan lokal
    STORE=file ADMIN_USER=admin ADMIN_SECRET=rahasia-panjang \
    ADMIN_PASSWORD_HASH="$(php -r 'echo password_hash("passwordmu", PASSWORD_DEFAULT);')" \
    php -S localhost:8000

Driver `file` menyimpan data di `storage/store.json` (tidak di-commit). Buka `/admin/login.php`.

## Halaman
- Publik: `index.php`, `tentang.php`, `layanan.php`, `lacak.php`, `syarat.php`, `kontak.php`
- Admin (satu akun): `/admin/login.php`, `/admin/index.php` (daftar & cari resi), `/admin/shipment.php` (buat resi, tambah status), `/admin/print.php` (cetak STT + QR)

## Setup produksi (Vercel + Supabase)
1. Buat proyek di Supabase, buka **SQL Editor**, jalankan isi `db/schema.sql`.
2. Di Supabase: **Project Settings → API**, salin `Project URL` dan kunci **service_role** (rahasia, jangan dibagikan atau di-commit).
3. Di Vercel: **Settings → Environment Variables**, isi:

| Variabel | Isi |
|---|---|
| `STORE` | `supabase` |
| `SUPABASE_URL` | Project URL, mis. `https://xxxx.supabase.co` |
| `SUPABASE_SERVICE_KEY` | kunci service_role |
| `ADMIN_USER` | username admin |
| `ADMIN_PASSWORD_HASH` | hasil `php -r 'echo password_hash("passwordmu", PASSWORD_DEFAULT);'` |
| `ADMIN_SECRET` | string acak panjang (penanda tangan cookie login) |
| `CSRF_SECRET` | string acak panjang (token form) |
| `SITE_URL` | alamat situs untuk isi QR, mis. `https://jaya-express.com` (jika kosong, memakai alamat yang sedang dibuka) |

4. Redeploy. Buka `/admin/login.php`, buat resi, tambah status, lalu cek di `/lacak.php`.

## Cetak STT + QR
Di halaman detail resi, tombol **Cetak STT + QR** membuka label A6 (105 × 148 mm) berisi logo, nomor STT, QR, dan data paket. QR berisi alamat `SITE_URL/lacak.php?resi=NOMOR`, jadi memindainya langsung membuka halaman lacak. Pada dialog cetak, matikan "Header dan footer". QR dibuat di browser memakai `assets/js/vendor/qrcode.js` (lihat `assets/js/vendor/README.md`), tanpa layanan eksternal. Set `SITE_URL` ke domain final sebelum mencetak label sungguhan, agar QR tidak menunjuk ke alamat preview.

## Catatan keamanan
- Tabel di Supabase memakai Row Level Security tanpa policy publik; hanya server (service key) yang bisa membaca/menulis. Jangan pernah menaruh service key di kode front-end.
- Login admin berupa cookie bertanda tangan (8 jam). Belum ada pembatasan percobaan login; pakai password panjang.
- Satu akun bersama: tidak tercatat siapa yang mengubah status.
- Nomor STT otomatis berupa `JEX` + 8 karakter acak agar tidak bisa ditebak berurutan.
