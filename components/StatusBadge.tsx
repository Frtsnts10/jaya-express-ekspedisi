import type { Shipment } from '@/lib/store';

export function StatusBadge({ s }: { s: Pick<Shipment, 'done' | 'lastStatus'> }) {
  if (s.done) return <span className="badge ok">Terkirim</span>;
  if (s.lastStatus === 'Bermasalah / Retur') return <span className="badge bad">Bermasalah / Retur</span>;
  return <span className="badge go">{s.lastStatus === '' ? 'Belum ada status' : 'Dalam perjalanan'}</span>;
}
