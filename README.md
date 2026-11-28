# jaya-express-ekspedisi

Redesign konsep baru situs Jaya Express (PHP 8, tanpa framework/database).

## Menjalankan
    php -S localhost:8000

## Struktur
- `index.php`, `tentang.php`, `layanan.php`, `lacak.php`, `syarat.php`, `kontak.php` — halaman
- `includes/` — konfigurasi, header, footer
- `data/` — layanan dan sumber data pelacakan (`shipments.php` masih kosong; hubungkan ke data STT/resi)
- `storage/` — pesan kontak (`messages.jsonl`, tidak di-commit)

Konten, logo, dan foto berasal dari situs jaya-express.com yang ada. Pelacakan online belum terhubung ke data resi.
