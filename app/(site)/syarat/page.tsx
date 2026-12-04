import type { Metadata } from 'next';
import { COMPANY } from '@/lib/config';

export const metadata: Metadata = { title: 'Syarat & Ketentuan' };

export default function SyaratPage() {
  return (
    <section className="section">
      <div className="wrap narrow prose terms">
    <h1>Syarat dan Ketentuan Pengiriman</h1>
    <p>Sejak Anda menyerahkan kiriman untuk dikirim oleh {COMPANY.toUpperCase()}, Anda dianggap menerima dan setuju sepenuhnya terhadap syarat dan ketentuan pengiriman. Syarat dan ketentuan pengiriman sebagai berikut:</p>
    <ol>
      <li>Titipan dianggap sah oleh {COMPANY}, bilamana pengirim sudah menerima Bukti Tanda Terima Asli.</li>
      <li>Dilarang memasukkan ke dalam titipan barang-barang sebagai berikut:
        <ul>
          <li>Uang tunai Rupiah ataupun mata uang asing lainnya, surat-surat berharga (Cek, Bilyet Giro, Saham, dsb).</li>
          <li>Barang-barang yang mudah meledak, beracun, berbahaya atau yang dapat merusak/membahayakan penerbangan (angkutan udara).</li>
          <li>Narkotika, ganja, morfin, atau jenis obat terlarang lainnya.</li>
          <li>Barang cetakan, rekaman dan lainnya yang isinya menyinggung kesusilaan, mengganggu ketertiban dan keamanan.</li>
        </ul>
      </li>
      <li>Isi titipan tidak diperiksa. Isi titipan yang tidak sesuai dengan keterangan yang diberikan merupakan suatu pelanggaran yang dapat dituntut melalui jalur hukum yang berlaku, dan terhadap kiriman yang dicurigai akan diadakan pemeriksaan (uji petik) sesuai peraturan yang berlaku di Indonesia.</li>
      <li>{COMPANY} tidak bertanggung jawab atas hal-hal:
        <ul>
          <li>Semua risiko teknik yang terjadi selama dalam pengangkutan yang menyebabkan barang yang dikirim tidak berfungsi atau berubah fungsinya, baik yang menyangkut mesin atau sejenisnya, maupun barang-barang elektronik.</li>
          <li>Kehilangan kesempatan memperoleh keuntungan akibat dari kehilangan, kerusakan dan keterlambatan penyerahan barang.</li>
          <li>Bila terjadi kesalahan teknik yang mengakibatkan kerugian immaterial.</li>
          <li>Keterlambatan ke kota-kota tujuan yang diakibatkan oleh pengangkutan, jika keadaan angkutan udara/darat/laut faktanya sedang kurang lancar.</li>
          <li>Kerusakan, keterlambatan ataupun kehilangan karena keadaan force majeure, yang tidak terbatas pada huru-hara, bencana alam, perang, pembajakan.</li>
          <li>Kebocoran, kerusakan dan matinya jenis titipan seperti barang cair, pecah belah, cetakan, makanan/buah-buahan, binatang hidup, tumbuh-tumbuhan, dan lain-lain.</li>
          <li>Basahnya suatu barang titipan yang diakibatkan oleh angkutan udara/darat/laut.</li>
          <li>Penahanan dan penyitaan serta pemusnahan terhadap satu jenis titipan oleh instansi pemerintah terkait (Bea Cukai, Karantina, Kepolisian, Kejaksaan, dsb), sebagai akibat hukum dari keberadaan jenis titipan yang bersangkutan.</li>
        </ul>
      </li>
      <li>Sarana angkutan untuk tujuan beberapa kota tertentu dan/atau dalam keadaan terpaksa, maka pengangkut tanpa pemberitahuan terlebih dahulu mempunyai hak untuk menggunakan sarana transportasi laut, sungai, darat untuk melaksanakan pengiriman semua titipan ke tujuan masing-masing.</li>
      <li>Bila terjadi kehilangan titipan, penggantian maksimum USD 100 atau 10 (sepuluh) kali dari biaya pengiriman.</li>
      <li>Titipan setelah diterima pada alamat yang disetujui dan tidak ada keluhan/tuntutan dari penerima, maka titipan dianggap telah diterima dengan baik dan benar, dan tidak lagi menjadi tanggung jawab kami.</li>
      <li>{COMPANY} tidak melayani dan tidak bertanggung jawab atas tuntutan dalam bentuk apapun atas tidak diterimanya suatu titipan setelah 1 (satu) bulan terhitung dari tanggal pengiriman.</li>
      <li>Untuk titipan yang diasuransikan, penggantian kerugian diselesaikan sesuai dengan peraturan Polis Kontrak Asuransi Jasa Titipan. Premi asuransi dibayar oleh pengirim.</li>
      <li>Semua klaim hanya dapat diselesaikan di kantor {COMPANY} dengan dilampiri:
        <ul>
          <li>Berita Acara kehilangan / kekurangan.</li>
          <li>Dokumen-dokumen pendukung lainnya.</li>
        </ul>
      </li>
    </ol>
  </div>
    </section>
  );
}
