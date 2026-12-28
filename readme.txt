=== Kliveer Accessibility ===
Contributors: sharkstudio
Tags: accessibility, accessibility widget, a11y, wcag, eaa
Requires at least: 6.3
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

An accessibility button on every page: visitors adapt text, contrast, colours, animations and reading to their needs. No cookies, no consent needed.

== Description ==

Kliveer Accessibility adds the accessibility button of [Kliveer](https://kliveer.cloud/en/), the Italian business platform for shops and companies, to your WordPress site. Paste the line Kliveer gives you and the button appears on every page.

**What visitors can do**

* ready-made profiles: low vision, dyslexia, epilepsy, focus, keyboard users, easy reading;
* text size, letter and line spacing, readable font, left-aligned text;
* dark or light high contrast, inverted colours, black and white, soft colours;
* highlighted links and headings, big cursor, reading guide, reading mask, visible keyboard position;
* animations and videos stopped, images hidden;
* reading aloud (with the voices of the visitor's browser) and a map of the page headings;
* link to your accessibility statement; Alt + A opens and closes the panel.

The panel opens in the language of the page (English, Italian, French, German, Spanish) and lives in its own Shadow DOM, so your theme does not change it and it does not change your theme. The visitor's choices are kept in their own browser only: no cookies, no tracking, no consent needed.

**What you manage in Kliveer**

Colours, position, size and icon of the button, the AI descriptions of images that have none (you approve them), the page check that tells you what to fix, and the accessibility statement. Changes reach your site within 10 minutes, with no need to touch WordPress again.

**An honest note**

The button helps visitors and is a step towards the European Accessibility Act, but **it does not make a site compliant by itself**: the content and the theme of the site still matter. That is why Kliveer also checks your pages and tells you what to fix.

**What you need**

A Kliveer account with the Accessibility subscription for external sites. The plugin itself is free; the service is provided by Kliveer.

Looking for heatmaps too? See Kliveer Heatmaps, by the same developer.

The plugin is developed by [Shark Studio](https://www.sharkstudio.it/).

== Installation ==

**1. Install the plugin**

In WordPress, go to Plugins, add a new plugin, search for "Kliveer Accessibility", then install and activate it.

**2. Get the line from Kliveer**

1. Sign in to [Kliveer](https://kliveer.cloud/en/) (or create an account) and activate Accessibility.
2. Open Accessibility → External sites.
3. Add the domain of your WordPress site, for example `example.com`: it covers its subdomains too.
4. Copy the line Kliveer shows for that site. It starts with `<script` and contains the site code (`a…`).

**3. Paste it in WordPress**

1. Open Settings → Kliveer Accessibility.
2. Paste the line in the "Kliveer code" box and tick "Show the accessibility button on every page".
3. Save. The page shows the Kliveer server and the site code it read: if they are there, the button is on every page of the site. Only the site code and the Kliveer address are used; the rest of the line is not printed.

**4. Customise the button in Kliveer**

Colours, position, icon, image descriptions and the accessibility statement are managed in Kliveer.

== Frequently Asked Questions ==

= Is a Kliveer account required? =

Yes. The plugin only connects your site: the button and its settings are provided by Kliveer. Without an active subscription, or if the domain registered in Kliveer does not match your site, the button simply does not show up.

= Does the accessibility button make my site compliant with the law? =

No tool can do that alone. The button gives visitors useful adjustments and Kliveer helps with image descriptions, page checks and the accessibility statement, but compliance also depends on the content and the theme of your site.

= Does it need cookie consent? =

No. The button sets no cookies and tracks nothing: the visitor's choices are kept in their own browser (localStorage) so that they apply on the next pages. With Cookiebot's automatic blocking the script is marked to load anyway.

= Does it slow down my site? =

The script loads at the end of the page with `defer`, so it does not block the page from showing.

= My page cache keeps showing the old version =

The plugin purges W3 Total Cache, WP Super Cache, WP Rocket and LiteSpeed Cache when you save. For other caches, purge them by hand or hook into the `kliveer_accessibility_settings_updated` action.

== External services ==

This plugin loads the accessibility button from Kliveer (https://kliveer.cloud), the service that provides it. Nothing is loaded until you switch the button on and paste its code in Settings → Kliveer Accessibility.

The script (`kv-accessibilita.js`) is loaded on every page when the button is on:

* when a page opens, it asks Kliveer for the button settings, sending the site code and the address of the site (browser Origin);
* if image descriptions are on in Kliveer, it sends the addresses of the images without a description and the language of the page, to receive their descriptions;
* when you run the page check from Kliveer, it sends the check results;
* the visitor's choices stay in their browser (localStorage) and are never sent.

As with any request to a web server, the visitor's browser connects to Kliveer's servers.

Kliveer terms and conditions: https://kliveer.cloud/en/terms-and-conditions/
Kliveer privacy policy: https://kliveer.cloud/en/privacy-policy/

== Screenshots ==

1. The accessibility button open on a WordPress site: ready-made profiles, text, colours and reading tools, in the language of the page.
2. The same page with dark high contrast switched on by the visitor.
3. Settings → Kliveer Accessibility: paste the line from Kliveer and switch the button on.

== Changelog ==

= 1.0.0 =
* First release: accessibility button from Kliveer, suggested privacy policy text, page cache purge on save.

== Upgrade Notice ==

= 1.0.0 =
First release.
