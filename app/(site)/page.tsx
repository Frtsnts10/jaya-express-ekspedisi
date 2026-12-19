import Image from 'next/image';
import Link from 'next/link';
import { Carousel, type Slide } from '@/components/Carousel';
import { FOUNDED, SERVICE_LIST, SITE_PHONES } from '@/lib/config';

const SLIDES: Slide[] = [
  { src: '/img/slide-1.jpg', alt: 'Jaya Express Courier & Air Cargo Services: melayani kiriman darat, laut, dan udara' },
  { src: '/img/slide-2.jpg', alt: 'Jaya Express: Committed to Services. Jangan lupa, segera hubungi kami' },
  { src: '/img/slide-3.jpg', alt: 'Kami akan memberikan layanan yang terbaik untuk Anda' },
  { src: '/img/slide-4.jpg', alt: 'Jangkauan kota tujuan pengiriman Jaya Express di seluruh Indonesia' },
];

export default function HomePage() {
  const years = new Date().getFullYear() - FOUNDED;
  return (
    <>
      <div className="home-fold">
        <Carousel slides={SLIDES} />

        <section className="hero">
          <div className="wrap hero-grid">
            <div>
              <span className="pill">Sejak {FOUNDED} · Cengkareng, Jakarta Barat</span>
              <h1>
                Pengiriman <em>darat, laut, dan udara.</em>
              </h1>
              <p className="lead">
                Kami hadir untuk memberikan pelayanan serta kemudahan bagi pelanggan dalam jasa pengiriman barang — dengan jaringan agen di berbagai kota dan harga yang kompetitif.
              </p>
              <div className="cta-row">
                <Link className="btn" href="/kontak">
                  Hubungi Kami
                </Link>
                <Link className="btn btn-ghost" href="/lacak">
                  Lacak Kiriman
                </Link>
              </div>
            </div>
            <form className="card track-card" action="/lacak" method="get">
              <h3>Lacak kiriman</h3>
              <label htmlFor="resi">STT / Resi No</label>
              <input id="resi" name="resi" placeholder="Masukkan nomor STT/resi" required />
              <button className="btn block">Lacak</button>
            </form>
          </div>
        </section>
      </div>

      <section className="stats">
        <div className="wrap grid-4">
          <div>
            <b>{years}+ tahun</b>
            <span>berpengalaman sejak {FOUNDED}</span>
          </div>
          <div>
            <b>3 moda</b>
            <span>darat · laut · udara</span>
          </div>
          <div>
            <b>4 maskapai</b>
            <span>agen kargo mitra</span>
          </div>
          <div>
            <b>Door to Door</b>
            <span>diantar sampai tujuan</span>
          </div>
        </div>
      </section>

      <section className="section">
        <div className="wrap">
          <h2>Layanan kami</h2>
          <p className="sub">Pilih moda pengiriman yang sesuai kebutuhan Anda.</p>
          <div className="grid-3">
            {SERVICE_LIST.map((s) => (
              <article className="card service" key={s.key}>
                <div className="ico">{s.icon}</div>
                <h3>{s.name}</h3>
                <p>{s.desc}</p>
              </article>
            ))}
          </div>
        </div>
      </section>

      <section className="section alt">
        <div className="wrap split">
          <Image className="photo" src="/img/door-to-door.jpg" alt="Layanan door to door: paket, kargo udara, dan truk pengiriman" width={1280} height={720} />
          <div className="prose">
            <h2>Door to Door Services</h2>
            <p>
              Kami didukung oleh tenaga profesional yang handal untuk masing-masing bidang. Demi memperluas jangkauan, kami telah menjalin kerja sama dengan beberapa agen serta pengantaran (delivery) di sejumlah daerah, kota, dan kabupaten di Indonesia untuk mendukung kecepatan serta ketepatan waktu penyampaian.
            </p>
            <Link className="btn" href="/tentang">
              Tentang Kami
            </Link>
          </div>
        </div>
      </section>

      <section className="section">
        <div className="wrap cta-band">
          <div>
            <h2>Ingin tahu tarif pengiriman?</h2>
            <p>Hubungi kami di {SITE_PHONES[0]} atau kirim pesan, kami bantu hitung.</p>
          </div>
          <Link className="btn" href="/kontak">
            Hubungi Kami
          </Link>
        </div>
      </section>
    </>
  );
}
