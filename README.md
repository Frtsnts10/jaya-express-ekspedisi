# jaya-express-ekspedisi

Redesign konsep baru situs Jaya Express (PHP 8, tanpa framework/database).

## Menjalankan
    php -S localhost:8000

## Struktur
- `index.php`, `layanan.php`, `tarif.php`, `lacak.php`, `kontak.php` — halaman
- `includes/` — konfigurasi, header, footer
- `data/` — katalog layanan, zona tarif, data resi contoh (ganti dengan database)
- `storage/` — pesan kontak (`messages.jsonl`, tidak di-commit)

Catatan: konten, tarif, dan data resi adalah placeholder; sesuaikan dengan data resmi perusahaan.
