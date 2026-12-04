import type { Metadata } from 'next';
import Link from 'next/link';
import { StatusBadge } from '@/components/StatusBadge';
import { requireAdmin } from '@/lib/auth';
import { tgl } from '@/lib/format';
import { SERVICES, store, type Shipment } from '@/lib/store';
import { logout } from './actions';

export const metadata: Metadata = { title: 'Admin · Daftar Resi' };
export const dynamic = 'force-dynamic';

export default async function AdminListPage({ searchParams }: { searchParams: Promise<{ q?: string | string[] }> }) {
  await requireAdmin();
  const sp = await searchParams;
  const q = (Array.isArray(sp.q) ? sp.q[0] : sp.q ?? '').trim().slice(0, 80);

  let rows: Shipment[] = [];
  let error: string | null = null;
  try {
    rows = await store().list(q, 50);
  } catch (err) {
    console.error('admin list:', (err as Error).message);
    error = 'Gagal memuat data resi. Periksa pengaturan database.';
  }

  return (
    <section className="section">
      <div className="wrap">
        <h1>Daftar Resi</h1>
        <div className="toolbar">
          <form method="get">
            <input name="q" defaultValue={q} placeholder="Cari STT / pengirim / penerima" />
            <button className="btn btn-sm">Cari</button>
          </form>
          <div style={{ display: 'flex', gap: 8 }}>
            <Link className="btn btn-sm" href="/admin/resi/baru">
              + Buat resi
            </Link>
            <form action={logout}>
              <button className="btn btn-sm btn-ghost" style={{ color: 'var(--navy)', borderColor: 'var(--line)' }}>
                Keluar
              </button>
            </form>
          </div>
        </div>

        {error && <div className="alert err">{error}</div>}

        <div className="table-wrap">
          <table>
            <thead>
              <tr>
                <th>STT</th>
                <th>Layanan</th>
                <th>Rute</th>
                <th>Penerima</th>
                <th>Status</th>
                <th>Update terakhir</th>
              </tr>
            </thead>
            <tbody>
              {rows.map((s) => (
                <tr key={s.stt}>
                  <td>
                    <Link href={`/admin/resi/${encodeURIComponent(s.stt)}`}>{s.stt}</Link>
                  </td>
                  <td>{SERVICES[s.service as keyof typeof SERVICES] ?? s.service}</td>
                  <td>
                    {s.origin} → {s.destination}
                  </td>
                  <td>{s.receiver}</td>
                  <td>
                    <StatusBadge s={s} />
                  </td>
                  <td>{s.lastAt ? tgl(s.lastAt) : '—'}</td>
                </tr>
              ))}
              {rows.length === 0 && !error && (
                <tr>
                  <td colSpan={6}>Belum ada resi{q ? ' yang cocok' : ''}. Klik “Buat resi” untuk memulai.</td>
                </tr>
              )}
            </tbody>
          </table>
        </div>
      </div>
    </section>
  );
}
