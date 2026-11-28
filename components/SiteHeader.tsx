'use client';

import Image from 'next/image';
import Link from 'next/link';
import { usePathname } from 'next/navigation';
import { useState } from 'react';
import { COMPANY, NAV } from '@/lib/config';

export function SiteHeader() {
  const pathname = usePathname();
  const [open, setOpen] = useState(false);
  return (
    <header className="site-header">
      <div className="wrap bar">
        <Link className="brand" href="/" onClick={() => setOpen(false)}>
          <Image src="/img/logo.png" alt={COMPANY} width={360} height={179} priority />
        </Link>
        <button className="burger" type="button" aria-label="Menu" aria-expanded={open} onClick={() => setOpen((v) => !v)}>
          ☰
        </button>
        <nav className={open ? 'nav open' : 'nav'}>
          {NAV.map((n) => (
            <Link
              key={n.href}
              href={n.href}
              className={pathname === n.href ? 'active' : undefined}
              aria-current={pathname === n.href ? 'page' : undefined}
              onClick={() => setOpen(false)}
            >
              {n.label}
            </Link>
          ))}
          <Link className="btn btn-sm" href="/kontak" onClick={() => setOpen(false)}>
            Hubungi Kami
          </Link>
        </nav>
      </div>
    </header>
  );
}
