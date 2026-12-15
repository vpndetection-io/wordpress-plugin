<?php

declare(strict_types=1);

namespace VPNDetection\WordPress;

use VPNDetection\WordPress\Vendor\VPNDetection\Result;

defined('ABSPATH') || exit;

/**
 * What the plugin can block on, in the order the settings show it.
 *
 * Each signal is one member of a lookup answer. Which plans answer it is the API's to say: a key on the
 * free plan gets `is_vpn`, Tor, relays and the location, and one on a paid plan every flag and the
 * detail behind it, a proxy's sightings included. Since 2026-12-04 a key past its organization's quota
 * or overage cap is refused, which the SDK raises as `quota_exceeded`: a failed lookup.
 *
 * An ISP proxy is a signal of its own beside the datacenter proxy, off by default: it runs in a
 * datacenter on space an internet provider registers, so a site may well judge it more softly.
 *
 * Of the services an address runs, only a mail server is a signal: home and mobile lines cannot run
 * one, while routers and home servers answer SSH, web and DNS. Carrier, satellite, BitTorrent and
 * anycast are no signals either: the first three are how ordinary people connect, and anycast is a
 * route, whose visitors the relay and hosting signals already judge.
 */
final class Signals
{
    public const NEEDS_NOTHING = 'none';
    public const NEEDS_PAID = 'paid';

    /** @var array<string, array{member: string, detail: string, needs: string}> */
    public const ALL = [
        'vpn' => ['member' => 'isVpn', 'detail' => 'vpn', 'needs' => self::NEEDS_NOTHING],
        'tor' => ['member' => 'isTor', 'detail' => 'tor', 'needs' => self::NEEDS_NOTHING],
        'pubproxy' => ['member' => 'isPubproxy', 'detail' => 'pubproxy', 'needs' => self::NEEDS_PAID],
        'resproxy' => ['member' => 'isResproxy', 'detail' => 'resproxy', 'needs' => self::NEEDS_PAID],
        'mobproxy' => ['member' => 'isMobproxy', 'detail' => 'mobproxy', 'needs' => self::NEEDS_PAID],
        'dcproxy' => ['member' => 'isDcproxy', 'detail' => 'dcproxy', 'needs' => self::NEEDS_PAID],
        'ispproxy' => ['member' => 'isIspproxy', 'detail' => 'ispproxy', 'needs' => self::NEEDS_PAID],
        // A paid plan's alone: the free plan answers neither is_hosting nor, since the API's spec of 2026-11-26, the network's type.
        'hosting' => ['member' => 'isHosting', 'detail' => 'hosting', 'needs' => self::NEEDS_PAID],
        'relay' => ['member' => 'isRelay', 'detail' => 'relay', 'needs' => self::NEEDS_NOTHING],
        'smtp' => ['member' => 'isSmtp', 'detail' => 'smtp', 'needs' => self::NEEDS_PAID],
        // The one signal judged on the visitor's User-Agent, which a lookup carries only while an area uses it.
        'spoofed' => ['member' => 'userAgent', 'detail' => 'userAgent', 'needs' => self::NEEDS_PAID],
        'country' => ['member' => 'location', 'detail' => 'location', 'needs' => self::NEEDS_NOTHING],
    ];

    /** Signals a pool sighting count applies to, where one sighting can be a shared address. */
    public const COUNTED = ['resproxy', 'mobproxy', 'dcproxy'];

    /** Signals a relay's answer is spared: its shared exits sit on hosting networks, and proxy users pass through them too. */
    public const NOT_FOR_RELAYS = ['hosting', 'pubproxy', 'resproxy', 'mobproxy', 'dcproxy', 'ispproxy'];

    /** @return list<string> */
    public static function keys(): array
    {
        return array_keys(self::ALL);
    }

    public static function label(string $signal): string
    {
        return match ($signal) {
            'vpn' => __('VPNs', 'vpndetection'),
            'tor' => __('Tor', 'vpndetection'),
            'pubproxy' => __('Public proxies', 'vpndetection'),
            'resproxy' => __('Residential proxies', 'vpndetection'),
            'mobproxy' => __('Mobile proxies', 'vpndetection'),
            'dcproxy' => __('Datacenter proxies', 'vpndetection'),
            'ispproxy' => __('ISP proxies', 'vpndetection'),
            'hosting' => __('Hosting and cloud servers', 'vpndetection'),
            'relay' => __('Privacy relays', 'vpndetection'),
            'smtp' => __('Mail servers', 'vpndetection'),
            'spoofed' => __('Forged crawlers', 'vpndetection'),
            'country' => __('Countries', 'vpndetection'),
            'unavailable' => __('Check unavailable', 'vpndetection'),
            'custom' => __('Custom rule', 'vpndetection'),
            default => $signal,
        };
    }

    public static function hint(string $signal): string
    {
        return match ($signal) {
            'vpn' => __('Commercial and self-hosted VPN servers.', 'vpndetection'),
            'tor' => __('Tor exit and relay nodes.', 'vpndetection'),
            'pubproxy' => __('Open proxies anyone can connect through.', 'vpndetection'),
            'resproxy' => __('Home connections rented out as proxies.', 'vpndetection'),
            'mobproxy' => __('Phone connections rented out as proxies. Carriers share these addresses with ordinary customers.', 'vpndetection'),
            'dcproxy' => __('Proxies running in datacenters.', 'vpndetection'),
            'ispproxy' => __('Proxies running in datacenters on addresses an internet provider registers, so they can pass for home connections.', 'vpndetection'),
            'hosting' => __('Servers at hosting and cloud providers, where bots and scripts run.', 'vpndetection'),
            'relay' => __('iCloud Private Relay and company web gateways. Mostly ordinary people.', 'vpndetection'),
            'smtp' => __('Addresses that run a mail server. Home and mobile connections cannot, so a visitor from one is a server: a script, a bot or a hijacked machine.', 'vpndetection'),
            'spoofed' => __('Visitors whose browser claims to be a crawler, such as Googlebot, from an address that crawler does not use. A user agent naming a crawler goes with the lookup, for at most four of them per address while answers are kept.', 'vpndetection'),
            'country' => __('Visitors from the countries you list, wherever they connect from.', 'vpndetection'),
            default => '',
        };
    }

    /**
     * The block condition for a set of signals, in the SDK's condition language: a list, so any one
     * signal is enough. Given the answer, a relay is judged by the relay signal alone: iCloud Private
     * Relay, WARP and the company gateways run on hosting networks, so most of their addresses answer
     * `is_hosting` too, and a WARP exit shared by its users answers the proxy flags (104.28.228.77:
     * `is_resproxy` with 974 sightings, 2026-12-15).
     *
     * @param list<string> $signals
     * @param list<string> $countries
     * @return list<array<string, mixed>>
     */
    public static function condition(array $signals, int $minHits, ?Result $answer = null, array $countries = []): array
    {
        $condition = [];
        foreach ($signals as $signal) {
            $one = self::one($signal, $minHits, $answer, $countries);
            if ($one !== null) {
                $condition[] = $one;
            }
        }
        return $condition;
    }

    /**
     * One signal's term, or null for one that constrains nothing: countries with none listed, or
     * hosting or a proxy for an answer that is a relay.
     *
     * @param list<string> $countries
     * @return array<string, mixed>|null
     */
    public static function one(string $signal, int $minHits, ?Result $answer = null, array $countries = []): ?array
    {
        if ($signal === 'country') {
            return $countries === [] ? null : ['location' => ['country' => $countries]];
        }
        if ($signal === 'spoofed') {
            return ['userAgent' => ['verdict' => 'spoofed']];
        }
        if ($answer !== null && $answer->isRelay === true && in_array($signal, self::NOT_FOR_RELAYS, true)) {
            return null;
        }
        $def = self::ALL[$signal];
        $one = [$def['member'] => true];
        if ($minHits > 1 && in_array($signal, self::COUNTED, true)) {
            $one[$def['detail']] = ['hits' => ['gte' => $minHits]];
        }
        return $one;
    }

    /**
     * Whether a plan tier answers a signal on every lookup; null tier is a keyless client, and `free`
     * the free plan's, which answers every signal only on its account's first lookups each day.
     */
    public static function served(string $signal, ?string $tier): bool
    {
        return self::ALL[$signal]['needs'] === self::NEEDS_NOTHING || ($tier !== null && $tier !== 'free');
    }
}
