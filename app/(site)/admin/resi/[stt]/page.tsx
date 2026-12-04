import type { Metadata } from 'next';
import Link from 'next/link';
import { notFound } from 'next/navigation';
import { StatusBadge } from '@/components/StatusBadge';
import { Timeline } from '@/components/Timeline';
import { requireAdmin } from '@/lib/auth';
import { SERVICES, STT_PATTERN, store, type Shipment } from '@/lib/store';
import { normalizeStt } from '@/lib/stt';
import { EventForm } from './EventForm';

export const metadata: Metadata = { title: 'Admin · Detail Resi' };
export const dynamic = 'force-dynamic';

export default async function ShipmentPage({
  params,
  searchParams,
}: {
  params: Promise<{ stt: string }>;
  searchParams: Promise<{ ok?: string | string[] }>;
}) {
  await requireAdmin();
  const stt = normalizeStt((await params).stt);
  const ok = (await searchParams).ok;

  let s: Shipment | null = null;
  let error: string | null = null;
  if (STT_PATTERN.test(stt)) {
    try {
      s = await store().find(stt);
    } catch (err) {
      console.error('admin find:', (err as Error).message);
      error = 'Gagal memuat resi. Periksa pengaturan database.';
    }
  }
  if (!s && !error) notFound();

  const q = encodeURIComponent(stt);
  return (
    <section className="section">
      <div className="wrap">
        <div className="toolbar">
          <Link href="/admin">← Daftar resi</Link>
        </div>
        {ok === 'created' && <div className="alert okay">Resi dibuat dengan status awal “Diterima”.</div>}
        {ok === 'event' && <div className="alert okay">Status ditambahkan.</div>}
        {error && <div className="alert err">{error}</div>}

        {s && (
          <div className="admin-grid">
            <div className="card">
              <div className="track-head">
                <div>
                  <small>STT / Resi</small>
                  <h3>{s.stt}</h3>
                </div>
                <StatusBadge s={s} />
              </div>
              <dl className="meta">
                <div>
                  <dt>Layanan</dt>
                  <dd>{SERVICES[s.service as keyof typeof SERVICES] ?? s.service}</dd>
                </div>
                <div>
                  <dt>Rute</dt>
                  <dd>
                    {s.origin} → {s.destination}
                  </dd>
                </div>
                <div>
                  <dt>Pengirim</dt>
                  <dd>{s.sender || '—'}</dd>
                </div>
                <div>
                  <dt>Penerima</dt>
                  <dd>{s.receiver}</dd>
                </div>
                {s.weightKg !== null && (
                  <div>
                    <dt>Berat</dt>
                    <dd>{s.weightKg} kg</dd>
                  </div>
                )}
              </dl>
              <Timeline events={s.events} />
              <div className="toolbar" style={{ margin: '8px 0 0', justifyContent: 'flex-start' }}>
                <a className="btn btn-sm" href={`/admin/cetak/${q}`} target="_blank" rel="noopener">
                  🖨 Cetak STT + QR
                </a>
                <Link href={`/lacak?resi=${q}`} target="_blank" rel="noopener">
                  Lihat halaman publik ↗
                </Link>
              </div>
            </div>
            <EventForm stt={s.stt} />
          </div>
        )}
      </div>
    </section>
  );
}
