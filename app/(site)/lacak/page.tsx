import type { Metadata } from 'next';
import { StatusBadge } from '@/components/StatusBadge';
import { Timeline } from '@/components/Timeline';
import { SITE_PHONES, telHref } from '@/lib/config';
import { maskName } from '@/lib/format';
import { SERVICES, STT_PATTERN, store, type Shipment } from '@/lib/store';

export const metadata: Metadata = { title: 'Lacak Kiriman' };
export const dynamic = 'force-dynamic';

export default async function LacakPage({ searchParams }: { searchParams: Promise<{ resi?: string | string[] }> }) {
  const sp = await searchParams;
  const raw = Array.isArray(sp.resi) ? sp.resi[0] : sp.resi;
  const resi = (raw ?? '').trim().toUpperCase().slice(0, 60);

  let found: Shipment | null = null;
  let failed = false;
  if (resi && STT_PATTERN.test(resi)) {
    try {
      found = await store().find(resi);
    } catch (err) {
      console.error('lacak:', (err as Error).message);
      failed = true;
    }
  }
  const notFound = resi !== '' && !found && !failed;
  const phone = (
    <a href={telHref(SITE_PHONES[0])}>{SITE_PHONES[0]}</a>
  );

  return (
    <div className="fit">
      <section className="section">
        <div className="wrap narrow">
          <h1 className="center">Lacak Kiriman</h1>
          <form className="card form inline" method="get">
            <input name="resi" defaultValue={resi} placeholder="STT / Resi No" required />
            <button className="btn">Lacak</button>
          </form>

          {notFound && (
            <div className="alert err">
              Nomor <b>{resi}</b> tidak ditemukan. Periksa kembali nomornya, atau hubungi kami di {phone}.
            </div>
          )}
          {failed && <div className="alert err">Layanan pelacakan sedang bermasalah. Coba lagi sebentar atau hubungi kami di {phone}.</div>}

          {found && (
            <div className="card">
              <div className="track-head">
                <div>
                  <small>STT / Resi</small>
                  <h3>{found.stt}</h3>
                </div>
                <StatusBadge s={found} />
              </div>
              <p>
                {SERVICES[found.service as keyof typeof SERVICES] ?? found.service} · {found.origin} → {found.destination}
                {found.receiver !== '' && ` · Penerima: ${maskName(found.receiver)}`}
              </p>
              {found.events.length ? <Timeline events={found.events} /> : <p className="hint">Belum ada pembaruan status.</p>}
            </div>
          )}
        </div>
      </section>
    </div>
  );
}
