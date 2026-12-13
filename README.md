# AU Electronics — Modern E-Commerce Platform & Showroom

**AU Electronics**  
*Beyond the Best · Kigali, Rwanda*  
**Flagship Location:** KN 48 Street, Kigali, Rwanda  
**Contact:** +250 787 485 447 | Instagram: @au_electronicis | TikTok: @au_electronics  

---

## Live Demos Links

> **Notice:** This live version runs on the **Ashesi University school server** as part of a course project. It is **temporary** and may go offline at any time, **at most about 3 months** after live launch (December 2026), when the course ends. After that, the school server account may be closed or reassigned for other use.

| | Link |
|---|---|
| **Storefront** | http://169.239.251.102:442/~kwizera.olivier/ |
| **Back office (staff only)** | http://169.239.251.102:442/~kwizera.olivier/backoffice.php |
|**Youtube Link(Video Demo):** |https://youtu.be/dlJ45mJKeVc?si=P8s9Yfwr5UI_3fKH            |

- The back office needs a staff account. Login details are not shared here.
- The school server uses plain HTTP (no HTTPS), so it is meant for demonstration, not long-term business use.
- **Future hosting and updates** will depend on an agreement between the developer and AU Electronics. Any move to a permanent server or domain will be updated in this README.

---

## Overview
AU Electronics is a premier electronics retail brand in Kigali, Rwanda, offering smartphones, laptops, high-performance audio, gaming consoles, smart home devices, and accessories.

This platform provides:
- **Customer Storefront**: Responsive product catalog, category discovery, dynamic filtering, stock controls, and search.
- **Guided Device Matchmaker**: Interactive questionnaire recommending devices tailored to budget and use cases (student, professional, creative, gaming).
- **Persistent Shopping Bag**: Real-time quantity adjustment, coupon codes, and live subtotal calculation.
- **Checkout**: Guest orders, Kigali and selected upcountry delivery, showroom pickup, cash on delivery, and NardoPay checkout for Rwanda Visa, Mastercard, and MTN MoMo. Online orders are marked paid only after server-side session verification.
- **Order Tracking**: Track an order with its reference and the phone number used at checkout.
- **Administrative Portal**: Manage products, categories, stock levels, orders, and sales performance.
- **Native XAMPP Support**: Runs directly locally in Apache with optional PHP/MySQL API integration.

---

## Local Setup in XAMPP
1. Ensure the folder is placed in `C:\xampp\htdocs\au-electronics-showroom`.
2. Start Apache and MySQL in the XAMPP Control Panel.
3. Open your browser and navigate to:
   - **Storefront:** `http://localhost/au-electronics-showroom/`
   - **Admin Dashboard:** `http://localhost/au-electronics-showroom/backoffice.php`
   - **Database Setup (initial setup; safe to revisit):** `http://localhost/au-electronics-showroom/api/setup_db.php`
   - Setup creates missing tables and catalog products. It does not create sample customers, sample orders, or default login credentials, and preserves existing prices, inventory, orders, accounts, and site settings.
4. For Vite frontend development:
   ```bash
   npm install
   npm run dev
   ```

## Live Server Setup
1. Import `deploy/au_electronics_live.sql` into the server database. All tables start with `au_`, so they can share a database with other projects.
2. Copy `api/config.sample.php` to `api/config.local.php` on the server and fill in the database details. With this file present the store uses MySQL only, and shows an error rather than accepting an order it cannot save.

## Online Payments (NardoPay)
NardoPay checkout is created per order in RWF and supports Visa, Mastercard, and MTN MoMo and Airtel for Rwanda. Set these in `api/config.local.php`, or as the environment variables `NARDOPAY_API_KEY` and `NARDOPAY_PUBLIC_URL`:

- `nardopay_api_key`: secret key from NardoPay Developers > API keys.
- `public_url`: public base URL of this storefront, without a trailing slash.

The server marks an order paid only after reading the checkout session from NardoPay and checking its reference and transaction ID. This happens when the customer returns, when the order is tracked, and when an admin opens the order list. The webhook is also used when `public_url` is HTTPS, because NardoPay only accepts HTTPS webhooks. Expired or failed sessions release reserved stock.

The NardoPay account currency must be RWF: NardoPay charges in the account currency, so checkout is blocked for any other. Never paste the API key into chat. See the [NardoPay API reference](https://nardopay.com/openapi.json).
