# [<img src="https://s3.vpndetection.io/vpndetection-public/brand/mark.svg" alt="VPNDetection" height="28"/>](https://vpndetection.io/?utm_source=readme&utm_medium=referral&utm_campaign=wordpress-plugin) VPNDetection WordPress Plugin

[![release](https://img.shields.io/github/v/release/vpndetection-io/wordpress-plugin)](CHANGELOG.md)
[![license](https://img.shields.io/github/license/vpndetection-io/wordpress-plugin)](LICENSE)

Stop fake sign-ups, comment spam and bad orders on WordPress by where they come from: VPNs, proxies, Tor and hosting networks. The official [VPNDetection](https://vpndetection.io/?utm_source=readme&utm_medium=referral&utm_campaign=wordpress-plugin) plugin looks at a visitor's address when they sign in, comment or order, then lets them by, holds what they sent for you to look at, or turns them away. It changes nothing on your site until you switch an area on.

## Getting Started

In your admin, open **Plugins** > **Add Plugin**, search for VPNDetection, then install and activate it (or run `wp plugin install vpndetection --activate`). The zip is on each [release](https://github.com/vpndetection-io/wordpress-plugin/releases/latest) too. You need WordPress 6.4 and PHP 8.2, or newer.

Next, **Settings** > **VPNDetection** has a **Connect with VPNDetection** button. In the tab it opens you log in, or make a free account with no card, and choose which key the plugin gets. A key you already have goes under **Or paste an API key**, or into `wp-config.php` if that is where your secrets live:

```php
define('VPNDETECTION_API_KEY', 'your-api-key');
```

A free key recognizes VPNs, Tor, privacy relays and countries. Say you sell ceramics with WooCommerce and set **Checkout** to **Hold the order for review**. An order that comes through NordVPN is paid as usual, then waits **On hold** with this note:

```text
VPNDetection: placed through VPNs (nordvpn), from 37.120.211.123. Held for review: it stays On hold instead of going to Processing.
```

The service's name is there because this shop has [a paid plan that answers it](https://vpndetection.io/pricing?utm_source=readme&utm_medium=referral&utm_campaign=wordpress-plugin).

## Check that it sees your visitors and not your proxy

**Your connection**, at the top of the settings, is the address the plugin has for you. It should be [your own](https://vpndetection.io/tools/vpn-proxy-check?utm_source=readme&utm_medium=referral&utm_campaign=wordpress-plugin). If it's your proxy's, every visitor looks like that proxy, and if the box calls it private, nobody is checked at all.

You don't have to set anything for Cloudflare, or for a load balancer or nginx on your server's own network that adds the visitor to `X-Forwarded-For`, or replaces that header. Three cases need a choice under **Advanced** > **Visitor address**:

| In front of your site | Choose |
| --- | --- |
| Cloudflare, then a load balancer with a public address of its own (Google Cloud's is one) | **Behind Cloudflare**, if a proxy of yours sits between that load balancer and WordPress. Your server then has to take traffic from Cloudflare alone, because your proxies pass on that header whoever wrote it. If the load balancer connects to WordPress itself, choose **Behind another proxy, CDN or load balancer**, with its addresses and `CF-Connecting-IP` as the header. The load balancer then has to take traffic from Cloudflare alone, or whoever reaches it directly writes that header themselves |
| An nginx or another proxy of your own that sets only `X-Real-IP` | **Behind another proxy, CDN or load balancer**, with that header. It passes on the `X-Forwarded-For` a visitor wrote, and until you choose, the plugin reads that one first and checks whatever address is in it. The Dashboard says so when your own request shows such a proxy |
| Another CDN or proxy | **Behind another proxy, CDN or load balancer**, with its addresses and the header it writes |

A forwarding header from anywhere else is ignored, and the settings say so when your own request carried one. For Cloudflare's, the Dashboard says it too.

## Spend the first week on Log only

You probably don't know yet how many of your own customers use a VPN. So set each area you care about to **Log only** and leave it for a week. Visitors notice nothing, while the **Activity** tab collects whoever would have been stopped, with their network and what they were doing. An order gets a note like the one above and goes on as usual. If you recognize somebody, **Allow this address** lets them by for good. After that, pick the mildest action that solves your problem:

| Area | Who it checks | Beyond Log only, it can |
| --- | --- | --- |
| **Sign-in** | people on `wp-login.php` and in any form that signs them in through WordPress, such as WooCommerce's **My account**, and apps on XML-RPC | refuse |
| **New accounts** | sign-ups on WordPress, a multisite network and **My account** | refuse |
| **Password resets** | whoever asks for the email | refuse |
| **Comments** | commenters who aren't signed in, but no pingbacks, since those always come from a server | hold for moderation, mark as spam, refuse |
| **Contact forms** | senders in Contact Form 7, WPForms, Forminator, Ninja Forms, Fluent Forms and Formidable Forms | refuse |
| **Checkout** | buyers in WooCommerce's classic and block checkout | hold the order, refuse it |
| **Pages** | readers who aren't signed in, on the whole site or on the post types and paths you name | refuse, or send them to a page of yours |

Some of this you'd otherwise find out from a customer:

- Sign-in is judged after the password check, so a refusal never tells a stranger that the password was right. Administrators get in from anywhere unless you untick **Administrators can always sign in**. If you untick it and lock yourself out, rename the folder `wp-content/plugins/vpndetection` and the plugin is off.
- A tool with an application password for the REST API isn't signing in, so nothing checks it. An app on XML-RPC is checked, and all it hears is that the password is wrong.
- **Mark as spam** and **Block** come to the same thing for a contact form. Your own message, from **What a refused visitor sees**, appears in all of them but Contact Form 7, which only says that something went wrong.
- A PayPal button in a WPForms or Formidable form is checked as it's pressed. Whoever you refuse is told before PayPal opens, and never gets as far as approving a payment.

## Who you'd stop by mistake

Under **What to block**, VPNs, Tor, hosting networks and the public, residential and datacenter proxies are ticked from the start. Mobile proxies, ISP proxies and mail servers aren't. The list holds for every area, except one where you tick **Block on different signals here**. A signal marked **Paid plan** or **Not on your plan** catches nobody until your key answers it.

- **Leave Privacy relays unticked.** That is where people with iCloud Private Relay on their iPhone show up, along with [offices behind a company gateway](https://docs.vpndetection.io/guides/relays?utm_source=readme&utm_medium=referral&utm_campaign=wordpress-plugin). They then get in even if their address belongs to a hosting network or was seen in a proxy pool.
- **Residential proxies also catches people on phones.** A phone network puts a crowd behind one address, and a single phone in it that works for a proxy service is enough. Hold or log here rather than refuse, or use the first filter further down. **Proxy sightings**, under **Advanced**, waits until an address has been seen that many times, but on a key that doesn't answer each proxy's details any number above 1 stops these proxies from matching at all.
- **Checkout can let phone carriers past.** Tick **Let phone carrier addresses past the proxy signals** under **Checkout** and an address that VPNDetection confirms is a carrier's isn't held or refused there for being a proxy. It's off at first, since a carrier's home internet passes too, and it takes a paid plan that includes it. VPNs and Tor still count, and no other area changes.
- **A VPN isn't hosting at checkout.** VPN servers sit in datacenters, but an order is held or refused for one only when **VPNs** is ticked.
- **Countries** takes two-letter codes and tells the visitor that the site isn't available there. Tick VPNs too, or a VPN gets them round it.
- **Forged crawlers** refuses a visitor who claims to be Googlebot from an address that Google doesn't use. It's off at first.

The allowlist takes addresses, blocks such as `198.51.100.0/24` and networks by AS number (`AS64500`), one a line.

## When no answer comes

People get in unchecked when a lookup takes more than 2.5 seconds, when your key is refused, when your [quota](https://docs.vpndetection.io/api/rate-limits?utm_source=readme&utm_medium=referral&utm_campaign=wordpress-plugin#past-your-quota) is used, and when something inside the plugin breaks. The key and the quota are yours to fix, so the Dashboard says so until lookups work again. PHP's error log hears about both, and about anything that broke, once a minute at most.

If letting a stranger in costs you more than losing a customer, set **When a check fails** under **Advanced** to **Refuse the visitor**. Each area then treats them like anybody else it catches, so a checkout on hold holds the order. Somebody who is refused reads that their connection couldn't be checked and to try again in a minute.

## Whole pages, caches and Google

A page cache answers without WordPress, so a check on the server alone would miss most visitors. A page you protect therefore brings a small script that asks your site, from the visitor's browser, whether they may see it. Any cache works with that, though somebody who turns scripts off gets past it. Where that matters, tick **Keep these pages out of the page cache**, and your server checks each visit itself.

Google's, Bing's, Apple's and DuckDuckGo's crawlers are never refused from your pages, and neither is another search engine's that proves itself, if your key says whose crawler it is. Uptime monitors, link previews and AI crawlers get no such pass. They come from servers, so with hosting networks ticked they are refused until you allowlist them.

Your feeds and the REST API stay open whatever you choose for **Pages**, so don't use it to hide what only members should read.

## Decide in your own code

`vpndetection_verdict` runs on everybody an area has caught, before it acts. Return `null` and the person goes through. This one spares phones that are caught for nothing but a proxy on their network:

```php
add_filter('vpndetection_verdict', function ($verdict) {
    $visitor = vpndetection_visitor();
    if ($verdict === null || !($visitor['is_carrier'] ?? false)) {
        return $verdict;
    }
    $beyondProxies = array_diff($verdict->signals, ['resproxy', 'mobproxy']);
    return $beyondProxies === [] ? null : $verdict;
});
```

And this one doesn't hold a customer who has completed an order before:

```php
add_filter('vpndetection_verdict', function ($verdict) {
    if ($verdict === null || $verdict->area !== 'checkout' || !is_user_logged_in()) {
        return $verdict;
    }
    $before = wc_get_orders(['customer_id' => get_current_user_id(), 'status' => 'completed', 'limit' => 1]);
    return $before === [] ? $verdict : null;
});
```

`vpndetection_visitor()` works anywhere in a theme or a plugin. You get the answer about the current visitor as an array, under [the API's names](https://docs.vpndetection.io/api?utm_source=readme&utm_medium=referral&utm_campaign=wordpress-plugin), or `null` if there is none. Calling it makes one lookup a request at most, and that one counts towards your quota.

| Hook | What it's for |
| --- | --- |
| `vpndetection_condition` (filter) | an area's rule. Return a [condition](https://docs.vpndetection.io/get-started/web-apps?utm_source=readme&utm_medium=referral&utm_campaign=wordpress-plugin) of your own, such as `[['isVpn' => true, 'vpn' => ['provider' => ['nordvpn', 'expressvpn']]]]`, which takes a key that names the service |
| `vpndetection_verdict` (filter) | letting one person through, as above |
| `vpndetection_flagged` (action) | telling Slack, or a log of yours. You get an array with `area`, `action`, `signals`, `ip`, `answer` and `context` |
| `vpndetection_client_ip` (filter) | the visitor's address, where no setting describes your edge |
| `vpndetection_cache_ttl` (filter) | how many seconds an answer is kept, six hours at first |

## What leaves your site, and what stays

An area that is on sends the visitor's address, with your key, to `https://api.vpndetection.io`, once in six hours for each address. One that is off sends nothing. An address or a block on the allowlist never goes out. While an area blocks forged crawlers, a user agent that names a crawler goes along, up to four for one address, and a browser's never does. Opening the settings reads your plan and usage, and only **Check my address** sends yours. Here are our [terms](https://vpndetection.io/terms?utm_source=readme&utm_medium=referral&utm_campaign=wordpress-plugin) and [privacy policy](https://vpndetection.io/privacy?utm_source=readme&utm_medium=referral&utm_campaign=wordpress-plugin).

On your side, answers wait in your object cache, or in transients if you have none. **Activity** keeps the address of everybody an area caught for 30 days, or as long as you say under **Advanced**. **Settings** > **Privacy** offers a paragraph on all this for your own policy, and deleting the plugin removes what it stored.

## Building from source

All you need is Docker. `./scripts/build.sh` writes the zip to `dist/`, `./scripts/test.sh` tests the parts, and `./scripts/e2e.sh` drives every area in a real WordPress. The [PHP library](https://github.com/vpndetection-io/sdk-php) and its Guzzle are packed under a namespace of their own, so another plugin's copy can't clash with them.

## Other Libraries

There are official VPNDetection client libraries available for many languages including PHP, Python, Go, Java, Ruby, and many popular frameworks such as Django, Rails, and Laravel. See our GitHub at https://github.com/vpndetection-io for more.

## About VPNDetection

VPN Detection API: Accurate anonymity detection identifying VPNs, residential proxies, hosting servers, Tor nodes, CDNs, relays and more.

[<picture><source media="(prefers-color-scheme: dark)" srcset="https://s3.vpndetection.io/vpndetection-public/brand/logo-dark.svg"><img src="https://s3.vpndetection.io/vpndetection-public/brand/logo.svg" alt="VPNDetection" height="40"/></picture>](https://vpndetection.io/?utm_source=readme&utm_medium=referral&utm_campaign=wordpress-plugin)

## License

This project is licensed under the [MIT License](LICENSE).
