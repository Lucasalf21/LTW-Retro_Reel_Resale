# Retro Reel Resale

A PHP and SQLite marketplace prototype for second-hand music media and equipment. It covers the flow from listing an item to browsing, messaging a seller, and placing an order.

## Key Features

- **Listings and browsing** let sellers upload item photos and enter details, while buyers filter the catalogue by category.
- **Buying workflow** includes wishlists, a shopping cart, and order confirmation. [Item pages](templates/item/)
- **Buyer–seller chat** stores conversations in SQLite and loads messages through JavaScript. [Chat client](js/chat.js) · [Database schema](database/tables.sql)

## Run locally

Use PHP 8 with the PDO SQLite extension enabled. The repository includes the SQLite database used by the demo.

```bash
php -m | grep -i pdo_sqlite
php -S 127.0.0.1:8000
```

Start the server from the repository root. Open <http://127.0.0.1:8000> to browse the sample listings. Register a disposable account to try selling or buying. Keep the repository directory writable for SQLite changes and image uploads during the demo. The checkout records demo orders in the local database. Use sample payment details.
