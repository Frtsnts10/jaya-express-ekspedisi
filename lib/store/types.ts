export const STATUSES = [
  'Diterima',
  'Transit',
  'Tiba di kota tujuan',
  'Dalam pengantaran',
  'Terkirim',
  'Bermasalah / Retur',
] as const;
export type Status = (typeof STATUSES)[number];

export const SERVICES = { udara: 'Udara', laut: 'Laut', darat: 'Darat' } as const;
export type ServiceKey = keyof typeof SERVICES;

/** Nomor STT: huruf besar, angka, - dan /. */
export const STT_PATTERN = /^[A-Z0-9/-]{4,30}$/;

export interface TrackingEvent {
  at: string;
  status: string;
  location: string;
  note: string;
}

export interface Shipment {
  stt: string;
  service: string;
  origin: string;
  destination: string;
  sender: string;
  receiver: string;
  weightKg: number | null;
  createdAt: string;
  /** Urut dari terlama ke terbaru. */
  events: TrackingEvent[];
  lastStatus: string;
  lastAt: string;
  done: boolean;
}

export interface NewShipment {
  stt: string;
  service: ServiceKey;
  origin: string;
  destination: string;
  sender: string;
  receiver: string;
  weightKg: number | null;
}

export type StoreErrorCode = 'conflict' | 'not_found' | 'unavailable';

export class StoreError extends Error {
  constructor(
    message: string,
    public readonly code: StoreErrorCode,
  ) {
    super(message);
    this.name = 'StoreError';
  }
}

export interface Store {
  find(stt: string): Promise<Shipment | null>;
  create(s: NewShipment): Promise<void>;
  list(q: string, limit: number): Promise<Shipment[]>;
  addEvent(stt: string, e: TrackingEvent): Promise<void>;
}

interface ShipmentRow {
  stt: string;
  service: string;
  origin: string;
  destination: string;
  sender?: string | null;
  receiver?: string | null;
  weight_kg?: number | string | null;
  created_at?: string | null;
}

interface EventRow {
  status: string;
  location?: string | null;
  note?: string | null;
  occurred_at: string;
}

/** Bentuk data seragam untuk semua driver. */
export function shape(row: ShipmentRow, events: EventRow[]): Shipment {
  const sorted = [...events].sort((a, b) => a.occurred_at.localeCompare(b.occurred_at));
  const last = sorted.length ? sorted[sorted.length - 1] : null;
  return {
    stt: row.stt,
    service: row.service,
    origin: row.origin,
    destination: row.destination,
    sender: row.sender ?? '',
    receiver: row.receiver ?? '',
    weightKg: row.weight_kg == null ? null : Number(row.weight_kg),
    createdAt: row.created_at ?? '',
    events: sorted.map((e) => ({
      at: e.occurred_at,
      status: e.status,
      location: e.location ?? '',
      note: e.note ?? '',
    })),
    lastStatus: last ? last.status : '',
    lastAt: last ? last.occurred_at : '',
    done: last !== null && last.status === 'Terkirim',
  };
}

export type { ShipmentRow, EventRow };
