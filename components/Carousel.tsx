'use client';

import Image from 'next/image';
import { useCallback, useEffect, useRef, useState } from 'react';

export interface Slide {
  src: string;
  alt: string;
}

export function Carousel({ slides }: { slides: Slide[] }) {
  const [i, setI] = useState(0);
  const [paused, setPaused] = useState(false);
  const startX = useRef<number | null>(null);
  const n = slides.length;

  const go = useCallback((k: number) => setI(((k % n) + n) % n), [n]);

  useEffect(() => {
    if (paused || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
    const t = setInterval(() => setI((v) => (v + 1) % n), 5000);
    return () => clearInterval(t);
  }, [paused, n, i]);

  useEffect(() => {
    const onVis = () => setPaused(document.hidden);
    document.addEventListener('visibilitychange', onVis);
    return () => document.removeEventListener('visibilitychange', onVis);
  }, []);

  return (
    <section
      className="carousel"
      aria-roledescription="carousel"
      aria-label="Jaya Express"
      onMouseEnter={() => setPaused(true)}
      onMouseLeave={() => setPaused(false)}
      onFocus={() => setPaused(true)}
      onBlur={() => setPaused(false)}
      onTouchStart={(e) => {
        startX.current = e.touches[0].clientX;
      }}
      onTouchEnd={(e) => {
        if (startX.current === null) return;
        const dx = e.changedTouches[0].clientX - startX.current;
        startX.current = null;
        if (Math.abs(dx) > 40) go(i + (dx < 0 ? 1 : -1));
      }}
    >
      <div className="slides">
        {slides.map((s, k) => (
          <div
            key={s.src}
            className={k === i ? 'slide active' : 'slide'}
            role="group"
            aria-roledescription="slide"
            aria-label={`${k + 1} dari ${n}`}
            aria-hidden={k === i ? undefined : true}
          >
            <div className="slide-bg" style={{ backgroundImage: `url('${s.src}')` }} aria-hidden="true" />
            <div className="slide-img">
              <Image src={s.src} alt={s.alt} fill sizes="100vw" priority={k === 0} style={{ objectFit: 'contain' }} />
            </div>
          </div>
        ))}
      </div>
      <button className="c-arrow prev" type="button" aria-label="Slide sebelumnya" onClick={() => go(i - 1)}>
        ‹
      </button>
      <button className="c-arrow next" type="button" aria-label="Slide berikutnya" onClick={() => go(i + 1)}>
        ›
      </button>
      <div className="c-dots">
        {slides.map((s, k) => (
          <button key={s.src} type="button" aria-label={`Ke slide ${k + 1}`} className={k === i ? 'active' : undefined} onClick={() => go(k)} />
        ))}
      </div>
    </section>
  );
}
