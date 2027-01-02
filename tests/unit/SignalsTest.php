<?php

declare(strict_types=1);

namespace VPNDetection\WordPress\Tests;

use PHPUnit\Framework\TestCase;
use VPNDetection\WordPress\Signals;
use VPNDetection\WordPress\Vendor\VPNDetection\Middleware\Condition;
use VPNDetection\WordPress\Vendor\VPNDetection\Result;
use VPNDetection\WordPress\Vendor\VPNDetection\Asn;
use VPNDetection\WordPress\Vendor\VPNDetection\IspproxyDetail;
use VPNDetection\WordPress\Vendor\VPNDetection\Location;
use VPNDetection\WordPress\Vendor\VPNDetection\ProxyDetail;
use VPNDetection\WordPress\Vendor\VPNDetection\PubproxyDetail;
use VPNDetection\WordPress\Vendor\VPNDetection\SmtpDetail;
use VPNDetection\WordPress\Vendor\VPNDetection\UserAgentVerdict;

final class SignalsTest extends TestCase
{
    public function testConditionIsAnyOf(): void
    {
        $this->assertSame(
            [['isVpn' => true], ['isTor' => true]],
            Signals::condition(['vpn', 'tor'], 1),
        );
    }

    public function testSightingsBoundOnlyTheCountedProxies(): void
    {
        $this->assertSame(
            [['isResproxy' => true, 'resproxy' => ['hits' => ['gte' => 3]]], ['isHosting' => true]],
            Signals::condition(['resproxy', 'hosting'], 3),
        );
    }

    /** Forged crawlers is the agent's verdict, and an answer with none, the free plan's, lacks it. */
    public function testForgedCrawlersReadTheAgentsVerdict(): void
    {
        $verdict = static fn (?string $v): Result => new Result(
            ip: '81.2.69.142',
            isVpn: false,
            isBogon: false,
            userAgent: $v === null ? null : new UserAgentVerdict(agent: 'Googlebot', kind: 'bot', verdict: $v),
        );
        $condition = Signals::condition(['spoofed'], 1);
        $this->assertSame([['userAgent' => ['verdict' => 'spoofed']]], $condition);
        $this->assertTrue(Condition::matches($condition, $verdict('spoofed')));
        $this->assertFalse(Condition::matches($condition, $verdict('verified')));
        $this->assertFalse(Condition::matches($condition, $verdict(null)));
        $this->assertSame(['userAgent'], Condition::missingMembers($condition, $verdict(null)));
        $this->assertFalse(Signals::served('spoofed', 'free'));
    }

    /** The condition is the SDK's own language, so the SDK's matcher decides it. */
    public function testTheSdkMatchesIt(): void
    {
        $seenTwice = new Result(
            ip: '5.6.7.8',
            isVpn: false,
            isBogon: false,
            isResproxy: true,
            resproxy: new ProxyDetail(provider: 'ippeak', hits: 2),
        );
        $this->assertTrue(Condition::matches(Signals::condition(['resproxy'], 2), $seenTwice));
        $this->assertFalse(Condition::matches(Signals::condition(['resproxy'], 3), $seenTwice));
        $this->assertFalse(Condition::matches(Signals::condition(['vpn'], 1), $seenTwice));
    }

    /** A rule the vpndetection_condition filter returns may name a list member, which any element matches. */
    public function testAFilteredRuleOnAListMatchesAnyElement(): void
    {
        $socks = new Result(
            ip: '5.6.7.10',
            isVpn: false,
            isBogon: false,
            isPubproxy: true,
            pubproxy: new PubproxyDetail(protocols: ['http', 'socks5']),
        );
        $this->assertTrue(Condition::matches([['isPubproxy' => true, 'pubproxy' => ['protocols' => 'socks5']]], $socks));
        $this->assertFalse(Condition::matches([['isPubproxy' => true, 'pubproxy' => ['protocols' => 'socks4']]], $socks));
    }

    public function testAKeylessAnswerLacksAKeyedSignal(): void
    {
        $keyless = new Result(ip: '5.6.7.8', isVpn: false, isBogon: false, isTor: false, isRelay: false);
        $this->assertSame(['isResproxy'], Condition::missingMembers(Signals::condition(['resproxy'], 1), $keyless));
    }

    public function testWhichPlansServeWhat(): void
    {
        foreach (['vpn', 'tor', 'relay', 'country'] as $signal) {
            $this->assertTrue(Signals::served($signal, null), "{$signal} without a key");
        }
        foreach (['pubproxy', 'resproxy', 'mobproxy', 'dcproxy', 'ispproxy', 'smtp', 'hosting'] as $signal) {
            $this->assertFalse(Signals::served($signal, null), "{$signal} without a key");
            $this->assertFalse(Signals::served($signal, 'free'), "{$signal} on a free-plan key");
        }
        $this->assertTrue(Signals::served('hosting', 'starter'));
        foreach (['pubproxy', 'resproxy', 'mobproxy', 'dcproxy', 'ispproxy', 'smtp', 'spoofed'] as $signal) {
            $this->assertFalse(Signals::served($signal, 'starter'), "{$signal} on a starter key");
            $this->assertTrue(Signals::served($signal, 'scale'), "{$signal} on a scale key");
            $this->assertTrue(Signals::served($signal, 'max'), "{$signal} on a max key");
        }
        $this->assertTrue(Signals::served('resproxy', 'a-tier-added-later'), 'an unknown tier reads as the top one');
    }

    /** Only the top tier carries each proxy's detail, so only it can count sightings. */
    public function testOnlyTheTopTierCountsSightings(): void
    {
        $this->assertFalse(Signals::countsSightings(null));
        foreach (['free', 'starter', 'scale'] as $tier) {
            $this->assertFalse(Signals::countsSightings($tier), $tier);
        }
        $this->assertTrue(Signals::countsSightings('max'));
    }

    /** An ISP proxy is a signal of its own: the datacenter proxy's term never catches it, and no sighting count bounds it. */
    public function testIspProxiesAreTheirOwnSignal(): void
    {
        $isp = new Result(ip: '5.6.7.10', isVpn: false, isBogon: false, isDcproxy: false, isIspproxy: true,
            ispproxy: new IspproxyDetail(provider: 'example', providerName: 'Example',
                firstSeen: new \DateTimeImmutable('2026-11-01'), lastSeen: new \DateTimeImmutable('2026-12-04'), confidence: 'high'));
        $this->assertSame([['isIspproxy' => true]], Signals::condition(['ispproxy'], 3, $isp));
        $this->assertTrue(Condition::matches(Signals::condition(['ispproxy'], 1, $isp), $isp));
        $this->assertFalse(Condition::matches(Signals::condition(['dcproxy'], 1, $isp), $isp));
        $this->assertNotContains('ispproxy', (new \ReflectionClass(\VPNDetection\WordPress\Settings::class))->getConstant('DEFAULTS')['signals'] ?? []);
    }

    /** A paid answer names the mail server an address runs; without a key the member is a gap, never a pass. */
    public function testMailServers(): void
    {
        $mail = new Result(ip: '5.6.7.9', isVpn: false, isBogon: false, isSmtp: true,
            smtp: new SmtpDetail(port: 25, banner: '220 mail.example.net ESMTP', sessionOk: true,
                firstSeen: '2026-11-01', lastSeen: '2026-11-20'));
        $this->assertSame([['isSmtp' => true]], Signals::condition(['smtp'], 3, $mail), 'sightings bound only the counted proxies');
        $this->assertTrue(Condition::matches(Signals::condition(['smtp'], 1, $mail), $mail));
        $keyless = new Result(ip: '5.6.7.9', isVpn: false, isBogon: false, isTor: false, isRelay: false);
        $this->assertFalse(Condition::matches(Signals::condition(['smtp'], 1, $keyless), $keyless));
        $this->assertSame(['isSmtp'], Condition::missingMembers(Signals::condition(['smtp'], 1, $keyless), $keyless));
    }

    /** An answer that flags a proxy but carries no sightings reports a sighting count as a gap. */
    public function testAnAnswerWithNoSightingsCannotCountThem(): void
    {
        $free = new Result(ip: '5.6.7.8', isVpn: false, isBogon: false, isResproxy: true);
        $this->assertTrue(Condition::matches(Signals::condition(['resproxy'], 1, $free), $free));
        $counted = Signals::condition(['resproxy'], 3, $free);
        $this->assertFalse(Condition::matches($counted, $free));
        $this->assertSame(['resproxy'], Condition::missingMembers($counted, $free));
    }

    /** Hosting is a paid answer's is_hosting alone: a network's type an older free answer carries never stands in. */
    public function testHostingIsAPaidAnswersIsHostingAlone(): void
    {
        $keyless = new Result(ip: '45.83.91.1', isVpn: true, isBogon: false, isTor: false, isRelay: false,
            asn: new Asn(asn: 9009, name: 'M247 Europe SRL', type: 'hosting'));
        $condition = Signals::condition(['hosting'], 1, $keyless);
        $this->assertSame([['isHosting' => true]], $condition);
        $this->assertFalse(Condition::matches($condition, $keyless));
        $this->assertSame(['isHosting'], Condition::missingMembers($condition, $keyless));
        $keyed = new Result(ip: '45.83.91.1', isVpn: true, isBogon: false, isHosting: false,
            asn: new Asn(asn: 9009, name: 'M247 Europe SRL', type: 'hosting'));
        $this->assertFalse(Condition::matches(Signals::condition(['hosting'], 1, $keyed), $keyed), 'a keyed answer is taken at its word');
    }

    /** WARP, iCloud Private Relay and Zscaler run on hosting networks: a relay is judged as a relay alone. */
    public function testARelayOnAHostingNetworkIsNotHosting(): void
    {
        $warp = new Asn(asn: 13335, name: 'Cloudflare, Inc.', type: 'hosting');
        $keyless = new Result(ip: '104.28.60.1', isVpn: false, isBogon: false, isTor: false, isRelay: true, asn: $warp);
        $this->assertSame([], Signals::condition(['hosting'], 1, $keyless));
        $this->assertNull(Signals::one('hosting', 1, $keyless));
        $keyed = new Result(ip: '104.28.60.1', isVpn: false, isBogon: false, isHosting: true, isRelay: true, asn: $warp);
        $this->assertSame([], Signals::condition(['hosting'], 1, $keyed));
        $condition = Signals::condition(['vpn', 'hosting', 'relay'], 1, $keyed);
        $this->assertSame([['isVpn' => true], ['isRelay' => true]], $condition);
        $this->assertTrue(Condition::matches($condition, $keyed), 'the relay signal still matches it');
    }

    /** A WARP exit its users share answers the proxy flags too (104.28.228.77, 2026-12-15): a relay is no proxy. */
    public function testARelaySeenAsAProxyIsNotAProxy(): void
    {
        $warp = new Result(ip: '104.28.228.77', isVpn: false, isBogon: false, isRelay: true,
            isResproxy: true, resproxy: new ProxyDetail(provider: 'example', hits: 974), isDcproxy: true);
        $proxies = ['pubproxy', 'resproxy', 'mobproxy', 'dcproxy', 'ispproxy'];
        $this->assertSame([], Signals::condition($proxies, 3, $warp));
        $this->assertSame([['isRelay' => true]], Signals::condition([...$proxies, 'relay'], 1, $warp));
        $notRelay = new Result(ip: '76.38.14.211', isVpn: false, isBogon: false, isRelay: false, isResproxy: true,
            resproxy: new ProxyDetail(provider: 'example', hits: 117));
        $this->assertTrue(Condition::matches(Signals::condition($proxies, 3, $notRelay), $notRelay), 'a proxy that is no relay still matches');
    }

    public function testAShopCanLetAPhoneCarriersAddressPastTheProxies(): void
    {
        $picked = ['pubproxy', 'resproxy', 'mobproxy', 'dcproxy', 'ispproxy', 'tor', 'country'];
        $shared = new Result(ip: '85.255.232.1', isVpn: false, isBogon: false, isCarrier: true, isResproxy: true);
        $this->assertSame($picked, Signals::checkout($picked, $shared, false));
        $this->assertSame(['tor', 'country'], Signals::checkout($picked, $shared, true));
        foreach ([false, null] as $carrier) {
            $other = new Result(ip: '76.38.14.211', isVpn: false, isBogon: false, isCarrier: $carrier, isResproxy: true);
            $this->assertSame($picked, Signals::checkout($picked, $other, true));
        }
    }

    public function testAnOrderFromAVpnIsNotJudgedAsHosting(): void
    {
        $vpn = new Result(ip: '45.83.91.1', isVpn: true, isBogon: false, isHosting: true);
        $this->assertSame(['vpn'], Signals::checkout(['vpn', 'hosting'], $vpn, false));
        $this->assertSame([], Signals::checkout(['hosting'], $vpn, false));
        $server = new Result(ip: '5.6.7.12', isVpn: false, isBogon: false, isHosting: true);
        $this->assertSame(['hosting'], Signals::checkout(['hosting'], $server, true));
    }

    public function testCountries(): void
    {
        $sweden = new Result(ip: '45.83.91.1', isVpn: false, isBogon: false, location: new Location(country: 'SE'));
        $this->assertTrue(Condition::matches(Signals::condition(['country'], 1, $sweden, ['NO', 'SE']), $sweden));
        $this->assertFalse(Condition::matches(Signals::condition(['country'], 1, $sweden, ['DE']), $sweden));
        $this->assertSame([], Signals::condition(['country'], 1, $sweden, []), 'no countries listed constrains nothing');
    }

    public function testEverySignalIsAResultMember(): void
    {
        foreach (Signals::ALL as $signal => $def) {
            $this->assertTrue(property_exists(Result::class, $def['member']), "{$signal}'s member");
            $this->assertTrue(property_exists(Result::class, $def['detail']), "{$signal}'s detail");
        }
    }
}
