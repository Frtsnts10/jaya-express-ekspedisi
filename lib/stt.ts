import { headers } from 'next/headers';

/** Param dinamis bisa masih ter-encode (mis. %2F untuk "/"). */
export function normalizeStt(param: string): string {
  let s = param;
  try {
    s = decodeURIComponent(s);
  } catch {
    /* biarkan apa adanya */
  }
  return s.trim().toUpperCase();
}

/** URL dasar situs untuk tautan absolut (QR). Prioritas: env SITE_URL, lalu host permintaan. */
export async function siteUrl(): Promise<string> {
  const env = (process.env.SITE_URL ?? '').trim();
  if (env) return env.replace(/\/+$/, '');
  const h = await headers();
  const host = h.get('x-forwarded-host') ?? h.get('host') ?? '';
  if (!/^[A-Za-z0-9.-]+(:\d{1,5})?$/.test(host)) return 'https://jaya-express.com';
  const proto = h.get('x-forwarded-proto') ?? (process.env.NODE_ENV === 'production' ? 'https' : 'http');
  return `${proto === 'http' ? 'http' : 'https'}://${host}`;
}
