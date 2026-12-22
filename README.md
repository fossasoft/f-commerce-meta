# Meta Pixel for f-commerce

Meta Pixel and Conversions API for your shop.

- Sends views, searches, cart changes, checkout steps and purchases, with products and prices
- Sends sales from the shop's server too, so they count when the browser blocks the pixel or the customer does not come back from the bank's page
- The same id in both places, so a sale counts once
- Waits until the visitor accepts cookies
- A button that sends a test
- English and Greek

Needs f-commerce 2.9.0 or newer.

## Install

In the admin, open **Extensions > Installer > Add from GitHub** and paste `https://github.com/fossasoft/f-commerce-meta`. Then open **Extensions > Extensions > Analytics**, press **Install** beside Meta Pixel and then **Edit**.

Or over SSH, in the shop's folder:

```sh
php fc package github https://github.com/fossasoft/f-commerce-meta
php fc extension install analytics meta_pixel
```

## Set up

1. Paste the **pixel ID** and turn it on.
2. In the **Conversions API** tab, paste an access token. In Events Manager: your pixel > Settings > Conversions API > Generate access token.
3. Paste the **test event code** from Events Manager > Test events, save, and press **Send a test purchase**. When it shows up there, empty the test code and save again.

## Good to know

- With the cookie notice on (System > Settings > Option), nothing loads and nothing is sent until the visitor accepts. **Without the notice it runs for everyone**, which is not allowed in the EU.
- **Product ID** must match the ids in your product feed, or ads cannot show the right products.
- The server sends the hashed email, telephone, name and address of the order to Meta, with the visitor's IP address and browser. Say so in your privacy policy.
- The server reports a sale when its order gets a status, and sends it once.
- Errors from Meta are in System > Maintenance > Error Logs.

## Build

`./build.sh` writes `dist/meta_pixel.fcmod.zip` and its checksum. Raise the version in `package/install.json` for each release.

This extension is made by Fossasoft. Meta did not make it and does not support it.
