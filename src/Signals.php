<?php

declare(strict_types=1);

namespace VPNDetection\WordPress;

use VPNDetection\WordPress\Vendor\VPNDetection\Result;

defined('ABSPATH') || exit;

/**
 * What the plugin can block on, in the order the settings show it.
 *
 * Each signal is one member of a lookup answer, and which field tier answers it is the API's to say
 * (`free < starter < scale < max` since 2026-12-14): a free key gets `is_vpn`, Tor, relays and the
 * location; starter adds `is_hosting`; scale the proxy and service flags and the agent's verdict; max
 * each proxy's detail, its sightings included. Since 2026-12-04 a key past its organization's quota or
 * overage cap is refused, which the SDK raises as `quota_exceeded`: a failed lookup.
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
    public const NEEDS_STARTER = 'starter';
    public const NEEDS_SCALE = 'scale';

    /** The API's field tiers, lowest first; a tier it adds later reads as the top one, as the API's own fallback does. */
    private const TIERS = ['free', 'starter', 'scale', 'max'];

    /** The tier whose answer carries each proxy's detail, the sightings a count bounds. */
    public const SIGHTINGS_TIER = 'max';

    /** @var array<string, array{member: string, detail: string, needs: string}> */
    public const ALL = [
        'vpn' => ['member' => 'isVpn', 'detail' => 'vpn', 'needs' => self::NEEDS_NOTHING],
        'tor' => ['member' => 'isTor', 'detail' => 'tor', 'needs' => self::NEEDS_NOTHING],
        'pubproxy' => ['member' => 'isPubproxy', 'detail' => 'pubproxy', 'needs' => self::NEEDS_SCALE],
        'resproxy' => ['member' => 'isResproxy', 'detail' => 'resproxy', 'needs' => self::NEEDS_SCALE],
        'mobproxy' => ['member' => 'isMobproxy', 'detail' => 'mobproxy', 'needs' => self::NEEDS_SCALE],
        'dcproxy' => ['member' => 'isDcproxy', 'detail' => 'dcproxy', 'needs' => self::NEEDS_SCALE],
        'ispproxy' => ['member' => 'isIspproxy', 'detail' => 'ispproxy', 'needs' => self::NEEDS_SCALE],
        // A paid tier's alone: the free plan answers neither is_hosting nor, since the API's spec of 2026-11-26, the network's type.
        'hosting' => ['member' => 'isHosting', 'detail' => 'hosting', 'needs' => self::NEEDS_STARTER],
        'relay' => ['member' => 'isRelay', 'detail' => 'relay', 'needs' => self::NEEDS_NOTHING],
        'smtp' => ['member' => 'isSmtp', 'detail' => 'smtp', 'needs' => self::NEEDS_SCALE],
        // The one signal judged on the visitor's User-Agent, which a lookup carries only while an area uses it.
        'spoofed' => ['member' => 'userAgent', 'detail' => 'userAgent', 'needs' => self::NEEDS_SCALE],
        'country' => ['member' => 'location', 'detail' => 'location', 'needs' => self::NEEDS_NOTHING],
    ];

    /** Signals a pool sighting count applies to, where one sighting can be a shared address. */
    public const COUNTED = ['resproxy', 'mobproxy', 'dcproxy'];

    private const PROXIES = ['pubproxy', 'resproxy', 'mobproxy', 'dcproxy', 'ispproxy'];

    /** Signals a relay's answer is spared: its shared exits sit on hosting networks, and proxy users pass through them too. */
    public const NOT_FOR_RELAYS = ['hosting', ...self::PROXIES];

    /**
     * The signals an order is judged by. A VPN's server sits on a hosting network, so the VPN signal alone judges
     * it. A shop can also pass over the proxy signals on an address the answer confirms is a phone carrier's,
     * which many people share.
     *
     * @param list<string> $signals
     * @return list<string>
     */
    public static function checkout(array $signals, Result $answer, bool $skipCarrierProxies): array
    {
        if ($answer->isVpn === true) {
            $signals = array_diff($signals, ['hosting']);
        }
        if ($skipCarrierProxies && $answer->isCarrier === true) {
            $signals = array_diff($signals, self::PROXIES);
        }
        return array_values($signals);
    }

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
            'tor' => __('Nodes of the Tor network.', 'vpndetection'),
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

    /** Whether a key's field tier answers a signal; a null tier is a keyless client, which answers the free signals alone. */
    public static function served(string $signal, ?string $tier): bool
    {
        $needs = self::ALL[$signal]['needs'];
        return $needs === self::NEEDS_NOTHING || ($tier !== null && self::rank($tier) >= self::rank($needs));
    }

    /** Whether a key's field tier answers the sightings a proxy count bounds. */
    public static function countsSightings(?string $tier): bool
    {
        return $tier !== null && self::rank($tier) >= self::rank(self::SIGHTINGS_TIER);
    }

    private static function rank(string $tier): int
    {
        $rank = array_search($tier, self::TIERS, true);
        return $rank === false ? count(self::TIERS) - 1 : $rank;
    }
}
