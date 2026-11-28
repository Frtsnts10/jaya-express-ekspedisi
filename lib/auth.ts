import { createHash, timingSafeEqual } from 'node:crypto';
import bcrypt from 'bcryptjs';
import { jwtVerify, SignJWT } from 'jose';
import { cookies } from 'next/headers';
import { redirect } from 'next/navigation';

// Login admin satu akun. Sesi = JWT (HS256) di cookie HttpOnly, 8 jam.
// Env: ADMIN_USER, ADMIN_PASSWORD_HASH (bcrypt), ADMIN_SECRET.

const COOKIE = 'je_admin';
const TTL_SECONDS = 8 * 60 * 60;

export function adminConfigured(): boolean {
  return Boolean(process.env.ADMIN_USER && process.env.ADMIN_PASSWORD_HASH && (process.env.ADMIN_SECRET ?? '').length >= 16);
}

const sha = (s: string) => createHash('sha256').update(s).digest();
const key = () => new TextEncoder().encode(process.env.ADMIN_SECRET ?? '');
/** Mengikat sesi ke hash password: mengganti password mengakhiri semua sesi lama. */
const pwTag = () => sha(process.env.ADMIN_PASSWORD_HASH ?? '').toString('hex').slice(0, 16);

export async function verifyLogin(user: string, pass: string): Promise<boolean> {
  if (!adminConfigured()) return false;
  // Kedua pemeriksaan selalu dijalankan agar waktu respons tidak membocorkan username.
  const userOk = timingSafeEqual(sha(user), sha(process.env.ADMIN_USER ?? ''));
  let passOk = false;
  try {
    passOk = await bcrypt.compare(pass, process.env.ADMIN_PASSWORD_HASH ?? '');
  } catch {
    passOk = false;
  }
  if (userOk && passOk) return true;
  await new Promise((r) => setTimeout(r, 300 + Math.random() * 300));
  return false;
}

export async function startSession(): Promise<void> {
  const token = await new SignJWT({ role: 'admin', pw: pwTag() })
    .setProtectedHeader({ alg: 'HS256' })
    .setIssuedAt()
    .setExpirationTime(`${TTL_SECONDS}s`)
    .sign(key());
  (await cookies()).set(COOKIE, token, {
    httpOnly: true,
    secure: process.env.NODE_ENV === 'production',
    sameSite: 'lax',
    path: '/',
    maxAge: TTL_SECONDS,
  });
}

export async function endSession(): Promise<void> {
  (await cookies()).delete(COOKIE);
}

export async function isAdmin(): Promise<boolean> {
  if (!adminConfigured()) return false; // gagal tertutup bila belum dikonfigurasi
  const token = (await cookies()).get(COOKIE)?.value;
  if (!token) return false;
  try {
    const { payload } = await jwtVerify(token, key(), { algorithms: ['HS256'] });
    return payload.role === 'admin' && payload.pw === pwTag();
  } catch {
    return false;
  }
}

/** Panggil di setiap halaman admin dan setiap Server Action admin (action adalah endpoint publik). */
export async function requireAdmin(): Promise<void> {
  if (!(await isAdmin())) redirect('/admin/login');
}
