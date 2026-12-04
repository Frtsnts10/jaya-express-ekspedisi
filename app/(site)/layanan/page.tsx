import type { Metadata } from 'next';
import Link from 'next/link';
import { SERVICE_LIST } from '@/lib/config';

export const metadata: Metadata = { title: 'Layanan' };

export default function LayananPage() {
  return (
    <div className="fit">
      <section className="section">
        <div className="wrap">
          <h1>Layanan</h1>
          <p className="sub">Pengiriman via udara, laut, dan darat.</p>
          <div className="grid-3">
            {SERVICE_LIST.map((s) => (
              <article className="card service" key={s.key}>
                <div className="ico">{s.icon}</div>
                <h3>{s.name}</h3>
                <p>{s.desc}</p>
              </article>
            ))}
          </div>
          <p className="sub" style={{ marginTop: '1.5rem' }}>
            Untuk tarif dan estimasi waktu, silakan{' '}
            <Link href="/kontak">
              <b>hubungi kami</b>
            </Link>
            .
          </p>
        </div>
      </section>
    </div>
  );
}
