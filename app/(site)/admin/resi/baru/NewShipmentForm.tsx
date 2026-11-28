'use client';

import { useActionState } from 'react';
import { SERVICES } from '@/lib/store/types';
import { createShipmentAction, type FormState } from '../../actions';

const initial: FormState = { errors: [], values: { service: 'udara' } };

export function NewShipmentForm() {
  const [state, action, pending] = useActionState(createShipmentAction, initial);
  const v = state.values;
  return (
    <>
      {state.errors.map((er) => (
        <div className="alert err" key={er}>
          {er}
        </div>
      ))}
      <form className="card form narrow" action={action}>
        <label>
          Nomor STT <small>(kosongkan untuk dibuat otomatis)</small>
          <input name="stt" defaultValue={v.stt ?? ''} placeholder="mis. JEXK7Q2M9PXA" />
        </label>
        <label>
          Layanan
          <select name="service" defaultValue={v.service ?? 'udara'}>
            {Object.entries(SERVICES).map(([k, label]) => (
              <option key={k} value={k}>
                {label}
              </option>
            ))}
          </select>
        </label>
        <div className="row">
          <label>
            Kota asal
            <input name="origin" defaultValue={v.origin ?? ''} required />
          </label>
          <label>
            Kota tujuan
            <input name="destination" defaultValue={v.destination ?? ''} required />
          </label>
        </div>
        <div className="row">
          <label>
            Pengirim
            <input name="sender" defaultValue={v.sender ?? ''} />
          </label>
          <label>
            Penerima
            <input name="receiver" defaultValue={v.receiver ?? ''} required />
          </label>
        </div>
        <label>
          Berat (kg) <small>(opsional)</small>
          <input name="weight" type="number" step="0.01" min="0" defaultValue={v.weight ?? ''} />
        </label>
        <button className="btn block" disabled={pending}>
          {pending ? 'Menyimpan…' : 'Simpan resi'}
        </button>
      </form>
    </>
  );
}
