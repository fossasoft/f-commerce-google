<p align="center">
  <picture>
    <source media="(prefers-reduced-motion: reduce) and (prefers-color-scheme: dark)" srcset=".github/assets/loop-dark-still.webp">
    <source media="(prefers-reduced-motion: reduce)" srcset=".github/assets/loop-light-still.webp">
    <source media="(prefers-color-scheme: dark)" srcset=".github/assets/loop-dark.webp">
    <img src=".github/assets/loop-light.webp" alt="Looping 3D animation: chart bars rise and fall in a wave" width="480">
  </picture>
</p>

<h1 align="center">Google Analytics and Ads for f-commerce</h1>

<p align="center">Google Analytics 4 and Google Ads conversions, after the visitor accepts cookies.</p>

<p align="center">
  <a href="https://github.com/fossasoft/f-commerce-google/releases/latest"><img src="https://img.shields.io/github/v/release/fossasoft/f-commerce-google?style=flat-square&label=release&color=171717&labelColor=52525b" alt="Latest release"></a>
  <a href="https://f-commerce.io"><img src="https://img.shields.io/badge/f--commerce-2.9.0%20or%20newer-171717?style=flat-square&labelColor=52525b" alt="f-commerce: 2.9.0 or newer"></a>
  <a href="LICENSE.md"><img src="https://img.shields.io/badge/licence-GPL--3.0-171717?style=flat-square&labelColor=52525b" alt="licence: GPL-3.0"></a>
</p>

<p align="center">
  <a href="https://f-commerce.io">f-commerce.io</a> ·
  <a href="https://docs.f-commerce.io/extensions">Documentation</a> ·
  <a href="https://github.com/fossasoft/f-commerce-google/releases/latest">Download</a> ·
  <a href="https://github.com/fossasoft/f-commerce-google/issues">Report a problem</a> ·
  <a href="https://fossasoft.com">Fossasoft</a>
</p>

```sh
php fc package github https://github.com/fossasoft/f-commerce-google
php fc extension install analytics google_tag
```

## What it does

| | |
|---|---|
| **Every step** | Views, searches, cart changes, checkout steps and purchases, with products and prices |
| **Google Ads** | Each sale counts as a conversion, with its value |
| **Enhanced conversions** | If you turn them on |
| **Tag Manager** | Works with your own container too |
| **Consent first** | Nothing loads until the visitor accepts cookies |
| **Languages** | English and Greek |

<p align="center">
  <picture>
    <source media="(prefers-color-scheme: dark)" srcset=".github/assets/settings-dark.webp">
    <img src=".github/assets/settings-light.webp" alt="The settings page of Google Analytics and Ads in the f-commerce admin" width="760">
  </picture>
</p>

## How it works

1. A visitor accepts cookies, and the Google tag loads.
2. What they do in the shop goes to Google Analytics as standard shop events.
3. A purchase also counts in Google Ads, with its value.

## What you need

- f-commerce 2.9.0 or newer
- A Google Analytics 4 property. A Google Ads account, if you advertise.

## Install

**In the admin**

1. Open **Extensions > Installer > Add from GitHub** and paste:

   ```text
   https://github.com/fossasoft/f-commerce-google
   ```

2. Open **Extensions > Extensions > Analytics**, press **Install** beside Google Analytics and Ads and then **Edit**.

**Over SSH**, in the shop's folder, run the commands at the top of this page.

**From a file:** download `google_tag.fcmod.zip` from the [latest release](https://github.com/fossasoft/f-commerce-google/releases/latest) and upload it in **Extensions > Installer**. Keep the file name: it is the extension's code.

## Set up

1. Paste the **measurement ID** of Google Analytics (`G-...`).
2. If you advertise, paste the **conversion ID** of Google Ads (`AW-...`) and the **label** of your purchase conversion.
3. Turn it on, save, and open the shop. Accept cookies and look in Google Analytics > Admin > DebugView, or in Reports > Realtime.

## Good to know

- With the cookie notice on (System > Settings > Option), nothing loads and nothing is sent until the visitor accepts. **Without the notice it runs for everyone**, which is not allowed in the EU.
- The visitor can say yes to statistics or to marketing alone. **System > EU law** says which kind this extension is. With statistics only Analytics runs, with marketing only Google Ads.
- **Product ID** must match the ids in your product feed, or ads cannot show the right products.
- Use either the IDs or a Tag Manager container that has the same tags, not both. Otherwise everything counts twice.
- Enhanced conversions send the hashed email and telephone of the customer to Google Ads. Say so in your privacy policy.
- Sales are reported from the browser. If a customer does not come back from the bank's page, Google does not hear of the sale.

## Update

**Extensions > Installer > Check** looks for a new release here, then press **Update**. Your settings stay. To update by itself, turn on **Automatic updates** for the package and schedule this from the shop's folder:

```sh
php fc package auto-update
```

## Remove

Uninstall it in Extensions > Analytics, then in Extensions > Installer.

## For developers

`./build.sh` writes `dist/google_tag.fcmod.zip` and its checksum. Raise the version in `package/install.json` for each release.

How extensions are made: [docs.f-commerce.io/extensions](https://docs.f-commerce.io/extensions).

## More for your shop

| | |
|---|---|
| Payments | [Piraeus Bank](https://github.com/fossasoft/f-commerce-piraeus-bank) · [myPOS](https://github.com/fossasoft/f-commerce-mypos) |
| Couriers | [ACS Courier](https://github.com/fossasoft/f-commerce-acs-courier) · [ELTA Courier](https://github.com/fossasoft/f-commerce-elta-courier) |
| Marketplaces and feeds | [Skroutz](https://github.com/fossasoft/f-commerce-skroutz) · [BestPrice](https://github.com/fossasoft/f-commerce-bestprice) · [Product Feeds](https://github.com/fossasoft/f-commerce-product-feeds) |
| Analytics and ads | [Meta Pixel](https://github.com/fossasoft/f-commerce-meta) · [TikTok Pixel](https://github.com/fossasoft/f-commerce-tiktok) |
| Search | [Smart Search](https://github.com/fossasoft/f-commerce-smart-search) |
| Alerts | [Telegram Alerts](https://github.com/fossasoft/f-commerce-telegram) |
| Languages | [Greek language pack](https://github.com/fossasoft/f-commerce-greek) |

The extensions that come with the shop are in the [catalog](https://f-commerce.io/marketplace).

## Licence

[GNU GPL version 3](LICENSE.md). This extension is made by Fossasoft. Google did not make it and does not support it.

---

<p align="center">
  Made by <a href="https://fossasoft.com">Fossasoft</a> for <a href="https://f-commerce.io">f-commerce</a>, the free, open source shop you host yourself.<br>
  <a href="https://github.com/fossasoft/f-commerce">Source code</a> · <a href="https://docs.f-commerce.io">Documentation</a> · <a href="https://demo.f-commerce.io">Live demo</a> · <a href="https://discord.gg/4hR8AMYH6">Discord</a>
</p>
