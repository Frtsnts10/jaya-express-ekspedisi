'use client';

import { useActionState } from 'react';
import { sendMessage, type ContactState } from './actions';

const initial: ContactState = { ok: false, errors: [], values: { name: '', email: '', phone: '', message: '' } };

export function ContactForm() {
  const [state, action, pending] = useActionState(sendMessage, initial);
  return (
    <div>
      {state.ok && <div className="alert okay">Terima kasih! Pesan Anda sudah kami terima.</div>}
      {state.errors.map((er) => (
        <div className="alert err" key={er}>
          {er}
        </div>
      ))}
      <form className="card form" action={action}>
        <input type="text" name="website" className="hp" tabIndex={-1} autoComplete="off" aria-hidden="true" />
        <div className="row">
          <label>
            Nama
            <input name="name" defaultValue={state.values.name} required />
          </label>
          <label>
            Telepon
            <input name="phone" defaultValue={state.values.phone} required />
          </label>
        </div>
        <label>
          Email
          <input name="email" type="email" defaultValue={state.values.email} required />
        </label>
        <label>
          Pesan
          <textarea name="message" rows={4} defaultValue={state.values.message} required />
        </label>
        <button className="btn block" disabled={pending}>
          {pending ? 'Mengirim…' : 'Kirim pesan'}
        </button>
      </form>
    </div>
  );
}
