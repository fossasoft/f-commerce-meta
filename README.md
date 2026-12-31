<p align="center">
  <picture>
    <source media="(prefers-reduced-motion: reduce) and (prefers-color-scheme: dark)" srcset=".github/assets/loop-dark-still.webp">
    <source media="(prefers-reduced-motion: reduce)" srcset=".github/assets/loop-light-still.webp">
    <source media="(prefers-color-scheme: dark)" srcset=".github/assets/loop-dark.webp">
    <img src=".github/assets/loop-light.webp" alt="Looping 3D animation: a wave of small cubes, and two events that merge into one" width="480">
  </picture>
</p>

<h1 align="center">Meta Pixel for f-commerce</h1>

<p align="center">Meta Pixel and Conversions API for Facebook and Instagram ads. Each sale is counted once.</p>

<p align="center">
  <a href="https://github.com/fossasoft/f-commerce-meta/releases/latest"><img src="https://img.shields.io/github/v/release/fossasoft/f-commerce-meta?style=flat-square&label=release&color=171717&labelColor=52525b" alt="Latest release"></a>
  <a href="https://f-commerce.io"><img src="https://img.shields.io/badge/f--commerce-2.9.0%20or%20newer-171717?style=flat-square&labelColor=52525b" alt="f-commerce: 2.9.0 or newer"></a>
  <a href="LICENSE.md"><img src="https://img.shields.io/badge/licence-GPL--3.0-171717?style=flat-square&labelColor=52525b" alt="licence: GPL-3.0"></a>
</p>

<p align="center">
  <a href="https://f-commerce.io">f-commerce.io</a> ·
  <a href="https://docs.f-commerce.io/extensions">Documentation</a> ·
  <a href="https://github.com/fossasoft/f-commerce-meta/releases/latest">Download</a> ·
  <a href="https://github.com/fossasoft/f-commerce-meta/issues">Report a problem</a> ·
  <a href="https://fossasoft.com">Fossasoft</a>
</p>

```sh
php fc package github https://github.com/fossasoft/f-commerce-meta
php fc extension install analytics meta_pixel
```

## What it does

| | |
|---|---|
| **Every step** | Views, searches, cart changes, checkout steps and purchases, with products and prices |
| **Browser and server** | Sales also go from the shop's server, so they count when the browser blocks the pixel or the customer does not come back from the bank's page |
| **Counted once** | Both sides send the same id |
| **Consent first** | Nothing loads until the visitor accepts cookies |
| **A test button** | Sends a test purchase, so you see it in Events Manager before you go live |
| **Languages** | English and Greek |

<p align="center">
  <picture>
    <source media="(prefers-color-scheme: dark)" srcset=".github/assets/settings-dark.webp">
    <img src=".github/assets/settings-light.webp" alt="The settings page of Meta Pixel in the f-commerce admin" width="760">
  </picture>
</p>

## How it works

1. A visitor accepts cookies, and the pixel loads.
2. What they do in the shop goes to Meta from the browser.
3. The sale also goes from the server with the same id, and Meta counts it once.

## What you need

- f-commerce 2.9.0 or newer
- A pixel (dataset) in Meta Events Manager
- An access token, to send sales from the server

## Install

**In the admin**

1. Open **Extensions > Installer > Add from GitHub** and paste:

   ```text
   https://github.com/fossasoft/f-commerce-meta
   ```

2. Open **Extensions > Extensions > Analytics**, press **Install** beside Meta Pixel and then **Edit**.

**Over SSH**, in the shop's folder, run the commands at the top of this page.

**From a file:** download `meta_pixel.fcmod.zip` from the [latest release](https://github.com/fossasoft/f-commerce-meta/releases/latest) and upload it in **Extensions > Installer**. Keep the file name: it is the extension's code.

## Set up

1. Paste the **pixel ID** and turn it on.
2. In the **Conversions API** tab, paste an access token. In Events Manager: your pixel > Settings > Conversions API > Generate access token.
3. Paste the **test event code** from Events Manager > Test events, save, and press **Send a test purchase**. When it shows up there, empty the test code and save again.

## Good to know

- With the cookie notice on (System > Settings > Option), nothing loads and nothing is sent until the visitor accepts. **Without the notice it runs for everyone**, which is not allowed in the EU.
- The visitor can say yes to marketing alone. **System > EU law** says which kind this extension is, for the pixel and for the events of the server.
- **Product ID** must match the ids in your product feed, or ads cannot show the right products.
- The server sends the hashed email, telephone, name and address of the order to Meta, with the visitor's IP address and browser. Say so in your privacy policy.
- The server reports a sale when its order gets a status, and sends it once.
- Errors from Meta are in System > Maintenance > Error Logs.

## Update

**Extensions > Installer > Check** looks for a new release here, then press **Update**. Your settings stay. To update by itself, turn on **Automatic updates** for the package and schedule this from the shop's folder:

```sh
php fc package auto-update
```

## Remove

Uninstall it in Extensions > Analytics, then in Extensions > Installer.

## For developers

`./build.sh` writes `dist/meta_pixel.fcmod.zip` and its checksum. Raise the version in `package/install.json` for each release.

How extensions are made: [docs.f-commerce.io/extensions](https://docs.f-commerce.io/extensions).

## More for your shop

| | |
|---|---|
| Payments | [Piraeus Bank](https://github.com/fossasoft/f-commerce-piraeus-bank) · [myPOS](https://github.com/fossasoft/f-commerce-mypos) |
| Couriers | [ACS Courier](https://github.com/fossasoft/f-commerce-acs-courier) · [ELTA Courier](https://github.com/fossasoft/f-commerce-elta-courier) |
| Marketplaces and feeds | [Skroutz](https://github.com/fossasoft/f-commerce-skroutz) · [BestPrice](https://github.com/fossasoft/f-commerce-bestprice) · [Product Feeds](https://github.com/fossasoft/f-commerce-product-feeds) |
| Analytics and ads | [Google Analytics and Ads](https://github.com/fossasoft/f-commerce-google) · [TikTok Pixel](https://github.com/fossasoft/f-commerce-tiktok) |
| Search | [Smart Search](https://github.com/fossasoft/f-commerce-smart-search) |
| Alerts | [Telegram Alerts](https://github.com/fossasoft/f-commerce-telegram) |
| Languages | [Greek language pack](https://github.com/fossasoft/f-commerce-greek) |

The extensions that come with the shop are in the [catalog](https://f-commerce.io/marketplace).

## Licence

[GNU GPL version 3](LICENSE.md). This extension is made by Fossasoft. Meta did not make it and does not support it.

---

<p align="center">
  Made by <a href="https://fossasoft.com">Fossasoft</a> for <a href="https://f-commerce.io">f-commerce</a>, the free, open source shop you host yourself.<br>
  <a href="https://github.com/fossasoft/f-commerce">Source code</a> · <a href="https://docs.f-commerce.io">Documentation</a> · <a href="https://demo.f-commerce.io">Live demo</a> · <a href="https://discord.gg/4hR8AMYH6">Discord</a>
</p>
