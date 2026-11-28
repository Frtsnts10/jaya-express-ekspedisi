import { tgl } from '@/lib/format';
import type { TrackingEvent } from '@/lib/store';

/** Terbaru di atas. */
export function Timeline({ events }: { events: TrackingEvent[] }) {
  const items = [...events].reverse();
  return (
    <ul className="timeline">
      {items.map((ev, i) => {
        const meta = [ev.location, ev.note].filter(Boolean).join(' · ');
        return (
          <li key={`${ev.at}-${i}`} className={i === 0 ? 'now' : ''}>
            <time>{tgl(ev.at)}</time>
            <b>{ev.status}</b>
            {meta && <span>{meta}</span>}
          </li>
        );
      })}
    </ul>
  );
}
