# AU Electronics: project checklist and where each point is handled

Each point below says how the project meets the requirement and where to find it.

## 2. Code quality and organization

| Point | How it is met |
|---|---|
| Comments | Every API file starts with a comment saying what it does. `api/auth.php` lists its endpoints. Helper functions in `api/security.php` and `api/db.php` have doc comments that explain *why*, not only *what*. |
| Functions organized | Shared logic lives in one place: security and validation in `api/security.php`; the database connection, migrations and store helpers in `api/db.php`; payments in `api/nardopay.php`. Each endpoint file handles one resource (products, orders, auth, settings, uploads, payments). |
| Classes organized | The backend is procedural PHP organized by function and file, which suits an API of this size. The frontend is organized into React function components (`App`, `AccountDialog`, `CheckoutDialog`, `AdminDialog`, …) in `index.php`. |
| Indentation | 4 spaces throughout, with no tabs. Trailing whitespace was removed. |
| Variable names | Descriptive names such as `$customer_phone`, `$delivery_fee`, `login_lock_minutes_left()` and `normalize_rw_phone()`. |

## 3. Validation and security

| Point | How it is met |
|---|---|
| Input validation | Validated in the browser for instant feedback and again on the server, which is the check that counts: names, Rwandan phone numbers, emails, districts, address/notes length, quantities, prices, coupon codes and image links. |
| CSRF protection | Every request that changes data (POST, PUT, PATCH, DELETE) must carry the session's secret token in the `X-CSRF-Token` header (`require_csrf_token()` in `api/security.php`, enforced in `api/db.php`). The page adds the token automatically (fetch wrapper at the top of `index.php`). Session cookies are also `SameSite=Lax`. Only the NardoPay server webhook is exempt: it comes from their server, not a browser, and only triggers a lookup with our key. |
| Broken access control | Every admin action re-checks on the server that the account is *currently* an active admin (`is_admin_authenticated()` reads the role from the database on each request). Customers see only their own orders. Order tracking needs the reference **and** the phone number. Admins cannot remove their own admin role or deactivate themselves. |
| 360° security | Passwords hashed with `password_hash`. Sign-in throttled (5 failures, then a 15-minute lock). Session id renewed at sign-in. Cookies are HttpOnly, SameSite and Secure on HTTPS, and use a store-specific name and path for the shared server. Headers: `X-Content-Type-Options`, `X-Frame-Options` and `Referrer-Policy`. No cross-site (CORS) access. Uploads are checked by real image type and given random names. Secrets and data files are blocked by `.htaccess`. The setup script only runs from the server itself. Prices, fees and discounts are always calculated on the server. |
| PHP validation | See `validate_profile_fields()` in `api/auth.php`, the order checks in `api/orders.php`, `check_product_fields()` in `api/products.php` and the coupon checks in `api/settings.php`. |
| Database security | Every query with user input uses prepared statements. The database password lives only in `api/config.local.php`, which the web server does not serve. Errors are logged, not shown to users. |
| Access control | Three levels: guest (browse, checkout, track with reference + phone), customer (profile, own orders), admin (back office). The API enforces them; hiding buttons is not relied on. |
| Normalization | Tables: `au_users`, `au_products`, `au_orders` and `au_order_items` (one row per order line). Foreign keys: order lines → orders (cascade), orders → users (set null). Order lines keep the product name and price *as sold*, on purpose, so old orders do not change when a product is edited later. Product options (`variants_json`) and storefront settings are kept as JSON because they are always read and written as one unit. |

## 4. Frontend

| Point | How it is met |
|---|---|
| CSS | Tailwind utility classes plus a small set of CSS variables for the brand colours (`:root` in `index.php`). |
| CSS framework | Tailwind CSS. |
| JavaScript | Modern JavaScript with async/await and `fetch`; errors are caught and shown to the user. |
| JS framework | React 18. |
| jQuery | Considered, but not used: React already manages the page, and mixing jQuery DOM changes with React causes conflicts. |

## 5. Backend

| Point | How it is met |
|---|---|
| PHP structure | One shared bootstrap (`db.php`, which loads `security.php`) and one endpoint file per resource. Each file is split by HTTP method. |
| Backend calls | Every call returns JSON with `status` and `message`, and the right HTTP code (400 invalid, 401 signed out, 403 not allowed, 404 missing, 409 conflict, 429 too many tries; an expired security token is a 403 with `csrf_failed`, retried automatically). |
| AJAX | All data is loaded and saved with `fetch` (AJAX) without reloading the page. |
| Vue.js / Node.js | The project uses React instead of Vue.js, for the same role. Node.js is used only for the optional Vite development tools (`npm run dev`). The live site needs only PHP and MySQL. |

## 6. Registration and login

| Point | How it is met |
|---|---|
| Registration works | Create Customer Account form → `POST api/auth.php?action=register`. |
| Registration validated | Name (letters, 2-100), valid email, valid MTN/Airtel number, district from the list, password of at least 8 characters with a letter and a number, matching confirmation, and Terms accepted. Duplicate email or phone is refused. |
| Account activation | Accounts become active as soon as the validated sign-up and the acceptance of the Terms are complete. The time of acceptance is recorded. Staff can deactivate or reactivate any account in Back office → Users; deactivated accounts cannot sign in, and anyone already signed in is signed out the next time the page loads. *Email-link activation is not used, because it needs an email service on the server.* |
| No bypass | Accounts can only be created through the register endpoint, always as `customer`. Only an admin can grant the admin role. |
| Login required | My Account, My Orders and the whole back office API require a signed-in session; the back office also requires the admin role. |
| Login secured | Password hashing, sign-in throttling, a new session id at sign-in, CSRF tokens and HttpOnly/SameSite cookies. |
| "Ultimate" login error | The same message, "Incorrect email/phone or password.", is shown whether the account exists or not, with similar timing, so the form does not reveal who is registered. Too many tries gives a clear wait message. |

## 7. Policies and user experience

| Point | How it is met |
|---|---|
| Privacy policy | Footer → Privacy policy. It covers what is collected, why, who it is shared with, how it is protected, cookies and storage, and your rights, with reference to Rwanda's Law N° 058/2021. |
| Terms & conditions | Footer → Terms & conditions, also linked from the sign-up checkbox. Covers accounts, prices, payment, delivery, **warranty and product protection**, returns and coupons. |
| Responsive | Tailwind responsive layouts (`sm:`, `md:`, `lg:`) and the viewport meta tag; tested at phone and desktop widths. |
| Feedback | Toast messages, inline form errors, busy button labels ("Signing In…") and confirmation prompts before deleting or deactivating. |
| Tells users what is happening | Order status and payment status pages, payment-confirmation messages, a lockout wait time, and an expired-session sign-in prompt that keeps what you typed. |
| Filter queries | Category, brand, search and price filters are cleaned, limited in length and bound as parameters. Search treats `%` and `_` literally, and a reversed price range is swapped. |

## 8. PHP and data handling

| Point | How it is met |
|---|---|
| Whitespace | `clean_text()` trims and collapses repeated spaces, tabs and line breaks. `clean_multiline()` keeps line breaks in addresses and notes. |
| Data cleaned before processing | Control characters removed, emails lower-cased and phone numbers normalized to `07XXXXXXXX` before validation and storage. Output is escaped by React, and by `htmlspecialchars` on the PHP payment pages. |
| PHP validation | See section 3. |
| Browser settings turned off | **JavaScript off:** a `<noscript>` message explains that it must be turned on. **Cookies or storage off:** a banner explains that sign-in and the bag need them, and the page keeps working for browsing instead of crashing. |
