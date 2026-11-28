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
1. **Supabase:** buat proyek baru (region terdekat, mis. Singapore). Buka **SQL Editor → New query**, tempel seluruh isi `db/schema.sql`, klik **Run**. Di **Table Editor** harus muncul tabel `shipments` dan `tracking_events`.
2. **Ambil URL dan kunci:** **Project Settings → API**. Salin `Project URL`. Untuk kunci, pakai **Secret key** (`sb_secret_…`) atau, bila proyekmu masih memakai kunci lama, **service_role**. Keduanya didukung. Jangan pakai kunci `anon`/`publishable`, dan jangan pernah menaruh kunci ini di kode atau front-end.
3. **Buat nilai rahasia admin** (di terminal komputermu, bukan di chat):
   - `ADMIN_SECRET` dan `CSRF_SECRET`: jalankan `openssl rand -hex 32` dua kali (hasilnya harus berbeda).
   - `ADMIN_PASSWORD_HASH` (macOS/Linux): `htpasswd -bnBC 10 "" 'PASSWORDMU' | tr -d ':\n'`
     atau, jika ada PHP: `php -r 'echo password_hash("PASSWORDMU", PASSWORD_DEFAULT);'`
4. **Vercel → Settings → Environment Variables** (centang Production dan Preview), isi:

| Variabel | Isi |
|---|---|
| `STORE` | `supabase` |
| `SUPABASE_URL` | Project URL, mis. `https://xxxx.supabase.co` |
| `SUPABASE_SERVICE_KEY` | Secret key atau service_role |
| `ADMIN_USER` | username admin |
| `ADMIN_PASSWORD_HASH` | hasil langkah 3 (diawali `$2y$`) |
| `ADMIN_SECRET` | hasil `openssl rand -hex 32` |
| `CSRF_SECRET` | hasil `openssl rand -hex 32` (berbeda dari ADMIN_SECRET) |
| `SITE_URL` | alamat situs untuk isi QR, mis. `https://jaya-express.com` (jika kosong, memakai alamat yang sedang dibuka) |

5. **Redeploy** (Deployments → titik tiga → Redeploy; variabel baru hanya berlaku untuk deploy berikutnya). Buka `/admin/login.php`, login, buat satu resi, tambah status, lalu cek di `/lacak.php`.

Jika gagal: halaman lacak menulis galat ke log Vercel (**Logs**). Pesan `Supabase HTTP 401` berarti URL atau kunci salah, `HTTP 404` biasanya `schema.sql` belum dijalankan.

## Cetak STT + QR
Di halaman detail resi, tombol **Cetak STT + QR** membuka label A6 (105 × 148 mm) berisi logo, nomor STT, QR, dan data paket. QR berisi alamat `SITE_URL/lacak.php?resi=NOMOR`, jadi memindainya langsung membuka halaman lacak. Pada dialog cetak, matikan "Header dan footer". QR dibuat di browser memakai `assets/js/vendor/qrcode.js` (lihat `assets/js/vendor/README.md`), tanpa layanan eksternal. Set `SITE_URL` ke domain final sebelum mencetak label sungguhan, agar QR tidak menunjuk ke alamat preview.

## Catatan keamanan
- Tabel di Supabase memakai Row Level Security tanpa policy publik; hanya server (service key) yang bisa membaca/menulis. Jangan pernah menaruh service key di kode front-end.
- Login admin berupa cookie bertanda tangan (8 jam). Belum ada pembatasan percobaan login; pakai password panjang.
- Satu akun bersama: tidak tercatat siapa yang mengubah status.
- Nomor STT otomatis berupa `JEX` + 8 karakter acak agar tidak bisa ditebak berurutan.
