# Rollerdash Project Guidelines

## Project snapshot

- Rollerdash is a Laravel webstore and small-store operations dashboard.
- Backend: PHP 8.3 and Laravel 13 (`composer.json`).
- Frontend: Blade, Vite, Tailwind CSS 4, and DaisyUI 5 (`package.json`). Keep styling in `resources/css/app.css`; Blade markup uses semantic classes, not inline styles or Tailwind utility classes.
- The default local database is SQLite. Tests use an in-memory SQLite database.
- This project currently uses server-rendered pages; do not introduce a frontend framework or dependencies without approval.

## Application structure

- `routes/web.php`: storefront, cart, checkout, login/logout, and admin routes.
- `app/Http/Controllers/StorefrontController.php`: product listing and detail.
- `app/Http/Controllers/CartController.php` and `app/Services/ShoppingCart.php`: session cart keyed by product-variant ID.
- `app/Http/Controllers/CheckoutController.php`: manual-order checkout, inventory reservation, and order confirmation.
- `app/Http/Controllers/DashboardController.php` and `app/Http/Controllers/Dashboard/`: admin overview, order status, and inventory operations.
- `app/Http/Middleware/EnsureAdmin.php`: requires an authenticated user with `is_admin = true`.
- `app/Models/` and `database/migrations/`: products, size/color variants, orders, order items, stock movements, and users.
- `database/seeders/DatabaseSeeder.php`: replaceable sample catalog and a local/testing-only demo admin.
- `resources/views/storefront/` and `resources/views/components/product-card.blade.php`: public store pages.
- `resources/views/admin/`, `resources/views/layouts/admin.blade.php`: authenticated operations dashboard.
- `resources/css/app.css`: Tailwind v4 CSS-first theme tokens and global styles.

## Domain behavior to preserve

- Prices are stored as integer rupiah amounts; calculate totals server-side from current product prices, never from client-submitted prices.
- Cart contents live in the session and contain variant IDs and quantities. Validate stock when adding/updating the cart and again at checkout.
- Checkout creates a pending manual-confirmation order and reserves stock in a database transaction. Record every stock change in `stock_movements`.
- Order status changes must follow `App\OrderStatus::availableTransitions()`. Cancelling a reserved order restores inventory once and records the return movement in the same transaction.
- Admin routes must remain behind both `auth` and `admin` middleware. Public product/order pages must not expose customer account or admin data.
- The checkout confirms shipping/payment manually with the store; there is no payment gateway or shipping integration.
- Seeder-created demo credentials (`admin@rollerdash.test` / `password`) are only for local/testing. Never use these credentials in production; the seeder intentionally exits in other environments.
- Product and order route keys use slugs and order numbers respectively. Prefer named routes and route helpers.

## Code conventions

- Follow nearby Laravel conventions and the installed framework/package versions. Use typed controller arguments/return types, explicit validation, Eloquent relationships, and eager-load relations used by views.
- Keep state-changing web forms CSRF-protected (`@csrf`) and pass only validated input to write operations.
- Protect inventory and order invariants with transactions/row locks where already used; add feature tests for request-level behavior.
- Keep storefront and admin Blade layouts separate. Reuse existing product-card and layout patterns before adding new components.
- Tailwind is v4: keep `@import 'tailwindcss'` and `@theme` configuration in `resources/css/app.css`; use semantic Blade classes and define their styles in that file. Keep the red (`#ff0108`), white (`#f9fffe`), and black (`#000000`) palette in `:root`; do not add a Tailwind v3 config or deprecated utilities.
- Run `vendor/bin/pint --format agent` after editing PHP, and use Artisan generators with `--no-interaction` for new Laravel files.
- Avoid unrelated fixes, speculative abstractions, and new dependencies without approval.

## Validation commands

- Feature/unit tests: `php artisan test --compact`
- PHP formatting: `vendor/bin/pint --format agent`
- Frontend production build: `npm run build`
- Local server: `php artisan serve`
- Apply schema locally: `php artisan migrate`
- Seed sample catalog only in local/testing: `php artisan db:seed`

Run the narrowest relevant tests first; run the frontend build after changing Blade/CSS/JS used by Vite.

## Handoff notes — 2026-12-04

- Storefront styling has been extracted to `resources/css/app.css`; the store navbar is sticky, black, and uses white links with red hover styling.
- Product cards share `resources/views/components/product-card.blade.php`. Cards show the product image, stock status, name, price, and View link; the `ROLLERDASH · category` eyebrow has been removed. Keep both `data-category` and `data-product-category` for category filtering.
- Each product image comes from `image_path`, relative to `storage/app/public` (for example, `products/junior.png`); an empty path uses `public/assets/boots/ctr-vulcan.png`.
- The sample seeder currently leaves `image_path` empty, so seeded products all show the fallback image. There is no admin image-upload form yet; separate card components are not needed.
- Latest validation: `npm run build` succeeded and `php artisan test --compact` passed (12 tests, 46 assertions).
