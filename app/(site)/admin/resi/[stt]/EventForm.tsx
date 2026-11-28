'use client';

import { useActionState } from 'react';
import { STATUSES } from '@/lib/store/types';
import { addEventAction, type FormState } from '../../actions';

export function EventForm({ stt }: { stt: string }) {
  const initial: FormState = { errors: [], values: { status: 'Transit' } };
  const [state, action, pending] = useActionState(addEventAction, initial);
  const v = state.values;
  return (
    <form className="card form" action={action}>
      <h3 style={{ marginTop: 0 }}>Tambah status</h3>
      {state.errors.map((er) => (
        <div className="alert err" key={er}>
          {er}
        </div>
      ))}
      <input type="hidden" name="stt" value={stt} />
      <label>
        Status
        <select name="status" defaultValue={v.status ?? 'Transit'}>
          {STATUSES.map((s) => (
            <option key={s}>{s}</option>
          ))}
        </select>
      </label>
      <label>
        Lokasi
        <input name="location" defaultValue={v.location ?? ''} placeholder="mis. Hub Cengkareng" required />
      </label>
      <label>
        Catatan <small>(opsional)</small>
        <input name="note" defaultValue={v.note ?? ''} />
      </label>
      <label>
        Waktu <small>(WIB, kosong = sekarang)</small>
        <input name="at" type="datetime-local" defaultValue={v.at ?? ''} />
      </label>
      <button className="btn block" disabled={pending}>
        {pending ? 'Menyimpan…' : 'Simpan status'}
      </button>
    </form>
  );
}
