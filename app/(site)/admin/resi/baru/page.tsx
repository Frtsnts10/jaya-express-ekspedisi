import type { Metadata } from 'next';
import Link from 'next/link';
import { requireAdmin } from '@/lib/auth';
import { NewShipmentForm } from './NewShipmentForm';

export const metadata: Metadata = { title: 'Admin · Resi Baru' };
export const dynamic = 'force-dynamic';

export default async function NewShipmentPage() {
  await requireAdmin();
  return (
    <section className="section">
      <div className="wrap">
        <div className="toolbar">
          <Link href="/admin">← Daftar resi</Link>
        </div>
        <h1>Buat resi baru</h1>
        <NewShipmentForm />
      </div>
    </section>
  );
}
