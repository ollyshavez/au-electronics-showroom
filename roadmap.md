# AU Electronics ecommerce roadmap

## Completed in this pass
- Require both the order reference and checkout phone to track an order.
- Protect JSON fallback data from direct Apache requests.
- Make catalog setup additive so it does not overwrite existing prices, stock, orders, users, or settings.
- Stop creating built-in customer/admin accounts and sample orders.
- Remove seeded review scores from customer and admin views.
- Use database transactions and locked JSON updates when placing orders and deducting stock.
- Remove seeded coupons and sample order records from the JSON store.

## Needs store owner input before launch
- Confirm the owner account email and replace the built-in administrator account.
- Confirm which catalog products and product photos represent actual items offered for sale.
- Enter verified on-hand stock quantities; seed quantities are not proof of physical inventory.
- Confirm warranty, delivery, and return terms for the actual store.
- Connect MTN MoMo and Airtel Money merchant payment services; current orders await manual confirmation.

## Later customer features
- Password reset and email verification.
- Server-backed newsletter subscriptions and consent management.
- Verified customer product reviews.
- Return and warranty claim handling.
