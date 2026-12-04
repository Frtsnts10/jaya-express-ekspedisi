import { COMPANY, FOUNDED, SITE_ADDRESS, SITE_EMAIL, SITE_PHONES, SITE_TAGLINE, telHref } from '@/lib/config';

export function SiteFooter() {
  return (
    <footer className="site-footer">
      <div className="wrap footer-row">
        <div>
          <div className="brand light">{COMPANY}</div>
          <p>
            {SITE_TAGLINE} · sejak {FOUNDED}
          </p>
        </div>
        <div>
          <h4>Kantor Pusat</h4>
          <p>{SITE_ADDRESS}</p>
        </div>
        <div>
          <h4>Kontak</h4>
          <p>
            {SITE_PHONES.map((n, i) => (
              <span key={n}>
                {i > 0 && ' · '}
                <a href={telHref(n)}>{n}</a>
              </span>
            ))}
            <br />
            <a href={`mailto:${SITE_EMAIL}`}>{SITE_EMAIL}</a>
          </p>
        </div>
      </div>
      <div className="wrap copy">
        © {new Date().getFullYear()} {COMPANY}. All Rights Reserved. www.jaya-express.com
      </div>
    </footer>
  );
}
