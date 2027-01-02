=== VPNDetection – VPN & Proxy Blocker ===
Contributors: umanshahzad
Tags: vpn, proxy, tor, woocommerce, spam
Requires at least: 6.4
Tested up to: 7.2
Requires PHP: 8.2
Stable tag: 1.8.0
License: MIT
License URI: https://opensource.org/licenses/MIT

VPN detection for WordPress: block or hold sign-ins, sign-ups, comments, forms, WooCommerce orders and pages from VPNs, proxies, Tor and countries.

== Description ==

🔎 Is that sign-up, comment or order coming through a VPN? VPNDetection tells you when a visitor connects through a VPN, a proxy, Tor or a hosting network, and lets you decide what happens next, area by area.

= 🚪 Where it checks =

* Sign-in: the login page, front-end login forms such as WooCommerce's, and XML-RPC. Administrators can always sign in, so you can't lock yourself out.
* New accounts: WordPress's registration page, a network's sign-up and WooCommerce's My Account.
* Password resets, on WordPress and WooCommerce.
* Comments: block them, hold them for moderation or mark them as spam.
* Contact forms: Contact Form 7, WPForms, Forminator, Ninja Forms, Fluent Forms and Formidable Forms.
* WooCommerce checkout, classic and block: refuse the order, or take it and hold it for review, with a note on the order saying what the connection was. Phone networks put many buyers behind one address, so checkout can also let a confirmed carrier address past the proxy signals. That's off until you tick it, and takes a paid plan that includes it.
* Pages: the whole site, or the post types and paths you choose, with a message or a redirect.

= 👀 Watch before it blocks =

Start each area on Log only and the Activity tab lists who it would have caught before it blocks anyone. One click there puts an address on the allowlist, which also takes blocks and whole networks by their AS number.

= 🎯 What it can tell apart =

VPNs, Tor, public proxies, residential proxies, mobile proxies, datacenter proxies, hosting and cloud servers, privacy relays such as iCloud Private Relay, addresses that run a mail server, forged crawlers, and the countries you list. Every area uses the same list unless you give it one of its own, so comments can catch hosting servers while sign-in leaves them alone. A privacy relay counts as a relay alone, even where it runs on a hosting network or proxies have been seen through it, so iCloud Private Relay and Cloudflare WARP visitors aren't refused as hosting or as proxies.

= 🎁 Free to start =

* No account: try it as it is. It checks for Tor, privacy relays and countries, and for VPNs on only some lookups.
* Free account: a free key, with no card, checks for VPNs on every lookup, beside Tor, privacy relays and countries, on your organization's quota.
* Paid plan: at the volume you need, a paid plan adds hosting and cloud servers, then the proxies, mail servers and forged crawlers, and at the top how often each proxy was seen. The settings badge any signal your plan doesn't answer.

Connecting takes one click: sign in on vpndetection.io in the tab that opens and pick a key. The plans are at [vpndetection.io/pricing](https://vpndetection.io/pricing?utm_source=wordpress-org&utm_medium=referral&utm_campaign=listing).

= 🚀 Built to stay out of the way =

* It checks only the areas you turn on, and asks about each address at most once every six hours.
* If VPNDetection can't be reached within 2.5 seconds, the visitor is let through. You can choose to refuse them instead.
* Once your organization's quota is used, checks fail the same way until it resets, and the Dashboard says so.
* It works with page caches. A cached page is checked from the visitor's browser, or you can keep protected pages out of the cache so the server checks every visit. A refusal is never cached.
* Google's, Bing's, Apple's and DuckDuckGo's crawlers are never refused from your pages, though they crawl from cloud addresses. On a paid plan that says whose bot an address is, neither is any other search engine's crawler whose operator vouches for its address.
* It finds the visitor's real address behind Cloudflare, a load balancer or another proxy, and believes a forwarding header only from the proxy that writes it.
* It sends its requests through WordPress's own HTTP API, so your proxy settings and debugging tools see them.

= 🔧 For developers =

`vpndetection_visitor()` returns the API's answer for the current visitor as an array. The `vpndetection_condition` filter changes the rule an area blocks on, in the PHP SDK's condition format, `vpndetection_verdict` can let a caught visitor through, and the `vpndetection_flagged` action fires for every visitor an area catches. Set `VPNDETECTION_API_KEY` in wp-config.php to keep the key out of the database. The source is at https://github.com/vpndetection-io/wordpress-plugin.

== Installation ==

1. Install VPNDetection from Plugins > Add New, and activate it.
2. Open Settings > VPNDetection and click Connect with VPNDetection, or paste an API key from [app.vpndetection.io](https://app.vpndetection.io/?utm_source=wordpress-org&utm_medium=referral&utm_campaign=listing).
3. Tick what to block, set each area you want checked to Log only, and watch the Activity tab for a few days.
4. Switch the areas you're happy with to Block, Hold or Spam.

== Frequently Asked Questions ==

= Will I lock myself out? =

Not through the sign-in area while "Administrators can always sign in" is ticked, as it is by default. The settings page also checks your own connection when you ask, so you can add your address to the allowlist before you turn anything on. If you ever need to, deleting the plugin's folder from wp-content/plugins turns it off.

= My whole site sits behind Cloudflare or a load balancer. Does that matter? =

Cloudflare and a proxy on your server's private network are recognized automatically. Behind Cloudflare and a load balancer that adds its own public address, choose Behind Cloudflare if a proxy of yours comes after it. If the load balancer connects to WordPress itself and takes traffic from Cloudflare alone, name its addresses, with CF-Connecting-IP as the header. For anything else, set Visitor address under Advanced to the proxy in front of you, or every visitor looks like the proxy. The "Your connection" box on the settings page shows which address the plugin sees.

= Can it block countries too? =

Yes. Tick Countries under What to block and list them by their two-letter codes, such as CN, RU. It works without an account, reads where the visitor's address is rather than where their browser says they are, and tells a refused visitor the site isn't available in their country. VPNs and proxies are how visitors get round a country block, so it works best beside them.

= How many checks will my site use? =

One per address per six hours, only in the areas you turn on. Sign-in, sign-up and comments use few; protecting every page uses one for each new visitor.

= Does it slow pages down? =

An address already looked up costs no request at all, and a new one waits at most 2.5 seconds for VPNDetection before the visitor is let through. Areas you leave off cost nothing.

= Is it GDPR friendly? =

It sends visitors' IP addresses to VPNDetection for the areas you turn on, and a user agent naming a crawler where an area blocks forged crawlers, keeps the answers for six hours, and records the visitors it acts on, with their address, for 30 days by default. It adds a suggested paragraph to your privacy policy under Settings > Privacy.

== Screenshots ==

1. What to block, and where.
2. The Activity tab.
3. A held WooCommerce order and its note.

== Changelog ==

= 1.8.0 =
* New under Checkout, off until you tick it: Let phone carrier addresses past the proxy signals, so one buyer's proxy app doesn't hold the orders of everybody on the same phone network address. It takes a paid plan that includes it, and a carrier's home internet passes too.
* At checkout, Hosting and cloud servers no longer catches an order from a VPN. To keep stopping those, tick VPNs.

= 1.7.4 =
* The bundled VPNDetection library is up to date. It refuses an API address written so that your key would go to another host.

= 1.7.3 =
* An administrator on a VPN is no longer refused at the PayPal button of a Formidable form.

= 1.7.2 =
* In a WPForms or Formidable form with a PayPal button, a buyer who passed is no longer refused after PayPal billed them, on a site where another plugin has changed how WordPress sends its answers.
* Staff who edit a Formidable Forms entry on the site itself are no longer checked as visitors.
* A rule on a crawler's name catches one more forged user agent, such as GPTBot-http://x.example.

= 1.7.1 =
* Three more crawlers are known by name.

= 1.7.0 =
* Contact forms now covers Forminator, Ninja Forms and Formidable Forms. If you already have it on, their entries are checked as soon as you update.
* In a WPForms or Formidable form with a PayPal button, a buyer you refuse is told before PayPal opens. A buyer refused after approving a subscription there was billed for a form you never got.
* If you refuse visitors when a check fails, they are now asked to try again in a minute, even where you wrote a message of your own.
* With Forged crawlers on, your own rule that asks for a crawler by its name catches two more kinds of user agent that got by.

= 1.6.18 =
* A very long user agent is now read in a few milliseconds where the plugin looks for a crawler's name in it.
* Five more crawlers are known by name.

= 1.6.17 =
* With Forged crawlers on, your own rule that asks for a crawler by its name now catches four kinds of user agent that got by: a name cut in two at the 1,024th character, Yeti, a link to a page such as robots.html, and a second crawler named far behind the first.
* Your API key stays out of PHP's error dumps, and four more crawlers are known by name.

= 1.6.16 =
* Eight more crawlers are known by name.

= 1.6.15 =
* Where your own code replaces an area's rule and asks for a forged crawler by its name, such as Googlebot, it now catches every one. Those that VPNDetection hadn't been asked about got in.
* The warning about a proxy that sets only X-Real-IP stays on the Dashboard if you choose X-Forwarded-For under Advanced, since a visitor can write that header there.

= 1.6.14 =
* Forged crawlers catches a visitor who hides a crawler's name behind a stray byte, in angle brackets, inside a link or far into a long user agent. These got in before.
* Where your own code replaces an area's rule, forged crawlers are refused only if that rule asks for them.

= 1.6.13 =
* If your own proxy, such as an nginx, tells WordPress the visitor's address in X-Real-IP and sets no X-Forwarded-For, the Dashboard now says so. Until you choose X-Real-IP under Advanced, a visitor can send the other header and pick the address that is checked.
* Forged crawlers refuses each of several that arrive at once from one address, and a visitor who says Googlebot, Bingbot, Applebot or DuckDuckBot from an address those companies don't publish. Some got in before.
* The warning about Cloudflare's header no longer shows on a site that names the visitor with its own filter.
* The bundled VPNDetection PHP library is now 5.4.0.

= 1.6.12 =
* Checks IPv6 visitors on a site whose Cloudflare zone has Pseudo IPv4 set to overwrite headers. None of them were checked.
* The Dashboard and the Plugins screen say when your own request carried Cloudflare's header and the plugin doesn't believe it, and which setting fits your load balancer.
* PHP's error log says when VPNDetection refuses the API key, once a minute at most.
* A `vpndetection_cache_ttl` filter that returns 0 keeps answers for a second. It stopped every check.
* The bundled VPNDetection PHP library is now 5.3.0.

= 1.6.11 =
* Fixes a critical error on sites whose paid plan answers which addresses run a web server, as an office's, a home router's or a VPN's can. A visitor from one got WordPress's error page in every area that was on, even on Log only.
* Any fault inside a check now counts as a failed check: the visitor is let through, or refused if you chose that under Advanced, and PHP's error log says what broke.

= 1.6.10 =
* Closes a way past the plugin on a site behind its own proxy, such as nginx or a hosting panel's: a visitor could send Cloudflare's header and choose the address that was checked.
* If your site is behind Cloudflare and then a load balancer that adds its own public address, as Google Cloud's does, set Visitor address under Advanced to Behind Cloudflare.

= 1.6.9 =
* Checks visitors again on a site whose proxy sits on a link-local IPv6 address. The plugin couldn't read that address, so it checked no one.
* Knows 14 more crawlers by name, so Forged crawlers catches visitors posing as more of them.
* Keeps nothing in the database for a private address that claims to be a crawler.

= 1.6.8 =
* Reads an IPv6 address that carries a network zone as the address alone.

= 1.6.7 =
* Knows 12 more crawlers by name, so Forged crawlers catches visitors posing as more of them.

= 1.6.6 =
* Knows 24 more crawlers by name, so Forged crawlers catches visitors posing as more of them.

= 1.6.5 =
* Declares WooCommerce 11.4 tested, so WooCommerce no longer warns that the plugin is untested with it.

= 1.6.4 =
* Takes Guzzle 8.8.1, the HTTP client the plugin ships, which fixes a security advisory.

= 1.6.3 =
* The listing is now named VPNDetection – VPN & Proxy Blocker, so searches for a VPN blocker or VPN detection find it. Nothing in the plugin changed.

= 1.6.2 =
* When a check fails and the site refuses visitors, the refusal now says the connection couldn't be checked, where it told every visitor to turn off a VPN.
* A privacy relay such as Cloudflare WARP is no longer refused as a proxy: a relay counts as a relay alone, as it already did for hosting.
* The settings now know what each paid plan answers: a ticked signal your plan doesn't answer is badged, and Proxy sightings warns when your plan can't count them. The readme and settings say what a free key checks.

= 1.6.1 =
* Takes Guzzle 8.6.4, the HTTP client the plugin ships, which fixes five security advisories.

= 1.6.0 =
* Contact forms now include Fluent Forms: a submission the plugin refuses gets the form's own error with your message, before Fluent Forms stores the entry or sends its notification.

= 1.5.7 =
* Without an account, the plugin checks for VPNs on only some lookups, and the settings and this page now say so: a free key keeps the VPN check. Check my address says when its answer had no VPN flag, rather than calling the address not a VPN.

= 1.5.6 =
* The notice for a PHP older than 8.2 shows on the Dashboard and Plugins screens, to whoever manages plugins.

= 1.5.5 =
* The settings page sends your own address to VPNDetection only when you click Check my address.

= 1.5.4 =
* If the activity table cannot be created on activation, the plugin tries again on the next request.

= 1.5.3 =
* Tested up to WordPress 7.2.

= 1.5.2 =
* The bundled VPNDetection PHP library is now 5.2.3.

= 1.5.1 =
* The bundled VPNDetection PHP library is now 5.2.2.

= 1.5.0 =
* ISP proxies are a signal of their own, beside datacenter proxies, and off until you turn them on. They need a paid plan.
* The account card counts a free account's checks against its organization's monthly quota, to the date it resets.
* The bundled VPNDetection PHP library is now 5.2.1.

= 1.4.1 =
* The bundled VPNDetection PHP library is now 5.1.0.

= 1.4.0 =
* Once your organization's checks with every signal are used, a free key's for the day or a paid plan's for its period, each check fails until they reset: visitors are let through unchecked, or refused if you chose that under Advanced. The settings, the Dashboard and the Plugins screen say which, and PHP's error log notes it once a minute. The bundled VPNDetection PHP library is now 5.0.0.
* A free site past its day's checks is no longer told it reached an overage cap.

= 1.3.6 =
* Past a free key's checks with every signal for the day, checks go on as the account card says: the bundled VPNDetection PHP library is now 4.23.0, which reads those answers, where 1.3.5 let every visitor through and showed a lookup error in the settings.
* The account card names what checks go on with until the reset: Tor, privacy relays and countries.
* Without an account, once a day's checks are used, the notice says to connect a free account in Settings > VPNDetection.

= 1.3.5 =
* The account card counts a free key's checks with every signal today and says when they reset. Once they are used, it says checks go on with the core signals until then.
* The settings and readme describe checking without an account and with a free key more plainly, and link the plans. A signal that needs every answer is badged Paid plan or free key.

= 1.3.4 =
* Hosting now needs a paid plan or the trial, since VPNDetection's free plan no longer answers the type of network an address belongs to. Without an account the plugin checks for VPNs, Tor, privacy relays and countries.
* The bundled VPNDetection PHP library is now 4.22.0, which reads the free plan's answer without the network's type.

= 1.3.3 =
* The bundled VPNDetection PHP library is now 4.21.1. Forged crawlers sends a user agent for the crawlers that library names, and no others.

= 1.3.2 =
* Forged crawlers sends a visitor's user agent only when it names a crawler, never a browser's, for at most four crawler user agents per address every six hours. A crawler an address claims past those is refused if one before it was.

= 1.3.1 =
* The bundled VPNDetection PHP library is now 4.20.1. Nothing about how the plugin works changes.

= 1.3.0 =
* New signal, Forged crawlers, on a paid plan or the trial: refuse a client whose user agent claims a crawler, such as Googlebot, from an address that crawler doesn't use. While an area blocks it, each check sends the visitor's user agent with their address. It's off until you tick it.

= 1.2.3 =
* The settings page says a paid plan checks every signal on every visit: VPNDetection sells one, at the quota you pick.

= 1.2.2 =
* The account card counts the free plan's trial as VPNDetection now runs it: every signal for 14 days from your first check, up to 250,000 checks, and the day it ends. Once it has ended, it says so.

= 1.2.1 =
* A rule returned from the `vpndetection_condition` filter that names a list in the answer, such as a public proxy's protocols, now matches when any item in it does. The bundled VPNDetection PHP library is now 4.20.0.

= 1.2.0 =
* On a paid plan or the trial, any search engine's crawler whose operator vouches for its address is never refused from your pages, beside Google's, Bing's, Apple's and DuckDuckGo's published addresses, which pass on every plan.
* The bundled VPNDetection PHP library is now 4.19.0. Nothing about how the plugin works changes.

= 1.1.1 =
* The account card counts the free plan's trial of every signal by the month, as VPNDetection now does, and says the day it resets.
* The bundled VPNDetection PHP library is now 4.18.0. Nothing about how the plugin works changes.

= 1.1.0 =
* New signal, Mail servers, on a paid plan or the trial: refuse visitors whose address runs a mail server. Home and mobile connections can't, so such a visit comes from a server, a script or a hijacked machine. It's off until you tick it.

= 1.0.15 =
* The settings screen no longer states how many checks a connected free account tries each day. The pricing page says what the trial includes.
* Once your account's trial resets or its overage cap is raised, checks see every signal again within a minute, where they could wait up to six hours. The bundled VPNDetection PHP library is now 4.17.0.

= 1.0.14 =
* The bundled VPNDetection PHP library is now 4.16.1, which documents one more refusal from the database downloads, a service the plugin doesn't use. Nothing about how the plugin works changes.

= 1.0.13 =
* The account card names your plan as VPNDetection names it.
* Past your organization's overage cap, checks get the free plan's signals, uncharged, until the period resets or the cap is raised in Billing. The plugin now says so on its settings, the Dashboard and the Plugins screen, instead of reporting those signals as missing from your plan.

= 1.0.12 =
* The bundled VPNDetection PHP library is now 4.15.0, which says on every answer whether the address is private or reserved, and names each provider beside its ID. Nothing about how the plugin works changes.

= 1.0.11 =
* The Activity tab names the provider of a visitor's latest verdict when their signals change within the hour, rather than the first one's.

= 1.0.10 =
* A visitor on iCloud Private Relay or another privacy relay is no longer refused as hosting where an area blocks hosting networks: a relay counts as a relay alone, and relays are let in by default.

= 1.0.9 =
* Tested with WooCommerce 11.3.
* The bundled VPNDetection PHP library is now 4.14.1, which says what a lookup without a key answers and marks an answer once the free plan's daily trial is spent. Nothing about how the plugin works changes.

= 1.0.8 =
* The account card names your plan Unlimited, VPNDetection's free plan, and counts today's checks with every signal out of its 100 a day.

= 1.0.7 =
* Without an account the plugin checks for VPNs, Tor, privacy relays, countries and hosting with no cap; a connected account tries every signal, the proxies included, on its first 100 checks each day, and a paid plan checks every signal on every visit.

= 1.0.6 =
* Without an account the plugin now checks for Tor, privacy relays, countries and hosting as well as VPNs, and a free account adds every proxy. The settings say which signals need an account, and that counting a proxy's sightings needs a paid plan.
* Checking without an account is for non-commercial sites: a store or any other business connects a free account.

= 1.0.5 =
* The bundled VPNDetection PHP library is now 4.12.0, which lets a database download name a build. The plugin downloads nothing, so nothing about how it works changes.

= 1.0.4 =
* Bing's crawler is never refused from its newest published address block, 52.130.224.112/28.

= 1.0.3 =
* The bundled VPNDetection PHP library is now 4.11.3, which refuses a bad retry count or concurrency set on a single call. Nothing about how the plugin works changes.

= 1.0.2 =
* The bundled VPNDetection PHP library is now 4.11.2, which reads a date and time written in lowercase. Nothing about how the plugin works changes.

= 1.0.1 =
* The bundled VPNDetection PHP library is now 4.11.1. Nothing about how the plugin works changes.

= 1.0.0 =
* First release.

== External services ==

This plugin uses the VPNDetection API, run by VPNDetection ([vpndetection.io](https://vpndetection.io/?utm_source=wordpress-org&utm_medium=referral&utm_campaign=listing)), to tell what kind of network an IP address belongs to.

* When a visitor uses an area you turned on (signs in, creates an account, asks for a password reset, comments, sends a contact form, places an order or opens a protected page), the plugin sends the visitor's IP address, with your API key if you added one, to https://api.vpndetection.io. The answer is kept on your site for six hours, so the same address is not sent again within that time. While an area blocks forged crawlers, a user agent naming a crawler is sent with the address, for at most four such user agents per address in six hours, and the answer is kept for that address and user agent.
* When you click Check my address on the plugin's settings page, it sends your own IP address the same way. Opening that page reads your plan and usage with your API key.
* When you click Connect with VPNDetection, the plugin asks https://api.vpndetection.io for a sign-in code and opens [app.vpndetection.io](https://app.vpndetection.io/?utm_source=wordpress-org&utm_medium=referral&utm_campaign=listing) in your browser, where you sign in and pick an API key, which is then sent back to your site.

VPNDetection's terms of service: [vpndetection.io/terms](https://vpndetection.io/terms?utm_source=wordpress-org&utm_medium=referral&utm_campaign=listing). Its privacy policy: [vpndetection.io/privacy](https://vpndetection.io/privacy?utm_source=wordpress-org&utm_medium=referral&utm_campaign=listing).
