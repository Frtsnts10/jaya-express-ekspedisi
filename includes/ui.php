<?php
declare(strict_types=1);

const BULAN = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];

/** Format waktu ISO ke "12 Nov 2026, 09:15" (WIB). */
function tgl(string $iso): string
{
    $t = strtotime($iso);
    return $t ? date('j', $t) . ' ' . BULAN[(int)date('n', $t) - 1] . ' ' . date('Y, H:i', $t) : '';
}

function status_badge(array $s): string
{
    if ($s['done']) {
        return '<span class="badge ok">Terkirim</span>';
    }
    if ($s['last_status'] === 'Bermasalah / Retur') {
        return '<span class="badge bad">Bermasalah / Retur</span>';
    }
    return '<span class="badge go">' . ($s['last_status'] === '' ? 'Belum ada status' : 'Dalam perjalanan') . '</span>';
}

/** Timeline terbaru di atas. */
function render_timeline(array $events): void
{
    echo '<ul class="timeline">';
    foreach (array_reverse($events) as $i => $ev) {
        echo '<li class="' . ($i === 0 ? 'now' : '') . '"><time>' . e(tgl($ev['at'])) . '</time><b>' . e($ev['status']) . '</b>';
        $meta = trim($ev['location'] . ($ev['note'] !== '' ? ' · ' . $ev['note'] : ''), ' ·');
        if ($meta !== '') {
            echo '<span>' . e($meta) . '</span>';
        }
        echo '</li>';
    }
    echo '</ul>';
}
