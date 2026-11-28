import { promises as fs } from 'node:fs';
import path from 'node:path';
import { shape, StoreError, type EventRow, type NewShipment, type ShipmentRow, type Store, type TrackingEvent } from './types';

// Driver JSON untuk pengembangan lokal dan tes. Tidak untuk produksi (disk Vercel read-only).

interface Db {
  shipments: Record<string, ShipmentRow>;
  events: (EventRow & { stt: string })[];
}

const file = () => process.env.STORE_FILE ?? path.join(/*turbopackIgnore: true*/ process.cwd(), 'storage', 'store.json');

async function load(): Promise<Db> {
  try {
    const d = JSON.parse(await fs.readFile(/*turbopackIgnore: true*/ file(), 'utf8')) as Partial<Db>;
    return { shipments: d.shipments ?? {}, events: d.events ?? [] };
  } catch {
    return { shipments: {}, events: [] };
  }
}

async function save(db: Db): Promise<void> {
  try {
    await fs.mkdir(/*turbopackIgnore: true*/ path.dirname(file()), { recursive: true });
    await fs.writeFile(/*turbopackIgnore: true*/ file(), JSON.stringify(db, null, 2), 'utf8');
  } catch {
    throw new StoreError('Tidak bisa menulis data (disk read-only). Set SUPABASE_URL dan SUPABASE_SERVICE_KEY.', 'unavailable');
  }
}

const eventsOf = (db: Db, stt: string) => db.events.filter((e) => e.stt === stt);

export const fileStore: Store = {
  async find(stt) {
    const db = await load();
    const row = db.shipments[stt];
    return row ? shape(row, eventsOf(db, stt)) : null;
  },

  async create(s: NewShipment) {
    const db = await load();
    if (db.shipments[s.stt]) throw new StoreError('STT sudah ada', 'conflict');
    db.shipments[s.stt] = {
      stt: s.stt,
      service: s.service,
      origin: s.origin,
      destination: s.destination,
      sender: s.sender,
      receiver: s.receiver,
      weight_kg: s.weightKg,
      created_at: new Date().toISOString(),
    };
    await save(db);
  },

  async list(q, limit) {
    const db = await load();
    const needle = q.trim().toLowerCase();
    return Object.values(db.shipments)
      .reverse()
      .filter((r) => !needle || `${r.stt} ${r.receiver ?? ''} ${r.sender ?? ''}`.toLowerCase().includes(needle))
      .slice(0, limit)
      .map((r) => shape(r, eventsOf(db, r.stt)));
  },

  async addEvent(stt, e: TrackingEvent) {
    const db = await load();
    if (!db.shipments[stt]) throw new StoreError('STT tidak ditemukan', 'not_found');
    db.events.push({ stt, status: e.status, location: e.location, note: e.note, occurred_at: e.at });
    await save(db);
  },
};
