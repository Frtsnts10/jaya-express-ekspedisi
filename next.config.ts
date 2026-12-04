import type { NextConfig } from 'next';

const nextConfig: NextConfig = {
  poweredByHeader: false,
  async redirects() {
    // Alamat lama berakhiran .php (termasuk QR yang sudah tercetak) tetap berfungsi.
    return [
      { source: '/index.php', destination: '/', permanent: true },
      { source: '/:page(tentang|layanan|lacak|syarat|kontak).php', destination: '/:page', permanent: true },
      { source: '/admin/index.php', destination: '/admin', permanent: true },
      { source: '/admin/login.php', destination: '/admin/login', permanent: true },
    ];
  },
  async headers() {
    return [
      {
        source: '/:path*',
        headers: [
          { key: 'X-Content-Type-Options', value: 'nosniff' },
          { key: 'X-Frame-Options', value: 'DENY' },
          { key: 'Referrer-Policy', value: 'strict-origin-when-cross-origin' },
        ],
      },
    ];
  },
};

export default nextConfig;
