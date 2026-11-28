<?php
declare(strict_types=1);

// Penyimpanan data resi. Driver dipilih lewat env STORE:
//   supabase : produksi (REST ke Supabase, butuh SUPABASE_URL + SUPABASE_SERVICE_KEY)
//   file     : lokal/tes (JSON di storage/store.json atau env STORE_FILE)

const STATUSES = ['Diterima', 'Transit', 'Tiba di kota tujuan', 'Dalam pengantaran', 'Terkirim', 'Bermasalah / Retur'];
const SERVICES = ['udara' => 'Udara', 'laut' => 'Laut', 'darat' => 'Darat'];
const STT_PATTERN = '/^[A-Z0-9\-\/]{4,30}$/';

function store_driver(): string
{
    return getenv('STORE') ?: 'file';
}

function stt_generate(): string
{
    $chars = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
    $s = '';
    for ($i = 0; $i < 8; $i++) {
        $s .= $chars[random_int(0, strlen($chars) - 1)];
    }
    return 'JEX' . $s;
}

/** Bentuk data seragam untuk semua driver. $events boleh tidak berurutan. */
function shipment_shape(array $row, array $events): array
{
    usort($events, fn($a, $b) => strcmp((string)$a['occurred_at'], (string)$b['occurred_at']));
    $last = $events ? end($events) : null;
    return [
        'stt'         => (string)$row['stt'],
        'service'     => (string)$row['service'],
        'origin'      => (string)$row['origin'],
        'destination' => (string)$row['destination'],
        'sender'      => (string)($row['sender'] ?? ''),
        'receiver'    => (string)($row['receiver'] ?? ''),
        'weight_kg'   => isset($row['weight_kg']) ? (float)$row['weight_kg'] : null,
        'created_at'  => (string)($row['created_at'] ?? ''),
        'events'      => array_map(fn($e) => [
            'at'       => (string)$e['occurred_at'],
            'status'   => (string)$e['status'],
            'location' => (string)($e['location'] ?? ''),
            'note'     => (string)($e['note'] ?? ''),
        ], $events),
        'last_status' => $last ? (string)$last['status'] : '',
        'last_at'     => $last ? (string)$last['occurred_at'] : '',
        'done'        => $last !== null && $last['status'] === 'Terkirim',
    ];
}

// ---------- API publik ----------

function shipment_find(string $stt): ?array
{
    return store_driver() === 'supabase' ? sb_find($stt) : file_find($stt);
}

/** Lempar RuntimeException (code 409) bila STT sudah ada. */
function shipment_create(array $d): void
{
    store_driver() === 'supabase' ? sb_create($d) : file_create($d);
}

function shipment_list(string $q = '', int $limit = 50): array
{
    return store_driver() === 'supabase' ? sb_list($q, $limit) : file_list($q, $limit);
}

function event_add(string $stt, string $status, string $location, string $note, string $at): void
{
    store_driver() === 'supabase' ? sb_event($stt, $status, $location, $note, $at) : file_event($stt, $status, $location, $note, $at);
}

// ---------- Driver Supabase (REST/PostgREST lewat cURL) ----------

function sb_request(string $method, string $path, ?array $body = null): array
{
    $base = rtrim((string)getenv('SUPABASE_URL'), '/');
    $key = (string)getenv('SUPABASE_SERVICE_KEY');
    if ($base === '' || $key === '') {
        throw new RuntimeException('Supabase belum dikonfigurasi');
    }
    $headers = ['apikey: ' . $key, 'Content-Type: application/json', 'Prefer: return=representation'];
    if (str_starts_with($key, 'eyJ')) {
        // Kunci lama (service_role) berupa JWT: kirim juga sebagai Bearer.
        // Kunci baru (sb_secret_...) bukan JWT dan hanya boleh lewat header apikey.
        $headers[] = 'Authorization: Bearer ' . $key;
    }
    $ch = curl_init($base . '/rest/v1/' . $path);
    curl_setopt_array($ch, [
        CURLOPT_CUSTOMREQUEST  => $method,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT        => 8,
        CURLOPT_HTTPHEADER     => $headers,
    ]);
    if ($body !== null) {
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($body, JSON_UNESCAPED_UNICODE));
    }
    $res = curl_exec($ch);
    $code = (int)curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
    $err = curl_error($ch);
    curl_close($ch);
    if ($res === false) {
        throw new RuntimeException('Supabase tidak terjangkau: ' . $err);
    }
    if ($code >= 400) {
        throw new RuntimeException('Supabase HTTP ' . $code . ': ' . substr((string)$res, 0, 200), $code);
    }
    $data = json_decode((string)$res, true);
    return is_array($data) ? $data : [];
}

function sb_find(string $stt): ?array
{
    $rows = sb_request('GET', 'shipments?select=*,tracking_events(*)&stt=eq.' . rawurlencode($stt) . '&limit=1');
    if (!$rows) {
        return null;
    }
    $row = $rows[0];
    return shipment_shape($row, $row['tracking_events'] ?? []);
}

function sb_create(array $d): void
{
    sb_request('POST', 'shipments', $d);
}

function sb_list(string $q, int $limit): array
{
    $path = 'shipments?select=*,tracking_events(status,occurred_at)&order=created_at.desc&limit=' . $limit;
    $q = trim(preg_replace('/[^\p{L}\p{N} \-\/]/u', '', $q));
    if ($q !== '') {
        $like = '*' . str_replace(' ', '%20', $q) . '*';
        $path .= '&or=(stt.ilike.' . $like . ',receiver.ilike.' . $like . ',sender.ilike.' . $like . ')';
    }
    return array_map(fn($r) => shipment_shape($r, $r['tracking_events'] ?? []), sb_request('GET', $path));
}

function sb_event(string $stt, string $status, string $location, string $note, string $at): void
{
    sb_request('POST', 'tracking_events', [
        'stt' => $stt, 'status' => $status, 'location' => $location, 'note' => $note, 'occurred_at' => $at,
    ]);
}

// ---------- Driver file (lokal/tes) ----------

function file_path(): string
{
    return getenv('STORE_FILE') ?: __DIR__ . '/../storage/store.json';
}

function file_load(): array
{
    $raw = @file_get_contents(file_path());
    $d = $raw ? json_decode($raw, true) : null;
    return is_array($d) ? $d + ['shipments' => [], 'events' => []] : ['shipments' => [], 'events' => []];
}

function file_save(array $d): void
{
    if (@file_put_contents(file_path(), json_encode($d, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT), LOCK_EX) === false) {
        throw new RuntimeException('Tidak bisa menulis data (disk read-only). Set STORE=supabase.');
    }
}

function file_find(string $stt): ?array
{
    $d = file_load();
    if (!isset($d['shipments'][$stt])) {
        return null;
    }
    return shipment_shape($d['shipments'][$stt], array_values(array_filter($d['events'], fn($e) => $e['stt'] === $stt)));
}

function file_create(array $d): void
{
    $db = file_load();
    if (isset($db['shipments'][$d['stt']])) {
        throw new RuntimeException('STT sudah ada', 409);
    }
    $d['created_at'] = date('c');
    $db['shipments'][$d['stt']] = $d;
    file_save($db);
}

function file_list(string $q, int $limit): array
{
    $db = file_load();
    $out = [];
    foreach (array_reverse($db['shipments']) as $row) {
        if ($q !== '' && stripos($row['stt'] . ' ' . $row['receiver'] . ' ' . $row['sender'], $q) === false) {
            continue;
        }
        $out[] = shipment_shape($row, array_values(array_filter($db['events'], fn($e) => $e['stt'] === $row['stt'])));
        if (count($out) >= $limit) {
            break;
        }
    }
    return $out;
}

function file_event(string $stt, string $status, string $location, string $note, string $at): void
{
    $db = file_load();
    if (!isset($db['shipments'][$stt])) {
        throw new RuntimeException('STT tidak ditemukan', 404);
    }
    $db['events'][] = ['stt' => $stt, 'status' => $status, 'location' => $location, 'note' => $note, 'occurred_at' => $at];
    file_save($db);
}
