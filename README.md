# Google Analytics and Ads for f-commerce

Google Analytics 4 and Google Ads conversions for your shop.

- Sends views, searches, cart changes, checkout steps and purchases, with products and prices
- Counts each sale as a Google Ads conversion, with its value
- Enhanced conversions, if you turn them on
- Works with Google Tag Manager too
- Waits until the visitor accepts cookies
- English and Greek

Needs f-commerce 2.9.0 or newer.

## Install

In the admin, open **Extensions > Installer > Add from GitHub** and paste `https://github.com/fossasoft/f-commerce-google`. Then open **Extensions > Extensions > Analytics**, press **Install** beside Google Analytics and Ads and then **Edit**.

Or over SSH, in the shop's folder:

```sh
php fc package github https://github.com/fossasoft/f-commerce-google
php fc extension install analytics google_tag
```

## Set up

1. Paste the **measurement ID** of Google Analytics (`G-...`).
2. If you advertise, paste the **conversion ID** of Google Ads (`AW-...`) and the **label** of your purchase conversion.
3. Turn it on, save, and open the shop. Accept cookies and look in Google Analytics > Admin > DebugView, or in Reports > Realtime.

## Good to know

- With the cookie notice on (System > Settings > Option), nothing loads and nothing is sent until the visitor accepts. **Without the notice it runs for everyone**, which is not allowed in the EU.
- **Product ID** must match the ids in your product feed, or ads cannot show the right products.
- Use either the IDs or a Tag Manager container that has the same tags, not both. Otherwise everything counts twice.
- Enhanced conversions send the hashed email and telephone of the customer to Google Ads. Say so in your privacy policy.
- Sales are reported from the browser. If a customer does not come back from the bank's page, Google does not hear of the sale.

## Build

`./build.sh` writes `dist/google_tag.fcmod.zip` and its checksum. Raise the version in `package/install.json` for each release.

This extension is made by Fossasoft. Google did not make it and does not support it.
