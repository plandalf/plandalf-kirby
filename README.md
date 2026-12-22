# Plandalf for Kirby

Add a Buy button, an inline Checkout or a Deadline timer to Kirby 5 or 6. The seller needs a [Plandalf account](https://plandalf.com). Checkouts are [Free for your first $2k in sales](https://plandalf.com/pricing).

## Install

Download `kirby-plandalf.zip` from the [latest release](https://github.com/plandalf/plandalf-kirby/releases/latest) and unzip it into `site/plugins`, so you have `site/plugins/kirby-plandalf/index.php`. Clear any existing page cache after installation or configuration changes.

## Add an element

In a Blocks field, choose **Plandalf Buy button**, **Plandalf inline Checkout** or **Plandalf Deadline timer**. Enter the slug from Plandalf. For a button, enter its text and use the CSS class your theme styles. The default class is `button`.

If your blueprint or global settings specify a custom fieldset list, append the names you want to that list. The plugin preserves custom lists.

```yaml
fieldsets:
  - text
  - plandalf-buy
  - plandalf-inline
  - plandalf-timer
```

Alternatively, put each KirbyTag on its own line in a field rendered with `kirbytext()`. Replace the example slugs.

```text
(plandalf-buy: workshop label: Book now class: btn primary frame: slideout mode: test)

(plandalf-inline: workshop mode: test)

(plandalf-timer: friday frame: banner)
```

Button frames are `modal` (default), `slideout`, `bottom` and `fullscreen`. Optional button attributes include `size` and `timer` (a Deadline timer slug). Timer frames are `inline` (default), `bar` and `banner`. A Checkout can override the site mode with `test` or `live`.

## Configuration and external script

These are the defaults in `site/config/config.php`. **Deadline timers need your shop’s own host**, such as `acme.plandalf.dev`. Use a subdomain of `plandalf.dev` without a scheme, port or path. Invalid hosts prevent script loading.

```php
<?php
return [
    'plandalf.checkout' => [
        'host' => 'admin.plandalf.dev',
        'mode' => 'live',
        'sitewide' => false
    ]
];
```

Visitors’ browsers load the asynchronous script `https://<host>/js/plandalf-sdk.js` once on HTML pages with a Plandalf element. Set `sitewide` to `true` to load it on every HTML page. The plugin makes no server requests to Plandalf and stores no credentials or account data. With Kirby’s page cache enabled, allow the configured script origin in your content security policy. With the cache off, the script uses Kirby’s request nonce.

The setup guide with screenshots is at [plandalf.com/docs/websites/kirby](https://plandalf.com/docs/websites/kirby).

## Local checks

Run `composer test` with PHP 8.4, Composer, Node.js and curl. It installs two throwaway Kirby sites under `.sandbox/` the first time.

[MIT licence](LICENSE) for the plugin. Kirby has its own [licence](https://getkirby.com/license).

## Test before you sell

Test needs your site's address in Plandalf under **Settings → Advanced → Test domains**, and a Stripe test account. Without both, buyers get a live checkout even when the mode is Test. Look for the yellow **Test mode** strip before you pay with a test card. See [Test mode](https://plandalf.com/docs/get-started/test-mode).
