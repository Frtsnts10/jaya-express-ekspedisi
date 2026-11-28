import type { Metadata, Viewport } from 'next';
import './globals.css';
import { COMPANY, SITE_NAME, SITE_TAGLINE } from '@/lib/config';

export const metadata: Metadata = {
  title: { default: `${SITE_NAME} — ${SITE_TAGLINE}`, template: `%s · ${SITE_NAME}` },
  description: `${COMPANY}. ${SITE_TAGLINE}`,
  icons: { icon: '/img/logo.png' },
};

export const viewport: Viewport = { width: 'device-width', initialScale: 1 };

export default function RootLayout({ children }: { children: React.ReactNode }) {
  return (
    <html lang="id">
      <body>{children}</body>
    </html>
  );
}
