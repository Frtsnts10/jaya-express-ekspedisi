-- Jalankan sekali di Supabase: SQL Editor -> New query -> paste -> Run.

create table if not exists shipments (
  stt          text primary key check (stt ~ '^[A-Z0-9/-]{4,30}$'),
  service      text not null check (service in ('udara', 'laut', 'darat')),
  origin       text not null,
  destination  text not null,
  sender       text not null default '',
  receiver     text not null default '',
  weight_kg    numeric(10, 2),
  created_at   timestamptz not null default now()
);

create table if not exists tracking_events (
  id           bigint generated always as identity primary key,
  stt          text not null references shipments (stt) on delete cascade,
  status       text not null check (status in (
                 'Diterima', 'Transit', 'Tiba di kota tujuan',
                 'Dalam pengantaran', 'Terkirim', 'Bermasalah / Retur')),
  location     text not null default '',
  note         text not null default '',
  occurred_at  timestamptz not null default now()
);

create index if not exists tracking_events_stt_idx on tracking_events (stt, occurred_at);

-- Hanya server (service key) yang boleh baca/tulis. Tanpa policy publik.
alter table shipments enable row level security;
alter table tracking_events enable row level security;
