import type { Metadata } from 'next';
import Image from 'next/image';
import Link from 'next/link';
import { notFound } from 'next/navigation';
import qrcode from 'qrcode-generator';
import { PrintButton } from '@/components/PrintButton';
import { COMPANY, SITE_PHONES } from '@/lib/config';
import { requireAdmin } from '@/lib/auth';
import { tgl } from '@/lib/format';
import { SERVICES, STT_PATTERN, store, type Shipment } from '@/lib/store';
import { normalizeStt, siteUrl } from '@/lib/stt';

export const metadata: Metadata = { title: 'Cetak STT' };
export const dynamic = 'force-dynamic';

export default async function PrintPage({ params }: { params: Promise<{ stt: string }> }) {
  await requireAdmin();
  const stt = normalizeStt((await params).stt);

  let s: Shipment | null = null;
  if (STT_PATTERN.test(stt)) {
    try {
      s = await store().find(stt);
    } catch (err) {
      console.error('admin print:', (err as Error).message);
    }
  }
  if (!s) notFound();

  // QR berisi alamat lacak publik; dibuat di server, tanpa pustaka di browser.
  const url = `${await siteUrl()}/lacak?resi=${encodeURIComponent(s.stt)}`;
  const qr = qrcode(0, 'M');
  qr.addData(url);
  qr.make();
  const svg = qr.createSvgTag({ scalable: true, cellSize: 4, margin: 16 });

  const first = s.events[0]?.at ?? s.createdAt;
  const weight = s.weightKg !== null ? new Intl.NumberFormat('id-ID', { maximumFractionDigits: 2 }).format(s.weightKg) : null;

  return (
    <div className="label-page">
      <style>{'@page{size:105mm 148mm;margin:0}'}</style>
      <div className="print-bar">
        <Link href={`/admin/resi/${encodeURIComponent(s.stt)}`}>← Kembali</Link>
        <PrintButton />
        <small>Ukuran label A6 (105 × 148 mm). Pada dialog cetak, matikan “Header dan footer”.</small>
      </div>
      <div className="label">
        <div className="label-head">
          <Image src="/img/logo.png" alt={COMPANY} width={360} height={179} priority />
          <span>
            Courier &amp; Air Cargo Services
            <br />
            {SITE_PHONES[0]}
          </span>
        </div>
        <small style={{ marginTop: '4mm' }}>STT / Resi</small>
        <div className="label-stt">{s.stt}</div>
        <div className="label-qr">
          <div data-qr={url} role="img" aria-label="QR lacak kiriman" dangerouslySetInnerHTML={{ __html: svg }} />
          <p>
            <b>Pindai untuk melacak kiriman</b>
            <br />
            atau buka alamat di bawah.
          </p>
        </div>
        <dl>
          <dt>Layanan</dt>
          <dd>{SERVICES[s.service as keyof typeof SERVICES] ?? s.service}</dd>
          <dt>Asal</dt>
          <dd>{s.origin}</dd>
          <dt>Tujuan</dt>
          <dd>{s.destination}</dd>
          <dt>Pengirim</dt>
          <dd>{s.sender || '—'}</dd>
          <dt>Penerima</dt>
          <dd>{s.receiver}</dd>
          {weight && (
            <>
              <dt>Berat</dt>
              <dd>{weight} kg</dd>
            </>
          )}
          <dt>Diterima</dt>
          <dd>{first ? tgl(first) : '—'}</dd>
        </dl>
        <div className="label-foot">Lacak: {url}</div>
      </div>
    </div>
  );
}
