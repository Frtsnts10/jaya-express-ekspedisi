# jaya-express-ekspedisi

Situs PT. Jaya Express: Next.js (App Router, TypeScript) + Supabase, dengan pelacakan resi, admin, dan cetak STT + QR.
Konten, logo, dan foto berasal dari situs jaya-express.com yang ada.

## Menjalankan lokal
```
npm install
ADMIN_USER=admin \
ADMIN_SECRET="$(openssl rand -hex 32)" \
ADMIN_PASSWORD_HASH="$(node -e "console.log(require('bcryptjs').hashSync(process.argv[1],10))" 'passwordmu')" \
npm run dev
```
Tanpa `SUPABASE_URL`/`SUPABASE_SERVICE_KEY`, data disimpan di `storage/store.json` (driver file, tidak di-commit, hanya untuk lokal). Buka http://localhost:3000, admin di `/admin/login`.

Perintah lain: `npm run build`, `npm start`, `npm run typecheck`. Butuh Node 20.9 atau lebih baru.

## Halaman
- Publik: `/`, `/tentang`, `/layanan`, `/lacak?resi=NOMOR`, `/syarat`, `/kontak`
- Admin (satu akun): `/admin/login`, `/admin` (daftar dan cari resi), `/admin/resi/baru`, `/admin/resi/NOMOR` (detail, tambah status), `/admin/cetak/NOMOR` (label A6 + QR)
- Alamat lama berakhiran `.php` (termasuk QR yang sudah tercetak, mis. `/lacak.php?resi=...`) dialihkan otomatis ke alamat baru.

## Setup produksi (Vercel + Supabase)
1. **Supabase:** buat proyek baru (region terdekat, mis. Singapore). Buka **SQL Editor → New query**, tempel seluruh isi `db/schema.sql`, klik **Run**. Di **Table Editor** harus muncul tabel `shipments` dan `tracking_events`.
2. **Ambil URL dan kunci:** **Project Settings → API**. Salin `Project URL`. Untuk kunci, pakai **Secret key** (`sb_secret_…`) atau, bila proyekmu masih memakai kunci lama, **service_role**. Keduanya didukung. Jangan pakai kunci `anon`/`publishable`, dan jangan pernah menaruh kunci ini di kode atau front-end.
3. **Buat nilai rahasia** (di terminal komputermu, bukan di chat):
   - `ADMIN_SECRET`: `openssl rand -hex 32` (minimal 16 karakter).
   - `ADMIN_PASSWORD_HASH`: di folder proyek setelah `npm install`, jalankan `node -e "console.log(require('bcryptjs').hashSync(process.argv[1],10))" 'PASSWORD-ADMINMU'`. Hash bcrypt dari `htpasswd -bnBC 10 "" 'PASSWORD' | tr -d ':\n'` atau PHP `password_hash` (diawali `$2y$`) juga diterima.
4. **Vercel → Settings → Environment Variables** (centang Production dan Preview), isi:

| Variabel | Isi |
|---|---|
| `SUPABASE_URL` | Project URL, mis. `https://xxxx.supabase.co` |
| `SUPABASE_SERVICE_KEY` | Secret key atau service_role |
| `ADMIN_USER` | username admin |
| `ADMIN_PASSWORD_HASH` | hash bcrypt dari langkah 3 |
| `ADMIN_SECRET` | hasil `openssl rand -hex 32` |
| `SITE_URL` | alamat situs untuk isi QR, mis. `https://jaya-express.com` (jika kosong, memakai alamat yang sedang dibuka) |

   `STORE` tidak perlu diisi: Supabase dipakai otomatis bila `SUPABASE_URL` dan `SUPABASE_SERVICE_KEY` ada (paksa dengan `STORE=supabase` atau `STORE=file`).
5. **Redeploy** (Deployments → titik tiga → Redeploy; variabel baru hanya berlaku untuk deploy berikutnya). Buka `/admin/login`, login, buat satu resi, tambah status, lalu cek di `/lacak`.

Jika gagal: galat dari server tercatat di Vercel → **Logs**. `Supabase HTTP 401` berarti URL atau kunci salah, `HTTP 404` biasanya `schema.sql` belum dijalankan. Mengganti `ADMIN_PASSWORD_HASH` otomatis mengakhiri semua sesi admin yang sedang login.

## Cetak STT + QR
Di halaman detail resi, tombol **Cetak STT + QR** membuka label A6 (105 × 148 mm) berisi logo, nomor STT, QR, dan data paket. QR berisi alamat `SITE_URL/lacak?resi=NOMOR`, jadi memindainya langsung membuka halaman lacak. Pada dialog cetak, matikan "Header dan footer". QR dibuat di server memakai `qrcode-generator` (MIT), tanpa layanan eksternal. Set `SITE_URL` ke domain final sebelum mencetak label sungguhan, agar QR tidak menunjuk ke alamat preview.

## Struktur
- `app/(site)/…` halaman publik dan admin (dengan header/footer), `app/(bare)/admin/cetak/…` label cetak tanpa header/footer
- `lib/store/…` penyimpanan data: `supabase.ts` (REST), `file.ts` (lokal), `index.ts` (pemilih driver)
- `lib/auth.ts` sesi admin (JWT di cookie HttpOnly, 8 jam), `lib/config.ts` data perusahaan dan menu
- `db/schema.sql` skema Supabase, `public/img` logo dan foto

## Catatan keamanan
- Tabel di Supabase memakai Row Level Security tanpa policy publik; hanya server (secret/service key) yang bisa membaca/menulis. Jangan pernah menaruh kunci itu di kode front-end.
- Setiap halaman dan Server Action admin memeriksa sesi sendiri (Server Action adalah endpoint publik), dan gagal tertutup bila admin belum dikonfigurasi. Server Action Next.js juga menolak permintaan dengan Origin yang tidak cocok (perlindungan CSRF bawaan).
- Belum ada pembatasan percobaan login; pakai password panjang. Satu akun bersama: tidak tercatat siapa yang mengubah status.
- Nomor STT otomatis berupa `JEX` + 8 karakter acak agar tidak bisa ditebak berurutan.
- Pesan dari formulir kontak belum dikirim ke email; hanya dicatat di log server (Vercel Logs).
