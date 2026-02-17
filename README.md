# Fashion Flex

Fashion Flex is a PHP + MySQL web application for renting and buying clothes. It includes a customer storefront (browse, filter, cart, checkout) and an Admin area to manage inventory and track orders.

## Features

- Browse and filter inventories for both Rent and Sale
- Product detail pages with quantity/rental-days selection
- Rental and Purchase carts with checkout flows
- Order totals, taxes, and delivery charges
- Order tracking/status views for purchases and rentals
- Admin Panel
  - Manage clothes for sale
  - Manage rental inventory
  - View combined inventory
  - Order Status dashboard. 

## Why Fashion Flex

Fashion Flex makes quality clothing accessible and affordable:

- Rent premium outfits for events, interviews, and special occasions without paying full price.
- Try trends and styles risk‑free before deciding to buy.
- Reduce wardrobe costs for growing kids or seasonal needs.
- Support sustainable fashion by reusing garments and lowering textile waste.

Both renting and buying are first‑class options, so users can choose the most cost‑effective path per occasion.

## Buying vs. Renting

- Buying
  - Own the item permanently.
  - Ideal for basics, daily wear, or staples you expect to use long‑term.
  - Standard checkout with order history and tracking.

- Renting
  - Pay only for the days you need (select rental days in product detail or at checkout).
  - Lower upfront cost—great for one‑time or occasional use (weddings, shoots, interviews).
  - Clear total at checkout: daily rate × days + taxes/fees; rental cart is separate from purchase cart.
  - Order shows in Rental Orders and the Admin’s Order Status view.

Example use cases:

- Student presentations or competitions where a specific dress code is needed temporarily.
- Festive seasons where you want variety without buying multiple new outfits.
- Rapidly growing kids where size changes make frequent purchases expensive.

## Tech Stack

- PHP 8+ (compatible with XAMPP)
- MySQL (MariaDB)
- Bootstrap 5 for UI
- Vanilla JS

## Getting Started (Local)

1. Install XAMPP (Apache + MySQL) on Windows.
2. Clone or copy this project into your XAMPP `htdocs` directory:
   - `C:\xampp\htdocs\new`
3. Create the database:
   - Start MySQL in XAMPP.
   - Create a database named `clothies_rental`.
   - If you have a dump, import `my_database.sql` via phpMyAdmin or the MySQL client.
4. Configure database credentials:
   - Update credentials in `Admin/db_config.php` to match your local setup.
   - Some pages open their own connection (e.g., checkout pages). Ensure they point to the same database and credentials if you change host/user/password.
5. Start Apache and MySQL in XAMPP.
6. Open the app in your browser:
   - Storefront: `http://localhost/new/`
   - Admin Panel: `http://localhost/new/admin_panel.php`

## Project Structure (Key Paths)

- `Admin/` – Admin dashboard pages and inventory/order management
  - `manage_clothes_sale.php` – Create/update sale items
  - `view_clothes.php` – View combined inventory (rent + sale)
  - `order_status.php` – Orders overview (purchase + rental)
  - `db_config.php` – Database connection for Admin pages
- Storefront
  - `buy_for_rent.php` – Rental browsing and detail view
  - `checkout_rent.php` – Rental checkout
  - `buy_now.php` – Buy-now details and redirect to purchase checkout
  - `checkout.php` – Purchase checkout
- Utilities/Other
  - `process_order.php` – Purchase order processing
  - `my_database.sql` – Example schema/data (if present)

## Environment & Security

- Never commit real credentials or secrets. Prefer environment variables or a local-only config.
- If you create a `.env`, add it to `.gitignore` before committing.

## Typical User Journeys

- Rent
  1. Browse Rent Clothes → open a product → set quantity & rental days.
  2. Add to rental cart or proceed directly to checkout.
  3. Confirm totals and payment → view status in Order History and Admin Order Status.

- Buy
  1. Browse products for sale or use “Buy Now” detail page.
  2. Add to cart or proceed to checkout.
  3. Complete payment → items tracked in Purchase Orders.

## Common Tasks

### Update Dependencies
This project does not rely on Composer packages by default. If you add any, document them here and commit `composer.json`/`composer.lock` (excluding vendor/ from the repo unless required).

### Running Lint/Format
No global tooling is enforced. Recommended:
- Use an editor formatter for PHP and HTML (e.g., PHP Intelephense + Prettier for HTML/CSS/JS).

## Contributing

1. Create a new branch for your changes.
2. Make changes with clear commit messages.
3. Test locally (browsing, checkout flows, and Admin actions).
4. Open a pull request describing what you changed and why.

## License

This project is provided as-is for demonstration and learning purposes. Add a LICENSE file if you plan to distribute or open-source formally.

## Acknowledgements

- Bootstrap 5 CDN for UI styling.
- XAMPP for local development.

## Screenshots

![Home](screen_shots/home.png)

![Categories](screen_shots/categories.png)

![Rent Clothes](screen_shots/Rent_clothes.png)

![Sell For Rent](screen_shots/sell_for_rent.png)

![Buy Now Option](screen_shots/buy_now_option.png)

![Rental Payment / Checkout](screen_shots/rent_payment.png)

![Admin Panel](screen_shots/admin_panel.png)

![Login](screen_shots/login.png)

![About Page](screen_shots/about_page.png)
