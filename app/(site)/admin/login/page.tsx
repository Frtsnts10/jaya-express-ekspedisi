import type { Metadata } from 'next';
import { redirect } from 'next/navigation';
import { isAdmin } from '@/lib/auth';
import { LoginForm } from './LoginForm';

export const metadata: Metadata = { title: 'Login Admin' };
export const dynamic = 'force-dynamic';

export default async function LoginPage() {
  if (await isAdmin()) redirect('/admin');
  return (
    <div className="fit">
      <section className="section">
        <div className="wrap narrow-sm">
          <h1 className="center">Login Admin</h1>
          <LoginForm />
        </div>
      </section>
    </div>
  );
}
