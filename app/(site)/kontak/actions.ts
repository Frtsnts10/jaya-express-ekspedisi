'use server';

export interface ContactState {
  ok: boolean;
  errors: string[];
  values: { name: string; email: string; phone: string; message: string };
}

const text = (fd: FormData, k: string) => String(fd.get(k) ?? '').trim();

export async function sendMessage(_prev: ContactState, fd: FormData): Promise<ContactState> {
  const values = { name: text(fd, 'name'), email: text(fd, 'email'), phone: text(fd, 'phone'), message: text(fd, 'message') };
  const errors: string[] = [];

  if (text(fd, 'website') !== '') errors.push('Terdeteksi spam.'); // honeypot
  if (values.name.length < 2 || values.name.length > 80) errors.push('Nama wajib diisi (2–80 karakter).');
  if (values.email.length > 254 || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(values.email)) errors.push('Email tidak valid.');
  if (!/^[0-9+\-\s]{8,20}$/.test(values.phone)) errors.push('Nomor telepon tidak valid.');
  if (values.message.length < 10 || values.message.length > 2000) errors.push('Pesan minimal 10 karakter.');

  if (errors.length) return { ok: false, errors, values };

  // Belum ada pengiriman email: pesan dicatat di log Vercel. Ganti dengan email/database bila perlu.
  console.log('KONTAK', JSON.stringify({ at: new Date().toISOString(), ...values }));
  return { ok: true, errors: [], values: { name: '', email: '', phone: '', message: '' } };
}
