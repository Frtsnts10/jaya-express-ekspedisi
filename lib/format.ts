const BULAN = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];

/** "12 Nov 2026, 09:15" dalam WIB, tidak bergantung zona waktu server. */
export function tgl(iso: string): string {
  const t = new Date(iso);
  if (Number.isNaN(t.getTime())) return '';
  const parts = new Intl.DateTimeFormat('en-GB', {
    timeZone: 'Asia/Jakarta',
    day: 'numeric',
    month: 'numeric',
    year: 'numeric',
    hour: '2-digit',
    minute: '2-digit',
    hourCycle: 'h23',
  }).formatToParts(t);
  const g = (type: string) => parts.find((p) => p.type === type)?.value ?? '';
  return `${g('day')} ${BULAN[Number(g('month')) - 1]} ${g('year')}, ${g('hour')}:${g('minute')}`;
}

/** "Budi Santoso" -> "B*** S***": tampilan publik tanpa membuka nama lengkap. */
export function maskName(name: string): string {
  return name
    .split(/\s+/)
    .filter(Boolean)
    .map((w) => Array.from(w)[0] + '***')
    .join(' ');
}
