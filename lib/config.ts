export const SITE_NAME = 'Jaya Express';
export const COMPANY = 'PT. Jaya Express';
export const SITE_TAGLINE = 'Courier & Air Cargo Services — pengiriman darat, laut, dan udara';
export const FOUNDED = 2000;
export const SITE_PHONES = ['021-5406181', '021-54395344', '021-5448127'] as const;
export const SITE_EMAIL = 'inquire@jaya-express.com';
export const SITE_ADDRESS = 'Jl. Nirmala Raya No. 37, Cengkareng Barat, Jakarta Barat';
export const BRANCH_ADDRESS = 'Jl. Lautze Raya No. 1';
export const BRANCH_PHONE = '0812 9048 4822';

export const NAV = [
  { href: '/', label: 'Beranda' },
  { href: '/tentang', label: 'Tentang Kami' },
  { href: '/layanan', label: 'Layanan' },
  { href: '/lacak', label: 'Lacak Kiriman' },
  { href: '/syarat', label: 'Syarat & Ketentuan' },
  { href: '/kontak', label: 'Kontak' },
] as const;

export const SERVICE_LIST = [
  {
    key: 'udara',
    icon: '✈️',
    name: 'Udara',
    desc: 'Layanan jasa pengiriman via udara. PT. Jaya Express telah menjadi agen kargo dari Garuda Indonesia, Lion Air, Citilink, dan Sriwijaya Air.',
  },
  {
    key: 'laut',
    icon: '🚢',
    name: 'Laut',
    desc: 'Layanan jasa pengiriman via laut, dengan harga (tarif) yang kompetitif dan terjangkau.',
  },
  {
    key: 'darat',
    icon: '🚛',
    name: 'Darat',
    desc: 'Layanan jasa pengiriman tepat waktu menggunakan transportasi darat yang cepat, aman serta terpercaya.',
  },
] as const;

/** tel: link, mis. 021-5406181 -> tel:+62215406181 */
export function telHref(n: string): string {
  return 'tel:+62' + n.replace(/\D/g, '').replace(/^0+/, '');
}
