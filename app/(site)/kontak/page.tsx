import type { Metadata } from 'next';
import { BRANCH_ADDRESS, BRANCH_PHONE, SITE_ADDRESS, SITE_EMAIL, SITE_PHONES, telHref } from '@/lib/config';
import { ContactForm } from './ContactForm';

export const metadata: Metadata = { title: 'Kontak' };

export default function KontakPage() {
  return (
    <div className="fit">
      <section className="section">
        <div className="wrap grid-2">
          <div>
            <h1>Hubungi kami</h1>
            <p className="sub">Tim kami siap membantu pertanyaan tarif, pengiriman, dan klaim.</p>
            <p>
              <b>Kantor Pusat</b>
              <br />
              {SITE_ADDRESS}
            </p>
            <p>
              <b>Telepon</b>
              <br />
              {SITE_PHONES.map((n) => (
                <span key={n}>
                  <a href={telHref(n)}>{n}</a>
                  <br />
                </span>
              ))}
            </p>
            <p>
              <b>Email</b>
              <br />
              <a href={`mailto:${SITE_EMAIL}`}>{SITE_EMAIL}</a>
            </p>
            <p>
              <b>Kantor Cabang</b>
              <br />
              {BRANCH_ADDRESS}
              <br />
              <a href={telHref(BRANCH_PHONE)}>{BRANCH_PHONE}</a>
            </p>
          </div>
          <ContactForm />
        </div>
      </section>
    </div>
  );
}
