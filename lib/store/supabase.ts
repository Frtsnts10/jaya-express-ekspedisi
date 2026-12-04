import { shape, StoreError, type EventRow, type NewShipment, type ShipmentRow, type Store, type TrackingEvent } from './types';

/**
 * Driver Supabase lewat REST (PostgREST), tanpa pustaka tambahan.
 * Kunci lama (service_role) berupa JWT dan dikirim juga sebagai Bearer.
 * Kunci baru (sb_secret_...) bukan JWT: hanya header apikey.
 */
async function sb<T>(method: string, path: string, body?: unknown): Promise<T> {
  const base = (process.env.SUPABASE_URL ?? '').replace(/\/+$/, '');
  const key = process.env.SUPABASE_SERVICE_KEY ?? '';
  if (!base || !key) throw new StoreError('Supabase belum dikonfigurasi', 'unavailable');

  const headers: Record<string, string> = {
    apikey: key,
    'Content-Type': 'application/json',
    Prefer: 'return=representation',
  };
  if (key.startsWith('eyJ')) headers.Authorization = `Bearer ${key}`;

  let res: Response;
  try {
    res = await fetch(`${base}/rest/v1/${path}`, {
      method,
      headers,
      body: body === undefined ? undefined : JSON.stringify(body),
      cache: 'no-store',
      signal: AbortSignal.timeout(8000),
    });
  } catch (err) {
    throw new StoreError(`Supabase tidak terjangkau: ${(err as Error).message}`, 'unavailable');
  }
  if (!res.ok) {
    const text = (await res.text()).slice(0, 200);
    // 409 = pelanggaran unique (STT sudah ada) atau foreign key (STT tidak ada).
    if (res.status === 409) {
      throw new StoreError(`Supabase HTTP 409: ${text}`, text.includes('23503') ? 'not_found' : 'conflict');
    }
    throw new StoreError(`Supabase HTTP ${res.status}: ${text}`, 'unavailable');
  }
  const text = await res.text();
  return (text ? JSON.parse(text) : []) as T;
}

type Joined = ShipmentRow & { tracking_events?: EventRow[] };

export const supabaseStore: Store = {
  async find(stt) {
    const rows = await sb<Joined[]>('GET', `shipments?select=*,tracking_events(*)&stt=eq.${encodeURIComponent(stt)}&limit=1`);
    return rows.length ? shape(rows[0], rows[0].tracking_events ?? []) : null;
  },

  async create(s: NewShipment) {
    await sb('POST', 'shipments', {
      stt: s.stt,
      service: s.service,
      origin: s.origin,
      destination: s.destination,
      sender: s.sender,
      receiver: s.receiver,
      weight_kg: s.weightKg,
    });
  },

  async list(q, limit) {
    let path = `shipments?select=*,tracking_events(status,occurred_at)&order=created_at.desc&limit=${limit}`;
    const clean = q.replace(/[^\p{L}\p{N} \-/]/gu, '').trim();
    if (clean) {
      const like = `*${clean.replace(/ /g, '%20')}*`;
      path += `&or=(stt.ilike.${like},receiver.ilike.${like},sender.ilike.${like})`;
    }
    const rows = await sb<Joined[]>('GET', path);
    return rows.map((r) => shape(r, r.tracking_events ?? []));
  },

  async addEvent(stt, e: TrackingEvent) {
    await sb('POST', 'tracking_events', {
      stt,
      status: e.status,
      location: e.location,
      note: e.note,
      occurred_at: e.at,
    });
  },
};
