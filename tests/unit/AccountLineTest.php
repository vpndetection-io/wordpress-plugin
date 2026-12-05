<?php

declare(strict_types=1);

namespace VPNDetection\WordPress\Tests;

use DateTimeImmutable;
use PHPUnit\Framework\TestCase;
use VPNDetection\WordPress\Admin\AccountLine;
use VPNDetection\WordPress\Vendor\VPNDetection\Entitlement;
use VPNDetection\WordPress\Vendor\VPNDetection\EntitlementApikey;
use VPNDetection\WordPress\Vendor\VPNDetection\EntitlementPlan;
use VPNDetection\WordPress\Vendor\VPNDetection\EntitlementUsage;

final class AccountLineTest extends TestCase
{
    private const NOW = '2026-11-28T12:00:00Z';

    private function account(string $plan, int $requests, int $quota, string $windowEnd): Entitlement
    {
        return new Entitlement(
            orgId: '85bb51e4-2eb6-4a31-8e4d-02ba8b98fe61',
            apikey: new EntitlementApikey(id: '0ab424cc-7619-4dad-b027-afacdc2cedb0', expires: null, allowedCidrs: []),
            plan: new EntitlementPlan(key: $plan, tier: $plan === 'free' ? 'free' : 'max', name: ucfirst($plan)),
            usage: new EntitlementUsage(
                requests: $requests,
                quota: $quota,
                hardLimit: null,
                windowStart: new DateTimeImmutable('2026-11-28T00:00:00Z'),
                windowEnd: new DateTimeImmutable($windowEnd),
            ),
        );
    }

    private function line(Entitlement $account, bool $failClosed = false): string
    {
        return AccountLine::of($account, strtotime(self::NOW), $failClosed);
    }

    /** A free key's usage is its organization's quota, counted to the date it resets. */
    public function testAFreeKeyCountsItsQuotaToTheReset(): void
    {
        $this->assertSame(
            '37 of 50,000 checks used, which resets on 2026-12-28.',
            $this->line($this->account('free', 37, 50000, '2026-12-28T07:00:00Z')),
        );
    }

    /** Past it each check is refused: open unless the site fails closed. */
    public function testASpentQuotaLetsVisitorsThroughUncheckedUntilTheReset(): void
    {
        $this->assertSame(
            'Your organization\'s quota is used, so visitors are let through unchecked until it resets on 2026-12-28.',
            $this->line($this->account('free', 50000, 50000, '2026-12-28T07:00:00Z')),
        );
        $this->assertSame(
            'Your organization\'s quota is used, so visitors are refused until it resets on 2026-12-28.',
            $this->line($this->account('free', 50000, 50000, '2026-12-28T07:00:00Z'), true),
        );
    }

    /** An entitlement cached past its window's end describes a quota that is over. */
    public function testAnEntitlementReadBeforeTheResetSaysTheQuotaHasReset(): void
    {
        $this->assertSame(
            'Your organization\'s quota has reset.',
            $this->line($this->account('free', 50000, 50000, '2026-11-28T07:00:00Z')),
        );
    }

    public function testAPaidPlanCountsItsPeriod(): void
    {
        $this->assertSame(
            '1,240 of 5,000,000 checks used this period, which resets on 2026-11-29.',
            $this->line($this->account('max-2026', 1240, 5000000, '2026-11-29T00:00:00Z')),
        );
    }
}
