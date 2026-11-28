import { fileStore } from './file';
import { supabaseStore } from './supabase';
import type { Store } from './types';

export * from './types';

/** STT acak tanpa karakter yang mudah tertukar (0/O, 1/I). */
export function generateStt(): string {
  const chars = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
  const bytes = crypto.getRandomValues(new Uint8Array(8));
  return 'JEX' + Array.from(bytes, (b) => chars[b % chars.length]).join('');
}

/** STORE=supabase|file. Tanpa STORE: pakai Supabase jika URL dan kuncinya diisi, selain itu file. */
export function store(): Store {
  const mode = process.env.STORE ?? (process.env.SUPABASE_URL && process.env.SUPABASE_SERVICE_KEY ? 'supabase' : 'file');
  return mode === 'supabase' ? supabaseStore : fileStore;
}
