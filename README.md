# [<img src="https://s3.vpndetection.io/vpndetection-public/brand/mark.svg" alt="VPNDetection" height="28"/>](https://vpndetection.io/?utm_source=readme&utm_medium=referral&utm_campaign=wordpress-plugin) VPNDetection WordPress Plugin

[![release](https://img.shields.io/github/v/release/vpndetection-io/wordpress-plugin)](CHANGELOG.md)
[![license](https://img.shields.io/github/license/vpndetection-io/wordpress-plugin)](LICENSE)

The official [VPNDetection](https://vpndetection.io/?utm_source=readme&utm_medium=referral&utm_campaign=wordpress-plugin) plugin for [WordPress](https://wordpress.org).

It blocks, holds or flags visitors who come through VPNs, proxies, Tor and hosting networks, where you choose: sign-in, sign-ups, password resets, comments, contact forms, WooCommerce checkout and pages.

## Getting Started

Download `vpndetection-<version>.zip` from the [latest release](https://github.com/vpndetection-io/wordpress-plugin/releases/latest) and upload it under Plugins > Add New > Upload Plugin, then activate it. It needs WordPress 6.4 or newer and PHP 8.2 or newer.

Open Settings > VPNDetection and click Connect with VPNDetection. A tab opens on vpndetection.io where you sign in, or sign up for free, and pick one of your API keys; the plugin is handed that key, with nothing to copy. If you'd rather paste a key, the same box takes one from the [console](https://app.vpndetection.io/?utm_source=readme&utm_medium=referral&utm_campaign=wordpress-plugin), and a site that keeps secrets out of its database can set it in `wp-config.php` instead:

```php
define('VPNDETECTION_API_KEY', 'your-api-key');
```

You can try it without an account: it checks for Tor, privacy relays and countries, and for VPNs on only some lookups. A free key, with no card, checks for VPNs on every lookup. A paid plan, at the volume you need, adds hosting and cloud servers, then the proxies, mail servers and forged crawlers, and at the top how often each proxy was seen; the settings badge any signal your plan doesn't answer. The plans are at [vpndetection.io/pricing](https://vpndetection.io/pricing?utm_source=readme&utm_medium=referral&utm_campaign=wordpress-plugin).

Nothing is checked until you turn an area on.

## What it checks

| Area | Covers | Can |
|---|---|---|
| Sign-in | wp-login.php, front-end login forms that sign in through WordPress (WooCommerce's My Account among them), XML-RPC | log, block |
| New accounts | WordPress's registration page, a network's sign-up, WooCommerce's My Account | log, block |
| Password resets | WordPress's and WooCommerce's | log, block |
| Comments | comments from visitors who aren't signed in | log, hold for moderation, mark as spam, block |
| Contact forms | Contact Form 7, WPForms and Fluent Forms | log, block |
| Checkout | WooCommerce, classic and block checkout | log, hold the order for review, refuse the order |
| Pages | the whole site, or the post types and path prefixes you choose, for visitors who aren't signed in | log, block with a message or a redirect |

Start an area on Log only: the Activity tab then lists who it would have caught, and one click there puts an address on the allowlist. A held order is paid as usual and then stays On hold instead of going to Processing, with a note saying what the connection was. Administrators can always sign in, whatever their connection, unless you untick that.

## What to block

VPNs, Tor, public proxies, residential proxies, mobile proxies, datacenter proxies, hosting and cloud servers, privacy relays such as iCloud Private Relay, addresses that run a mail server, forged crawlers, and the countries you list by their two-letter codes. Every area blocks on the same list unless you give it one of its own, so comments can catch hosting servers while sign-in leaves them alone. A privacy relay counts as a relay alone, even where it runs on a hosting network or proxies have been seen through it, so iCloud Private Relay and Cloudflare WARP visitors aren't refused as hosting or as proxies. The settings mark each signal your plan doesn't answer, since an absent answer can never match. A visitor refused for their country alone is told the site isn't available there, rather than to turn off a VPN. Forged crawlers, on a paid plan or a free key's full answers, refuses a client whose user agent claims a crawler, such as Googlebot, from an address that crawler doesn't use; while an area uses it, a lookup carries the visitor's user agent when it names a crawler, never a browser's, for at most four crawler agents per address every six hours, and a crawler an address claims past those is refused if one before it was.

Residential, mobile and datacenter proxies can also be held to a number of sightings: at 3, an address counts only once it has been seen in a proxy pool three times, which spares a home connection that was rented out once.

The allowlist takes addresses, CIDR blocks and whole networks by their AS number (`AS64500`), one per line. An address or block on it is never looked up at all.

## The visitor's address

Behind a proxy on your server's private network, such as a load balancer or a local nginx, the plugin reads `X-Forwarded-For` from the right, taking the first address that isn't one of your own hops. Where that address, or whoever connects directly, is Cloudflare, it reads the visitor from `CF-Connecting-IP`. Your proxy has to add to `X-Forwarded-For` or replace it, as Apache does and as nginx does with `$proxy_add_x_forwarded_for`. If it only sets `X-Real-IP`, name that header under Advanced. Anything else in front of the site, with public addresses of its own, has to be named under Advanced > Visitor address, with the header it writes. Until it is, every visitor looks like that proxy.

If your site is behind Cloudflare and then a load balancer that adds its own public address, as Google Cloud's does, choose **Behind Cloudflare** there. Choose it only where your server takes traffic from Cloudflare alone, since it believes the header from any proxy of yours.

The settings page shows the address the plugin sees for you, and says so when your own request carried a forwarding header it didn't believe.

## Page caches

A page cache answers without running WordPress, so a page checked only on the server would reach whoever the cache serves. A protected page therefore carries a small script that asks the site, from the visitor's browser, whether this visitor may see it; it works with any cache, but not for a visitor who turns scripts off. For pages that must never reach a refused visitor, tick "Keep these pages out of the page cache" and the server checks every visit. A refusal is never cached either way.

Search engines crawl from cloud addresses, so Google's, Bing's, Apple's and DuckDuckGo's published crawler addresses are never refused from your pages. On a paid plan that answers it, the answer also says whose bot an address is and whether its operator vouches for it, so any search engine's crawler it vouches for is never refused from them either.

## Costs and failures

Each address is looked up at most once every six hours, in the object cache if the site has one and in transients if not, and only for areas that are on. A lookup waits at most 2.5 seconds. If VPNDetection can't be reached in that time, or refuses the site's key, the visitor is let through and the settings say why; Advanced can switch that to refusing them. Once your organization's checks with every signal are used, a free key's for the day or a paid plan's for its period, every check fails that way until they reset, and the settings, the Dashboard and PHP's error log say so.

## For developers

`vpndetection_visitor()` returns the API's answer for the current visitor as an array, keyed as the [API reference](https://docs.vpndetection.io/api?utm_source=readme&utm_medium=referral&utm_campaign=wordpress-plugin) names it, or `null` when there is none:

```php
$visitor = vpndetection_visitor();
if (($visitor['is_vpn'] ?? false) && ($visitor['location']['country'] ?? '') !== 'DE') {
    // ...
}
```

It is looked up once a request and counts against your organization's quota like any check.

| Hook | Does |
|---|---|
| `vpndetection_condition` (filter) | The rule an area blocks on, in the [PHP SDK](https://docs.vpndetection.io/integrations/php?utm_source=readme&utm_medium=referral&utm_campaign=wordpress-plugin)'s condition format, with the area and its signals. Return your own to reach the evidence, such as `[['isVpn' => true, 'vpn' => ['provider' => ['nordvpn', 'expressvpn']]]]` |
| `vpndetection_verdict` (filter) | A caught visitor, before the area acts. Return `null` to let them through |
| `vpndetection_flagged` (action) | Every visitor an area caught, as an array: the area, what it did, the signals, the address and the answer |
| `vpndetection_client_ip` (filter) | The visitor's address, for an edge that names it some other way |
| `vpndetection_cache_ttl` (filter) | Seconds an answer is kept, 21600 by default |

## What it sends

The plugin calls the VPNDetection API at `https://api.vpndetection.io`. For each area you turn on, it sends the visitor's IP address, and your API key if you added one, when a visitor uses that area, at most once per address every six hours. While an area blocks forged crawlers, it sends the visitor's user agent too when it names a crawler, for at most four such user agents per address every six hours. The settings page also sends your own address the same way when you click Check my address, and reads your plan and usage. Connect with VPNDetection asks the API for a sign-in code and opens `https://app.vpndetection.io` in your browser. Nothing else leaves your site. Our terms are at [vpndetection.io/terms](https://vpndetection.io/terms?utm_source=readme&utm_medium=referral&utm_campaign=wordpress-plugin) and our privacy policy at [vpndetection.io/privacy](https://vpndetection.io/privacy?utm_source=readme&utm_medium=referral&utm_campaign=wordpress-plugin), and the plugin adds a suggested paragraph to your own privacy policy under Settings > Privacy.

## Building from source

The plugin vendors the [PHP SDK](https://github.com/vpndetection-io/sdk-php) and its dependencies under its own namespace, so another plugin's copy of Guzzle can never be the one it loads. Building needs Docker and nothing else:

```bash
./scripts/build.sh      # dist/vpndetection-<version>.zip
./scripts/test.sh       # the unit suite
./scripts/e2e.sh        # a real WordPress, every area driven over HTTP, and wordpress.org's Plugin Check
```

## Other Libraries

There are official VPNDetection client libraries available for many languages including PHP, Python, Go, Java, Ruby, and many popular frameworks such as Django, Rails, and Laravel. See our GitHub at https://github.com/vpndetection-io for more.

## About VPNDetection

VPN Detection API: Accurate anonymity detection identifying VPNs, residential proxies, hosting servers, Tor nodes, CDNs, relays and more.

[<picture><source media="(prefers-color-scheme: dark)" srcset="https://s3.vpndetection.io/vpndetection-public/brand/logo-dark.svg"><img src="https://s3.vpndetection.io/vpndetection-public/brand/logo.svg" alt="VPNDetection" height="40"/></picture>](https://vpndetection.io/?utm_source=readme&utm_medium=referral&utm_campaign=wordpress-plugin)

## License

This project is licensed under the [MIT License](LICENSE).
