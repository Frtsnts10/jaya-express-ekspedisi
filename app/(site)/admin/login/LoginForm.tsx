'use client';

import { useActionState } from 'react';
import { login, type LoginState } from '../actions';

const initial: LoginState = { error: null };

export function LoginForm() {
  const [state, action, pending] = useActionState(login, initial);
  return (
    <>
      {state.error && <div className="alert err">{state.error}</div>}
      <form className="card form" action={action}>
        <label>
          Username
          <input name="user" autoComplete="username" required autoFocus />
        </label>
        <label>
          Password
          <input name="pass" type="password" autoComplete="current-password" required />
        </label>
        <button className="btn block" disabled={pending}>
          {pending ? 'Memeriksa…' : 'Masuk'}
        </button>
      </form>
    </>
  );
}
