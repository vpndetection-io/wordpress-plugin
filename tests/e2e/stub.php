<?php

// A stand-in for the VPNDetection API, answering the addresses the e2e scenarios use in the shapes the
// real API answers them, by plan: no key, a free-plan key within its organization's quota (`free-key`), which
// gets the core answer, one past it (`day-spent`), refused with a 429 as the API has refused one since
// 2026-12-04, a paid one past its organization's overage cap (`capped-key`), or any other key as a paid one.
// Every request is appended to /tmp/stub.log, so a scenario can count lookups. Run with `php -S`.

declare(strict_types=1);

$path = (string) parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
$key = trim(preg_replace('/^Bearer\s+/i', '', $_SERVER['HTTP_AUTHORIZATION'] ?? '') ?: ($_SERVER['HTTP_X_API_KEY'] ?? ''));
$agent = isset($_GET['user_agent']) && is_string($_GET['user_agent']) ? $_GET['user_agent'] : '';
file_put_contents('/tmp/stub.log', sprintf("%s %s %s%s\n", $_SERVER['REQUEST_METHOD'] ?? '', $path, $key === '' ? '-' : $key, $agent === '' ? '' : ' ua=' . rawurlencode($agent)), FILE_APPEND);
header('Content-Type: application/json');

function reply(int $status, array $body): never
{
    http_response_code($status);
    echo json_encode($body, JSON_UNESCAPED_SLASHES);
    exit;
}

if ($path === '/oauth/device_authorization') {
    @unlink('/tmp/stub-polls');
    reply(200, [
        'device_code' => 'device-code-1',
        'user_code' => 'WXYZ-1234',
        'verification_uri' => 'http://stub.test/device',
        'verification_uri_complete' => 'http://stub.test/device?user_code=WXYZ-1234',
        'expires_in' => 600,
        'interval' => 1,
    ]);
}
if ($path === '/oauth/token') {
    $polls = (int) @file_get_contents('/tmp/stub-polls') + 1;
    file_put_contents('/tmp/stub-polls', (string) $polls);
    if ($polls < 2) {
        reply(400, ['error' => 'authorization_pending']);
    }
    reply(200, [
        'access_token' => 'access-1',
        'token_type' => 'Bearer',
        'expires_in' => 3600,
        'refresh_token' => 'refresh-1',
        'scope' => 'account.read apikeys.read apikeys.reveal',
        'mslm:apikey_id' => '0ab424cc-7619-4dad-b027-afacdc2cedb0',
        'mslm:apikey' => 'max-key',
    ]);
}
if ($path === '/oauth/revoke') {
    reply(200, []);
}
if ($path === '/api/v1/entitlement') {
    if ($key === '' || $key === 'bad-key') {
        reply(401, ['error' => 'invalid API key']);
    }
    $free = $key === 'free-key' || $key === 'day-spent';
    $dayStart = intdiv(time(), 86400) * 86400;
    reply(200, [
        'org_id' => '85bb51e4-2eb6-4a31-8e4d-02ba8b98fe61',
        'apikey' => ['id' => '0ab424cc-7619-4dad-b027-afacdc2cedb0', 'expires' => null, 'allowed_cidrs' => []],
        'plan' => ['key' => $free ? 'free' : 'max-2026', 'tier' => $free ? 'free' : 'max', 'name' => $free ? 'Free' : 'Max'],
        // A free key's usage is its organization's quota, here reset at the next UTC midnight.
        'usage' => $free
            ? [
                'requests' => $key === 'day-spent' ? 600 : 37,
                'quota' => 600,
                'hard_limit' => null,
                'window_start' => gmdate('Y-m-d\\TH:i:s\\Z', $dayStart),
                'window_end' => gmdate('Y-m-d\\TH:i:s\\Z', $dayStart + 86400),
            ]
            : [
                'requests' => 1240,
                'quota' => 5000000,
                'hard_limit' => null,
                'window_start' => '2026-10-04T07:00:00Z',
                'window_end' => '2026-11-04T07:00:00Z',
            ],
    ]);
}
if ($key === 'spent-key' || $key === 'day-spent') {
    reply(429, ['error' => 'quota exceeded']);
}
if ($key === '' && $path === '/81.2.69.150') {
    reply(429, ['error' => 'lookups without an API key are used up for today']);
}

$ip = ltrim($path, '/');
$location = [
    'continent' => 'EU', 'continent_name' => 'Europe', 'country' => 'DE', 'country_name' => 'Germany',
    'timezone' => 'Europe/Berlin', 'currency_code' => 'EUR', 'currency_name' => 'Euro', 'currency_symbol' => 'EUR',
    'flag_emoji' => '', 'flag_unicode' => 'U+1F1E9 U+1F1EA',
];
$asn = ['asn' => 3320, 'name' => 'Deutsche Telekom AG', 'domain' => 'telekom.de', 'type' => 'isp', 'prefix' => $ip . '/32',
    'country' => 'DE', 'rpki_status' => 'valid'];
$flags = [
    'is_vpn' => false, 'is_hosting' => false, 'is_relay' => false, 'is_tor' => false, 'is_cdn' => false,
    'is_resproxy' => false, 'is_dcproxy' => false, 'is_ispproxy' => false, 'is_mobproxy' => false, 'is_pubproxy' => false,
    'is_carrier' => false, 'is_satellite' => false, 'is_ssh' => false, 'is_smtp' => false, 'is_web' => false,
    'is_dns_resolver' => false, 'is_bittorrent' => false,
];
$details = [
    'vpn' => (object) [], 'hosting' => (object) [], 'relay' => (object) [], 'tor' => (object) [], 'cdn' => (object) [],
    'resproxy' => (object) [], 'dcproxy' => (object) [], 'ispproxy' => (object) [], 'mobproxy' => (object) [], 'pubproxy' => (object) [],
    'carrier' => (object) [], 'satellite' => (object) [], 'ssh' => (object) [], 'smtp' => (object) [], 'web' => [],
    'dns_resolver' => (object) [], 'bittorrent' => (object) [], 'bot' => (object) [],
];
$bot = fn (string $provider, string $name, string $agent, array $categories, string $by): array => [
    'provider' => $provider, 'provider_name' => $name, 'agents' => [$agent], 'categories' => $categories,
    'verified' => true, 'identity' => 'verified', 'verified_by' => $by, 'confidence' => 'high',
    'first_seen' => '2026-11-15', 'last_seen' => '2026-11-22',
];
$class = ['provider' => '', 'confidence' => 'high', 'last_seen' => '2026-10-23'];
// A web server on a port of the address. A VPN's server and a home router both run one, so the VPN visitor and
// the clean one carry it, which puts a list in the answer behind every area.
$web = fn (int $port, string $title): array => [
    'port' => $port, 'tls_ok' => $port === 443, 'session_ok' => true, 'status_code' => 200, 'server' => 'nginx',
    'location' => '', 'title' => $title, 'cert_subject_cn' => '', 'cert_subject_o' => '', 'cert_issuer_dn' => '',
    'cert_browser_trusted' => false, 'tls_version' => $port === 443 ? 'TLSv1.3' : '', 'first_seen' => '2026-10-23',
    'last_seen' => '2026-11-20',
];
$proxy = fn (int $hits): array => [
    'provider' => 'ippeak', 'first_seen' => '2026-08-06', 'last_seen' => '2026-10-16',
    'hits' => $hits, 'hits_days_pct' => 2, 'providers_num' => 1,
];
switch ($ip) {
    case '45.83.91.1':
        $flags['is_vpn'] = $flags['is_hosting'] = $flags['is_web'] = true;
        $details['vpn'] = ['provider' => 'nordvpn', 'last_seen' => '2026-10-24', 'confidence' => 'high'];
        $details['hosting'] = ['provider' => 'm247'] + $class;
        $details['web'] = [$web(80, ''), $web(443, '')];
        $location = ['country' => 'SE', 'country_name' => 'Sweden', 'timezone' => 'Europe/Stockholm'] + $location;
        $asn = ['asn' => 9009, 'name' => 'M247 Europe SRL', 'domain' => 'm247global.com', 'type' => 'hosting', 'prefix' => '45.83.91.0/24',
            'country' => 'RO', 'rpki_status' => 'valid'];
        break;
    case '81.2.69.142':
        $flags['is_web'] = true;
        $details['web'] = [$web(80, 'Router login')];
        break;
    case '185.220.101.1':
        $flags['is_tor'] = $flags['is_hosting'] = true;
        $details['tor'] = $class;
        $details['hosting'] = $class;
        $asn = ['asn' => 60729, 'name' => 'Stiftung Erneuerbare Freiheit', 'domain' => 'zwiebelfreunde.de', 'type' => 'hosting', 'prefix' => '185.220.101.0/24',
            'country' => 'DE', 'rpki_status' => 'valid'];
        break;
    case '5.6.7.8':
        $flags['is_resproxy'] = true;
        $details['resproxy'] = $proxy(2);
        break;
    case '5.6.7.10':
        $flags['is_resproxy'] = $flags['is_carrier'] = true;
        $details['resproxy'] = $proxy(2);
        break;
    case '5.6.7.11':
        // A proxy whose answer says nothing of a carrier.
        $flags['is_resproxy'] = true;
        $details['resproxy'] = $proxy(2);
        unset($flags['is_carrier']);
        break;
    case '5.6.7.12':
        $flags['is_hosting'] = true;
        break;
    case '5.6.7.13':
        // A carrier's proxy with no sightings in the answer, as below the top plan.
        $flags['is_resproxy'] = $flags['is_carrier'] = true;
        unset($details['resproxy']);
        break;
    case '5.6.7.9':
        $flags['is_smtp'] = true;
        $details['smtp'] = [
            'port' => 25, 'banner' => '220 mail.example.net ESMTP', 'session_ok' => true,
            'first_seen' => '2026-11-01', 'last_seen' => '2026-11-20',
        ];
        break;
    case '66.249.66.1':
        $flags['is_hosting'] = true;
        $details['hosting'] = ['provider' => 'gcp'] + $class;
        $details['bot'] = $bot('google', 'Google', 'Googlebot', ['ai_search', 'other', 'search_engine'], 'list');
        $asn = ['asn' => 15169, 'name' => 'Google LLC', 'domain' => 'google.com', 'type' => 'hosting', 'prefix' => '66.249.64.0/19',
            'country' => 'US', 'rpki_status' => 'valid'];
        break;
    case '5.255.253.1':
        // A search engine's crawler outside the plugin's published ranges, which only a paid answer vouches for.
        $details['bot'] = $bot('yandex', 'Yandex', 'YandexBot', ['search_engine'], 'rdns');
        $location = ['country' => 'RU', 'country_name' => 'Russia', 'timezone' => 'Europe/Moscow'] + $location;
        $asn = ['asn' => 208398, 'name' => 'Edge Technology Plus d.o.o. Beograd', 'domain' => 'tele.tech', 'type' => 'isp',
            'prefix' => '5.255.192.0/18', 'country' => 'RS', 'rpki_status' => 'valid'];
        break;
}
if (filter_var($ip, FILTER_VALIDATE_IP) === false) {
    reply(400, ['error' => 'not a valid IP address']);
}
$keyless = [
    'ip' => $ip, 'is_vpn' => $flags['is_vpn'], 'is_relay' => $flags['is_relay'], 'is_tor' => $flags['is_tor'],
    'relay' => $details['relay'], 'tor' => $details['tor'], 'location' => $location,
    'asn' => array_diff_key($asn, ['type' => true]),
    'is_anycast' => false, 'hostname' => 'host-' . str_replace(['.', ':'], '-', $ip) . '.example.net',
];
if ($key === '') {
    reply(200, $keyless);
}
// A free key within its quota gets the core answer, which names no paid signal.
if ($key === 'free-key') {
    reply(200, $keyless + ['cap_reached' => false]);
}
// Every answer carries the core members; a paid one adds the rest, and a verdict
// on the User-Agent sent with it: Googlebot is borne out only on Google's crawler address.
$paid = ['ip' => $ip, 'asn' => $asn, 'is_bot' => in_array($ip, ['66.249.66.1', '5.255.253.1'], true)] + $flags + $details
    + $keyless;
if ($agent !== '') {
    $crawler = str_contains($agent, 'Googlebot') || str_contains($agent, 'GPTBot');
    $paid['user_agent'] = [
        'agent' => $crawler ? (str_contains($agent, 'Googlebot') ? 'Googlebot' : 'GPTBot') : 'Unknown',
        'kind' => $crawler ? 'bot' : 'unknown',
        'verdict' => $crawler ? ($ip === '66.249.66.1' ? 'verified' : 'spoofed') : 'not_bot',
    ];
}
// A paid key past its overage cap gets the basics, which carry no `is_vpn`.
if ($key === 'capped-key') {
    reply(200, array_diff_key($keyless, ['is_vpn' => true]) + ['cap_reached' => true]);
}
reply(200, $paid + ['cap_reached' => false]);
