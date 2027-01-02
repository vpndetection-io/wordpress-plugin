# Changelog

What each release changed for you, newest first. Each line is a commit's summary, linked to its full description and diff.

## 1.8.0 - 2027-01-02

### Features

- Tick **Let phone carrier addresses past the proxy signals** under **Checkout** when buyers on a phone network are held or refused because one of them runs a proxy. No proxy signal then counts there on an address that VPNDetection confirms is a carrier's, its home internet connections included. It starts off, and takes a paid plan that includes it ([`18b31fb`](https://github.com/vpndetection-io/wordpress-plugin/commit/18b31fb009f16106716f80ffc6965cbbee72774d)) ([`9b9f136`](https://github.com/vpndetection-io/wordpress-plugin/commit/9b9f1368f2b9aa6b5b964acb3e6ab7004d560147))

### Fixes

- Leave a VPN to the **VPNs** signal at checkout. With **Hosting and cloud servers** ticked and **VPNs** not, an order from a VPN was still held or refused. Tick **VPNs** to keep stopping those ([`18b31fb`](https://github.com/vpndetection-io/wordpress-plugin/commit/18b31fb009f16106716f80ffc6965cbbee72774d))

## 1.7.4 - 2026-12-31

### Fixes

- Bundle vpndetection 5.5.2, which refuses an API address whose backslash or tab would send your key to another host ([`36bac33`](https://github.com/vpndetection-io/wordpress-plugin/commit/36bac33f65a59b19084f1903f6b38ed78176c546))

## 1.7.3 - 2026-12-30

### Fixes

- Leave staff alone at a Formidable form's PayPal button. An administrator on a VPN was refused there, though the form itself took their entry ([`a97dba0`](https://github.com/vpndetection-io/wordpress-plugin/commit/a97dba0f7fd984e13ba58312233730fda8701ce9), [`5d38729`](https://github.com/vpndetection-io/wordpress-plugin/commit/5d3872949140202cc0d80d603bb37ddd30c3b1aa))

## 1.7.2 - 2026-12-29

### Fixes

- Take the entry of a PayPal buyer who passed, on a site where another plugin or a theme has taken WordPress's own output flush away. They could be refused after PayPal had billed them ([`a010db3`](https://github.com/vpndetection-io/wordpress-plugin/commit/a010db39fd84982a0a10aa0d0af209a3692b5a0e)) ([`73ca82a`](https://github.com/vpndetection-io/wordpress-plugin/commit/73ca82acd70edd10884d3da2f4227064074383b6))
- Leave alone the entries that staff edit on the site itself in Formidable Forms, which were checked as a visitor's ([`a010db3`](https://github.com/vpndetection-io/wordpress-plugin/commit/a010db39fd84982a0a10aa0d0af209a3692b5a0e)) ([`73ca82a`](https://github.com/vpndetection-io/wordpress-plugin/commit/73ca82acd70edd10884d3da2f4227064074383b6))
- Name `GPTBot` in a user agent such as `GPTBot-http://x.example`, which got past a rule on that crawler ([`95eebbc`](https://github.com/vpndetection-io/wordpress-plugin/commit/95eebbc2c8579fbfff6d64dd165d2f5d481261d7))

## 1.7.1 - 2026-12-29

### Fixes

- Bundle vpndetection 5.5.1, which knows three more crawlers by name ([`39b513d`](https://github.com/vpndetection-io/wordpress-plugin/commit/39b513d12e1cd851143d03b6bff00a121544ed9a))

## 1.7.0 - 2026-12-28

### Features

- Check entries in Forminator, Ninja Forms and Formidable Forms. If Contact forms is already on, theirs are checked from this version on ([`a1ee75e`](https://github.com/vpndetection-io/wordpress-plugin/commit/a1ee75ea879e798f30db8c590161f60306f9b099))

### Fixes

- Refuse a buyer before PayPal opens, in WPForms and Formidable Forms. A buyer refused after approving a subscription was billed for a form you never got, in WPForms since 1.0.0 ([`438f5df`](https://github.com/vpndetection-io/wordpress-plugin/commit/438f5df4e5a248b56d8307e9420d1066842cf1db)), ([`1a4d4ee`](https://github.com/vpndetection-io/wordpress-plugin/commit/1a4d4ee0275bac21acdeb438a71cef51d7fe078f)), ([`a76a7ed`](https://github.com/vpndetection-io/wordpress-plugin/commit/a76a7edd83da2befb858acbeeb4923617b31721b))
- Ask a visitor who couldn't be looked up to try again in a minute, whatever your own message says ([`a7850bb`](https://github.com/vpndetection-io/wordpress-plugin/commit/a7850bb563bf8829c40545b2f997b1320a742527))
- Give a `vpndetection_condition` rule the name `GPTBot` for a forged `GPTBot.x_bot`, and `SpecificFeeds` where another crawler is named beside it. Both got past a rule on the name ([`0ff3a9b`](https://github.com/vpndetection-io/wordpress-plugin/commit/0ff3a9bcdcd5b38687962be35a7242cddc6f988d))

## 1.6.18 - 2026-12-28

### Fixes

- Read a very long user agent in a few milliseconds when looking for a crawler's name in it. One a visitor had padded took far longer ([`73b1693`](https://github.com/vpndetection-io/wordpress-plugin/commit/73b1693e569ed891bbe3e0102e852ddd348ab4f5)), ([`9f4781d`](https://github.com/vpndetection-io/wordpress-plugin/commit/9f4781dd4962df1391d85e6f62a776e8de0679eb))
- Bundle `vpndetection/vpndetection` 5.5.0, which knows five more crawlers ([`504a1e7`](https://github.com/vpndetection-io/wordpress-plugin/commit/504a1e76786f990b3b337245fd6939de5d0c6a5f)), ([`9f4781d`](https://github.com/vpndetection-io/wordpress-plugin/commit/9f4781dd4962df1391d85e6f62a776e8de0679eb))

## 1.6.17 - 2026-12-27

### Fixes

- Give a `vpndetection_condition` rule the right crawler name for four kinds of user agent, which got past a rule on the name: one cut in two at the 1,024th character, `Yeti/1.1`, one with a link such as `/robots.html`, and one with a bare `bot` far behind it ([`8e9e31b`](https://github.com/vpndetection-io/wordpress-plugin/commit/8e9e31b1806640830829c94be7b8f3a7b75616b6)), ([`dcad2f5`](https://github.com/vpndetection-io/wordpress-plugin/commit/dcad2f55ec5a071b1bdd1488857553e43ad3d387))
- Bundle `vpndetection/vpndetection` 5.4.3, which keeps your API key out of error dumps and knows four more crawlers ([`31a9ebd`](https://github.com/vpndetection-io/wordpress-plugin/commit/31a9ebdeb2e0fceea9344dcad1c267e3961d23ae))

## 1.6.16 - 2026-12-26

### Fixes

- Bundle `vpndetection/vpndetection` 5.4.1, which knows eight more crawlers ([`634bbb4`](https://github.com/vpndetection-io/wordpress-plugin/commit/634bbb4a5aa4608cfcdfd3d1882e437c09b968da))

## 1.6.15 - 2026-12-26

### Fixes

- Catch a forged crawler that no lookup carried by a `vpndetection_condition` rule that asks for its name, `Googlebot` or any other. It got in before ([`9ea7264`](https://github.com/vpndetection-io/wordpress-plugin/commit/9ea726458aadb083cc80d132da09413dd20f9539)), ([`bffb930`](https://github.com/vpndetection-io/wordpress-plugin/commit/bffb930a14737d9e7d4f5ce461c97e196a9904c8))
- Go on warning about a proxy that sets only `X-Real-IP` where `X-Forwarded-For` is chosen under Advanced: a visitor can still pick the address that is checked ([`6ed7054`](https://github.com/vpndetection-io/wordpress-plugin/commit/6ed70540a2ed6293fa429c30f9d442d52aea43ba))

## 1.6.14 - 2026-12-25

### Fixes

- With Forged crawlers on, see a crawler's name that a client hides behind a stray byte, in angle brackets or inside a link ([`e20d84f`](https://github.com/vpndetection-io/wordpress-plugin/commit/e20d84f764cb5b8b562fed4dfe7b2d89e3e45eb9))
- See any crawler named after the first 1,024 characters of a user agent, whatever name comes first, and one that starts just before them ([`e20d84f`](https://github.com/vpndetection-io/wordpress-plugin/commit/e20d84f764cb5b8b562fed4dfe7b2d89e3e45eb9)), ([`30ae4d6`](https://github.com/vpndetection-io/wordpress-plugin/commit/30ae4d64b6621af879988b01592827c9ec74d500))
- Leave forged crawlers alone where your own `vpndetection_condition` rule doesn't ask for them. One that no lookup had carried was refused all the same ([`e20d84f`](https://github.com/vpndetection-io/wordpress-plugin/commit/e20d84f764cb5b8b562fed4dfe7b2d89e3e45eb9)), ([`30ae4d6`](https://github.com/vpndetection-io/wordpress-plugin/commit/30ae4d64b6621af879988b01592827c9ec74d500))

## 1.6.13 - 2026-12-25

### Fixes

- Say on the Dashboard when your own proxy sets `X-Real-IP` and no `X-Forwarded-For`. A visitor could then send an `X-Forwarded-For` of their own and choose the address that was checked, until you name `X-Real-IP` as the header under Advanced ([`078d846`](https://github.com/vpndetection-io/wordpress-plugin/commit/078d84621aee534af0f1c75fcd4131f74d685bd0))
- With Forged crawlers on, refuse each of several that arrive at once from one address: some got in without a verdict ([`078d846`](https://github.com/vpndetection-io/wordpress-plugin/commit/078d84621aee534af0f1c75fcd4131f74d685bd0))
- Refuse a visitor who says Googlebot, Bingbot, Applebot or DuckDuckBot from an address their owners don't publish, once the address has used its four lookups with a crawler's name ([`078d846`](https://github.com/vpndetection-io/wordpress-plugin/commit/078d84621aee534af0f1c75fcd4131f74d685bd0))
- Refuse a user agent that hides its crawler's name after 1,024 other characters ([`078d846`](https://github.com/vpndetection-io/wordpress-plugin/commit/078d84621aee534af0f1c75fcd4131f74d685bd0)), ([`d969525`](https://github.com/vpndetection-io/wordpress-plugin/commit/d969525338fb50eeffe9458602899313f9d76936))
- Show no warning about Cloudflare's header where your site's own `vpndetection_client_ip` filter names the visitor ([`078d846`](https://github.com/vpndetection-io/wordpress-plugin/commit/078d84621aee534af0f1c75fcd4131f74d685bd0)), ([`d969525`](https://github.com/vpndetection-io/wordpress-plugin/commit/d969525338fb50eeffe9458602899313f9d76936))
- Bundle `vpndetection/vpndetection` 5.4.0 ([`078d846`](https://github.com/vpndetection-io/wordpress-plugin/commit/078d84621aee534af0f1c75fcd4131f74d685bd0))

## 1.6.12 - 2026-12-24

### Fixes

- Check IPv6 visitors on a site whose Cloudflare zone has Pseudo IPv4 set to overwrite headers: none of them were ([`b83f350`](https://github.com/vpndetection-io/wordpress-plugin/commit/b83f3504fa8eea460973e87627f18c8e9cf2cb0f))
- Say on the Dashboard and the Plugins screen when your own request carried Cloudflare's header and the plugin doesn't believe it, and which setting fits your load balancer ([`b83f350`](https://github.com/vpndetection-io/wordpress-plugin/commit/b83f3504fa8eea460973e87627f18c8e9cf2cb0f)), ([`d28fd46`](https://github.com/vpndetection-io/wordpress-plugin/commit/d28fd4647292789582dbc8fb173df134a8232113))
- Say in PHP's error log when VPNDetection refuses the API key, once a minute at most ([`b83f350`](https://github.com/vpndetection-io/wordpress-plugin/commit/b83f3504fa8eea460973e87627f18c8e9cf2cb0f))
- Keep answers for a second where a `vpndetection_cache_ttl` filter returns 0, which stopped every check ([`d28fd46`](https://github.com/vpndetection-io/wordpress-plugin/commit/d28fd4647292789582dbc8fb173df134a8232113))
- Bundle `vpndetection/vpndetection` 5.3.0 ([`b83f350`](https://github.com/vpndetection-io/wordpress-plugin/commit/b83f3504fa8eea460973e87627f18c8e9cf2cb0f))

## 1.6.11 - 2026-12-23

### Fixes

- Fix the critical error for visitors whose address runs a web server, on a paid plan that answers which addresses do ([`3c50d92`](https://github.com/vpndetection-io/wordpress-plugin/commit/3c50d92965a145e8909dc8e46313785704c963ea))
  - Every area that was on showed it, even on Log only, to visitors on a VPN and off one.
- Count any fault inside a check as a failed check: the visitor is let through, or refused if you chose that, and PHP's error log says what broke ([`a0e6fee`](https://github.com/vpndetection-io/wordpress-plugin/commit/a0e6fee57975395554c5e55c789c7f1c1d87d8a9), [`4126280`](https://github.com/vpndetection-io/wordpress-plugin/commit/41262802f6e795a153d507055a4c39d5ce29f621), [`bbad9cb`](https://github.com/vpndetection-io/wordpress-plugin/commit/bbad9cb22f93c78add715ce94c49eba3343e6fe9))
- Say "unknown address" in Activity and order notes where a check failed before it had one ([`624b64c`](https://github.com/vpndetection-io/wordpress-plugin/commit/624b64ca62356023fee58444a51a4cfb472a6210))

## 1.6.10 - 2026-12-23

### Fixes

- Believe `CF-Connecting-IP` only from Cloudflare on a site behind its own proxy, where a visitor could send one to choose the address checked ([`f5202d4`](https://github.com/vpndetection-io/wordpress-plugin/commit/f5202d43dae87965ce76fc56831db1eb7b6adb69))
  - If your site is behind Cloudflare and then a load balancer that adds its own public address, as Google Cloud's does, set Visitor address under Advanced to Behind Cloudflare. Until then every visitor looks like the load balancer.
- Say on the settings page when a Cloudflare header was passed over, and what to set ([`bb1fdfa`](https://github.com/vpndetection-io/wordpress-plugin/commit/bb1fdfaf9c0adea9d807f138f9f59bddac63aaf7))

## 1.6.9 - 2026-12-23

### Fixes

- Read a proxy's zoned IPv6 address, and keep no record of private ones ([`8701e31`](https://github.com/vpndetection-io/wordpress-plugin/commit/8701e31ef2a8ec7152586fff49f4b308cbd94fe3))
- Bundle vpndetection 5.2.7 ([`aed905e`](https://github.com/vpndetection-io/wordpress-plugin/commit/aed905e407017a3a7d3c507c0879c6e4a81edb48))
- Settings: say what the Tor check covers ([`546649b`](https://github.com/vpndetection-io/wordpress-plugin/commit/546649bee40b8d1322aec53080d05e7f4b9aadf0))

## 1.6.8 - 2026-12-22

### Fixes

- Bundle vpndetection 5.2.6 ([`0307961`](https://github.com/vpndetection-io/wordpress-plugin/commit/03079610ea72080b8f025c7d3e42bf0064fdabcb))

## 1.6.7 - 2026-12-21

### Fixes

- Bundle vpndetection 5.2.5 ([`9ac0a28`](https://github.com/vpndetection-io/wordpress-plugin/commit/9ac0a289f94d1fec35461914f43a5e786e2a8424))

## 1.6.6 - 2026-12-19

### Fixes

- Bundle vpndetection 5.2.4 ([`5d89970`](https://github.com/vpndetection-io/wordpress-plugin/commit/5d8997017e789dcfdc772b1ff20dc70bf346372d))

## 1.6.5 - 2026-12-18

### Fixes

- Declare WooCommerce 11.4 tested ([`a897bca`](https://github.com/vpndetection-io/wordpress-plugin/commit/a897bca36aae6920e82e9b895b860cf4c34eadd1))

## 1.6.4 - 2026-12-17

### Fixes

- Take Guzzle 8.8.1, which fixes a security advisory ([`e2088fe`](https://github.com/vpndetection-io/wordpress-plugin/commit/e2088fe6895a12c56e708d40c9ccc998bb3bbd8a))

## 1.6.3 - 2026-12-16

### Fixes

- Name it a VPN and proxy blocker, and open on VPN detection ([`e62f14f`](https://github.com/vpndetection-io/wordpress-plugin/commit/e62f14f8c3bc3f34c4ed696fb6657746b1a79800))

## 1.6.2 - 2026-12-15

### Fixes

- Tell a visitor a failed check failed, not that they are on a VPN ([`1442bc7`](https://github.com/vpndetection-io/wordpress-plugin/commit/1442bc779c3115dfd6bc4b58c3677e6b4f66ee32))
- Judge a privacy relay as a relay, even where proxies were seen on it ([`6572583`](https://github.com/vpndetection-io/wordpress-plugin/commit/6572583e01d8b5021b568f92d8e094aa24f0ce1f))
- Read the API's three paid tiers, each answering more signals ([`7a2e700`](https://github.com/vpndetection-io/wordpress-plugin/commit/7a2e700310f150eebaddbd17d23b2756be6dfe97))

## 1.6.1 - 2026-12-14

### Fixes

- Take Guzzle 8.6.4, which fixes five security advisories ([`77a9a1f`](https://github.com/vpndetection-io/wordpress-plugin/commit/77a9a1fe9eea4df1cafc1a05ad3061d2a18fb5da))

## 1.6.0 - 2026-12-14

### Features

- Check Fluent Forms submissions in the Contact forms area ([`a9a21f5`](https://github.com/vpndetection-io/wordpress-plugin/commit/a9a21f581e09077823ebc7d20249998ac7396739))

## 1.5.7 - 2026-12-13

### Fixes

- Say a site without an account checks for VPNs on only some lookups ([`965375f`](https://github.com/vpndetection-io/wordpress-plugin/commit/965375fd0c515e8e5cc70ba12e382173b7a54488))

## 1.5.6 - 2026-12-10

### Fixes

- Show the PHP notice only to those who can act on it ([`8ad3b66`](https://github.com/vpndetection-io/wordpress-plugin/commit/8ad3b6691fa1d8b7f84ff85f2c39db1b7ac455d2))

## 1.5.5 - 2026-12-09

### Fixes

- Check the administrator's address only when they ask ([`c39f848`](https://github.com/vpndetection-io/wordpress-plugin/commit/c39f8484b42aed66fb17b77ae61fc392040c6b6a))

## 1.5.4 - 2026-12-09

### Fixes

- Retry the activity table when its creation fails ([`0c515e6`](https://github.com/vpndetection-io/wordpress-plugin/commit/0c515e62bc9c32eb10b201ca0381e58bf21e4b44))

## 1.5.3 - 2026-12-09

### Fixes

- Tested up to WordPress 7.2 ([`864c16d`](https://github.com/vpndetection-io/wordpress-plugin/commit/864c16d714e28b4a6f6749103a0db05db14a2b1b))
- Credit umanshahzad, the wordpress.org account that submits it ([`593d523`](https://github.com/vpndetection-io/wordpress-plugin/commit/593d523f9af217e33702043431667ff4c405a487))

## 1.5.2 - 2026-12-07

### Fixes

- Bundle vpndetection 5.2.3 ([`d11ecb1`](https://github.com/vpndetection-io/wordpress-plugin/commit/d11ecb1a19aca75691da9d631f61c3a30ce344ed))

## 1.5.1 - 2026-12-06

### Fixes

- Bundle vpndetection 5.2.2 ([`9741314`](https://github.com/vpndetection-io/wordpress-plugin/commit/97413143228f782c59d4b97778d06815874fc2fc))

## 1.5.0 - 2026-12-05

### Features

- ISP proxies, a signal of their own, on vpndetection 5.2.1 ([`58a5ac1`](https://github.com/vpndetection-io/wordpress-plugin/commit/58a5ac1bdb09c664d0dc6cc9ac63ac439914362d))

### Fixes

- The free plan's quota in the account line, the notices and the README ([`29f138d`](https://github.com/vpndetection-io/wordpress-plugin/commit/29f138d94cf6a308a66ba7babcaeb6e6f8f7464d))

## 1.4.1 - 2026-11-30

### Fixes

- Bundle vpndetection 5.1.0, which names a capped answer's exception ([`7fb57e4`](https://github.com/vpndetection-io/wordpress-plugin/commit/7fb57e416b201528e0a283aea05d078a8e31a3e4))

## 1.4.0 - 2026-11-29

### Breaking changes

- Bundle vpndetection 5.0.0: a capped check fails, with a notice and a log ([`f54f236`](https://github.com/vpndetection-io/wordpress-plugin/commit/f54f236099d304e4a324f80aeb67df7422ad1cc3))
  - Once your organization's checks with every signal are used, a free key's for the day or a paid plan's for its period, each check fails until they reset: visitors are let through unchecked, or refused where the site fails closed. The settings, Dashboard and Plugins screens say which, and what happens to visitors meanwhile, and PHP's error log notes it once a minute.

## 1.3.6 - 2026-11-29

### Fixes

- Past the day's full checks, the account card names what checks go on with ([`763a581`](https://github.com/vpndetection-io/wordpress-plugin/commit/763a58154c6e0ec307e568260e56bec81737e82e))
- Without a key, a spent day's notice says to connect a free account ([`271b5dc`](https://github.com/vpndetection-io/wordpress-plugin/commit/271b5dccd15da898080a7a2723b36419f891c283))
- Bundle vpndetection 4.23.0, which reads an answer without is_vpn ([`ac9c779`](https://github.com/vpndetection-io/wordpress-plugin/commit/ac9c77988acee15517e3ea96ed38528196ee5258))

## 1.3.5 - 2026-11-28

### Fixes

- Count a free key's day of full answers on the account card ([`3c5e908`](https://github.com/vpndetection-io/wordpress-plugin/commit/3c5e9086267a5fb813ba4b6558950c24c52dcb3a))
  - The card counts a free key's checks with every signal today and says when they reset, and once they are used, that checks go on with the core signals until then. The settings and readme describe checking without an account and with a free key more plainly, and a signal that needs every answer is badged Paid plan or free key.

## 1.3.4 - 2026-11-27

### Fixes

- Bundle vpndetection 4.22.0, which reads an answer without the network's type ([`9687bc7`](https://github.com/vpndetection-io/wordpress-plugin/commit/9687bc7e7f68b6509d79968024e884fe58fac2ed))
- Hosting needs a paid plan or the trial ([`6345a9d`](https://github.com/vpndetection-io/wordpress-plugin/commit/6345a9d657facbfc2f9ba3eb74f7f98973e29258))

## 1.3.3 - 2026-11-26

### Fixes

- Bundle vpndetection 4.21.1 and name crawlers by its terms ([`b33a531`](https://github.com/vpndetection-io/wordpress-plugin/commit/b33a5313c26c4455ae1f2ba6cd8ef6e435dcf91d))

## 1.3.2 - 2026-11-25

### Fixes

- Send only a crawler's user agent, at most four per address ([`e545e35`](https://github.com/vpndetection-io/wordpress-plugin/commit/e545e3552745e1dba3117ae66dc9cf90f91a2b52))

## 1.3.1 - 2026-11-25

### Fixes

- Bundle vpndetection 4.20.1, which changes only its docs ([`ec952bf`](https://github.com/vpndetection-io/wordpress-plugin/commit/ec952bf9ffb85a3970bacb465aafb6831cb38dab))

## 1.3.0 - 2026-11-25

### Features

- Refuse forged crawlers with a new signal, off until you tick it ([`3cc93a1`](https://github.com/vpndetection-io/wordpress-plugin/commit/3cc93a1fbf28ab51463fed470170c07916f243a1))
  - New signal, Forged crawlers, on a paid plan or the trial: refuse a client whose user agent claims a crawler, such as Googlebot, from an address that crawler doesn't use. While an area blocks it, each check sends the visitor's user agent with their address. It's off until you tick it.

## 1.2.3 - 2026-11-25

### Fixes

- Settings: a paid plan checks every signal, not paid plans ([`8d4f80f`](https://github.com/vpndetection-io/wordpress-plugin/commit/8d4f80fe114a9aa51ae53763f797223d7c54ea30))
  - The settings page says a paid plan checks every signal on every visit: VPNDetection sells one, at the quota you pick.

## 1.2.2 - 2026-11-24

### Fixes

- Count a free key's trial as its 14 days, not a month that resets ([`13fd5c4`](https://github.com/vpndetection-io/wordpress-plugin/commit/13fd5c4d02852c052db487132f0d1bf4a212ebf0))
  - The free plan tries every signal for 14 days from your first check, up to 250,000 checks. The account card counts them until the day the trial ends, and once it has ended, says so.

## 1.2.1 - 2026-11-24

### Fixes

- Bundle vpndetection 4.20.0: a filtered rule on a list matches any element ([`6e91a21`](https://github.com/vpndetection-io/wordpress-plugin/commit/6e91a21074a8130adf85ba25791f4a42647c3173))
  - A rule you return from the `vpndetection_condition` filter may name a member the answer holds as a list, such as a public proxy's protocols; it now matches when any element does, where it never matched before.

## 1.2.0 - 2026-11-23

### Features

- Never refuse a vouched-for search engine crawler from your pages ([`a0a89c5`](https://github.com/vpndetection-io/wordpress-plugin/commit/a0a89c512930506af49f65fcd7a35dd71034618a))
  - On a paid plan or the trial, the answer says whose bot an address is and whether its operator vouches for it. Google's, Bing's, Apple's and DuckDuckGo's published ranges still pass on every plan.

### Fixes

- Bundle vpndetection 4.19.0, which changes no call the plugin makes ([`31e8f3d`](https://github.com/vpndetection-io/wordpress-plugin/commit/31e8f3d114a767e6ab5d77cda0100ace2a7c8cb4))

## 1.1.1 - 2026-11-22

### Fixes

- Count a free key's trial by the month, with the day it resets ([`a490db1`](https://github.com/vpndetection-io/wordpress-plugin/commit/a490db1ecb795a31b104f81bd72a4c5be67ecc98))
- Bundle vpndetection 4.18.0, which changes no call the plugin makes ([`4e459f5`](https://github.com/vpndetection-io/wordpress-plugin/commit/4e459f55d23904d137659a5f3d90007ed8346238))

## 1.1.0 - 2026-11-21

### Features

- Block addresses that run a mail server, on a paid plan or the trial ([`6914b36`](https://github.com/vpndetection-io/wordpress-plugin/commit/6914b3636d22e9623bbf4af2331e1ca1673da94b))
  - Of the services, networks and routes a paid answer now names, only a mail server is a signal. SSH, web and DNS servers also answer from home routers, carrier, satellite and BitTorrent addresses are ordinary people's, and the relay and hosting signals already judge anycast space.

## 1.0.15 - 2026-11-20

### Fixes

- Settings and readme: the free trial without a count ([`ebc2295`](https://github.com/vpndetection-io/wordpress-plugin/commit/ebc2295566ccf2ef84dcfcc7930e209d6d22214a))
- Bundle vpndetection 4.17.0: a spent trial's answer is kept a minute, not six hours ([`cddb1bf`](https://github.com/vpndetection-io/wordpress-plugin/commit/cddb1bfdadad028720dc0b60071fcbd37a550ef2))

## 1.0.14 - 2026-11-19

### Fixes

- Bundle vpndetection 4.16.1, which changes no call the plugin makes ([`b4039f8`](https://github.com/vpndetection-io/wordpress-plugin/commit/b4039f8ca78bbdbf6078f90299bb67b13888a473))

## 1.0.13 - 2026-11-18

### Fixes

- Bundle vpndetection 4.16.0: the plan's own name, and the overage cap ([`6106cd2`](https://github.com/vpndetection-io/wordpress-plugin/commit/6106cd2f8df406ee15c72664d78132b8d9c84009))

## 1.0.12 - 2026-11-15

### Fixes

- Bundle vpndetection 4.15.0, which changes no call the plugin makes ([`fd4b87a`](https://github.com/vpndetection-io/wordpress-plugin/commit/fd4b87a3ef5634cdbab919f1537b60c83778a170))

## 1.0.11 - 2026-11-14

### Fixes

- Keep an Activity row's provider in step with its verdict ([`545265b`](https://github.com/vpndetection-io/wordpress-plugin/commit/545265b47f50c2aef976bb3a39dbb9f83bf294b9))

## 1.0.10 - 2026-11-14

### Fixes

- Judge a privacy relay by relay alone, even on a hosting network ([`6dcd218`](https://github.com/vpndetection-io/wordpress-plugin/commit/6dcd21822d428015986033eb66b5c302ac991aa0))

## 1.0.9 - 2026-11-12

### Fixes

- Bundle vpndetection 4.14.1, which changes no call the plugin makes ([`6ea72df`](https://github.com/vpndetection-io/wordpress-plugin/commit/6ea72dff15c4f0bb24f0186a89341d054c33bbd6))
- Declare WooCommerce 11.3 tested ([`8054a89`](https://github.com/vpndetection-io/wordpress-plugin/commit/8054a89517b5d8bd4c492f08d942807f59ccd699))

## 1.0.8 - 2026-11-11

### Fixes

- Name the free plan Unlimited on the account card, and count its daily trial ([`91da11e`](https://github.com/vpndetection-io/wordpress-plugin/commit/91da11e7d78ab32317eab5b3ba33cc1e9da9616b))

## 1.0.7 - 2026-11-11

### Features

- Gate the proxies on a paid plan, and name the Trial an account tries ([`a9b0963`](https://github.com/vpndetection-io/wordpress-plugin/commit/a9b09631458eb0d675cd98004864e682ef475cb7))

## 1.0.6 - 2026-11-11

### Features

- Check Tor, relays, countries and hosting without a key, proxies with a free one ([`ec87abc`](https://github.com/vpndetection-io/wordpress-plugin/commit/ec87abcfcabed84ab37fbd256d3ba0843c652346))
- Say that checking without an account is for non-commercial sites ([`17dd50f`](https://github.com/vpndetection-io/wordpress-plugin/commit/17dd50f4023ffc9bae9cbab07f2e9c1978b07b35))

## 1.0.5 - 2026-11-08

### Fixes

- Bundle vpndetection 4.12.0, which changes no call the plugin makes ([`0090269`](https://github.com/vpndetection-io/wordpress-plugin/commit/0090269f5038e4989a3053e58b51a13ebe35d6ab))

## 1.0.4 - 2026-11-06

### Fixes

- Never refuse Bingbot from 52.130.224.112/28 ([`3897a50`](https://github.com/vpndetection-io/wordpress-plugin/commit/3897a50438ee66e3525a6cf2311ca5bc1679bcc0))

## 1.0.3 - 2026-11-02

### Fixes

- Bundle vpndetection 4.11.3: a bad per-call retry count is refused ([`a72068d`](https://github.com/vpndetection-io/wordpress-plugin/commit/a72068d239a8516af72dfd6900d411cbbec68f55))

## 1.0.2 - 2026-10-30

### Fixes

- Bundle vpndetection 4.11.2: a lowercase t or z in a date-time is read ([`7f27300`](https://github.com/vpndetection-io/wordpress-plugin/commit/7f27300b86f551e86c34fe632d819f4b89b2c5b8))

## 1.0.1 - 2026-10-26

### Fixes

- Bundle vpndetection 4.11.1: re-pinned to the 2026.10.25 spec ([`de78bbe`](https://github.com/vpndetection-io/wordpress-plugin/commit/de78bbe99113a3f4c1697caf38dab901cdffff41))

## 1.0.0 - 2026-10-25

### Features

- Block VPNs, proxies, Tor and hosting networks across WordPress ([`3ed0afe`](https://github.com/vpndetection-io/wordpress-plugin/commit/3ed0afea4fd3b5ee0181d65efb46a5c324eed411))
- Countries, and hosting on the free plan by the network's type ([`acc75ba`](https://github.com/vpndetection-io/wordpress-plugin/commit/acc75ba43139bdeac823cb489efc073eedefdcd1))
