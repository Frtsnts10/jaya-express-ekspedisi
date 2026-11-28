'use server';

import { redirect } from 'next/navigation';
import { adminConfigured, endSession, requireAdmin, startSession, verifyLogin } from '@/lib/auth';
import { generateStt, SERVICES, STATUSES, STT_PATTERN, store, StoreError, type ServiceKey } from '@/lib/store';
import { normalizeStt } from '@/lib/stt';

export interface LoginState {
  error: string | null;
}

export interface FormState {
  errors: string[];
  values: Record<string, string>;
}

const text = (fd: FormData, k: string) => String(fd.get(k) ?? '').trim();
const between = (v: string, min: number, max: number) => v.length >= min && v.length <= max;

export async function login(_prev: LoginState, fd: FormData): Promise<LoginState> {
  if (!adminConfigured()) {
    return { error: 'Admin belum dikonfigurasi (ADMIN_USER, ADMIN_PASSWORD_HASH, ADMIN_SECRET minimal 16 karakter).' };
  }
  const ok = await verifyLogin(String(fd.get('user') ?? ''), String(fd.get('pass') ?? ''));
  if (!ok) return { error: 'Username atau password salah.' };
  await startSession();
  redirect('/admin');
}

export async function logout(): Promise<void> {
  await endSession();
  redirect('/admin/login');
}

export async function createShipmentAction(_prev: FormState, fd: FormData): Promise<FormState> {
  await requireAdmin();
  const values = {
    stt: text(fd, 'stt'),
    service: text(fd, 'service') || 'udara',
    origin: text(fd, 'origin'),
    destination: text(fd, 'destination'),
    sender: text(fd, 'sender'),
    receiver: text(fd, 'receiver'),
    weight: text(fd, 'weight'),
  };
  const errors: string[] = [];
  const stt = values.stt === '' ? generateStt() : values.stt.toUpperCase();

  if (!STT_PATTERN.test(stt)) errors.push('Nomor STT 4–30 karakter: huruf, angka, - atau /.');
  if (!(values.service in SERVICES)) errors.push('Layanan tidak valid.');
  if (!between(values.origin, 2, 80)) errors.push('Kota asal wajib diisi (2–80 karakter).');
  if (!between(values.destination, 2, 80)) errors.push('Kota tujuan wajib diisi (2–80 karakter).');
  if (!between(values.receiver, 2, 120)) errors.push('Nama penerima wajib diisi (2–120 karakter).');
  if (!between(values.sender, 0, 120)) errors.push('Nama pengirim maksimal 120 karakter.');
  let weightKg: number | null = null;
  if (values.weight !== '') {
    weightKg = Number(values.weight);
    if (!Number.isFinite(weightKg) || weightKg < 0 || weightKg > 100000) errors.push('Berat tidak valid.');
  }
  if (errors.length) return { errors, values };

  try {
    await store().create({
      stt,
      service: values.service as ServiceKey,
      origin: values.origin,
      destination: values.destination,
      sender: values.sender,
      receiver: values.receiver,
      weightKg,
    });
  } catch (err) {
    if (err instanceof StoreError && err.code === 'conflict') return { errors: ['Nomor STT sudah dipakai.'], values };
    console.error('admin create:', (err as Error).message);
    return { errors: ['Gagal menyimpan resi. Periksa pengaturan database.'], values };
  }
  try {
    await store().addEvent(stt, { status: 'Diterima', location: values.origin, note: '', at: new Date().toISOString() });
  } catch (err) {
    console.error('admin first event:', (err as Error).message);
  }
  redirect(`/admin/resi/${encodeURIComponent(stt)}?ok=created`);
}

export async function addEventAction(_prev: FormState, fd: FormData): Promise<FormState> {
  await requireAdmin();
  const stt = normalizeStt(text(fd, 'stt'));
  const values = { stt, status: text(fd, 'status') || 'Transit', location: text(fd, 'location'), note: text(fd, 'note'), at: text(fd, 'at') };
  const errors: string[] = [];

  let at = new Date();
  if (values.at !== '') {
    // Input datetime-local tanpa zona: dibaca sebagai WIB.
    at = /^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}$/.test(values.at) ? new Date(`${values.at}:00+07:00`) : new Date(NaN);
    if (Number.isNaN(at.getTime())) errors.push('Waktu tidak valid.');
  }
  if (!STT_PATTERN.test(stt)) errors.push('STT tidak valid.');
  if (!(STATUSES as readonly string[]).includes(values.status)) errors.push('Status tidak valid.');
  if (!between(values.location, 2, 80)) errors.push('Lokasi wajib diisi (2–80 karakter).');
  if (!between(values.note, 0, 200)) errors.push('Catatan maksimal 200 karakter.');
  if (errors.length) return { errors, values };

  try {
    await store().addEvent(stt, { status: values.status, location: values.location, note: values.note, at: at.toISOString() });
  } catch (err) {
    const code = err instanceof StoreError ? err.code : 'unavailable';
    if (code !== 'not_found') console.error('admin event:', (err as Error).message);
    return { errors: [code === 'not_found' ? 'STT tidak ditemukan.' : 'Gagal menyimpan status. Periksa pengaturan database.'], values };
  }
  redirect(`/admin/resi/${encodeURIComponent(stt)}?ok=event`);
}
