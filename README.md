# Retro Reel Resale

A second-hand marketplace prototype for music media and audio equipment, built with **PHP, SQLite, HTML/CSS, and vanilla JavaScript** for the Web Technologies (LTW) course at FEUP. It models the buyer and seller journey from listing and discovering an item to managing a cart and confirming a demo order.

## Key Features

- **Seller listings** support item photos, price, condition, year, and category, with editing and deletion through the seller's profile.
- **Catalogue and buying workflow** combine category filters, individual item pages, wishlists, shopping carts, and an order confirmation screen.
- **User accounts** support registration, session-based login, profile editing, and password hashing. Admin actions are included in the original prototype.
- **Buyer–seller messaging** has a SQLite conversation/message model and a chat interface on item pages.

## Project Structure

| Directory | Purpose |
| --- | --- |
| [templates/](templates/) | PHP pages for the catalogue, item details, account management, and checkout |
| [actions/](actions/) | Request handlers for accounts, listings, carts, orders, and messaging |
| [database/](database/) | PDO connection, domain classes, sample SQLite database, and schema |
| [js/](js/) and [styles/](styles/) | Client-side catalogue filters, checkout interactions, chat, and page styling |

## Run locally

Use PHP 8 with the PDO SQLite extension enabled. No separate database server or frontend build step is required. The included SQLite database contains sample data.

```bash
php -m | grep -i pdo_sqlite
php -S 127.0.0.1:8000
```

Start the server from the repository root and open <http://127.0.0.1:8000>. Register a disposable demo account, browse the catalogue, and try creating a listing or adding an item to the cart. Keep the repository directory writable for SQLite changes and image uploads.

## Snapshot status

This is a team coursework prototype intended for a local demonstration, not a production marketplace. Use fictional details only: checkout records demo orders locally and does not integrate a payment provider. The messaging data model and handlers are included, but the asynchronous chat integration is incomplete in this snapshot. The original server actions and [database schema](database/tables.sql) are retained for inspection.
