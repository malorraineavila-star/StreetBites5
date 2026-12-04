# StreetBites Order System

A PHP and MySQL project for Fundamentals of Database Systems, built from the **3NF tables in the StreetBites normalization PDF**. It is styled like a street-food sticker wall, with thick outlines, bright colors, a scrolling "now serving" strip, price-tag stickers and "HELLO my name is" customer badges.

| Page | File | What it shows |
| --- | --- | --- |
| **The Stall** (dashboard) | `index.php` | Sales, collected, unpaid, items sold, an order tracker, a hall of fame of top items, sales per day, orders still owing |
| **Orders** | `orders.php` | Every order with filters by shipment stage or unpaid, and a search box |
| **Order #n** | `order.php?id=n` | One order: its items (ORDER_DETAILS), payments and shipment |
| **Items** | `items.php` | Items with price-tag stickers, and the categories |
| **Customers** | `customers.php` | Name badges, plus the address table showing who lives where |
| **Payments** | `payments.php` | All payments, with Paid and Pending totals |
| **Shipments** | `shipments.php` | Each shipment's progress, plus the orders still waiting to ship |

Anyone can look around. Only the logged-in admin sees the buttons that add, edit or delete records. Set `'public_view' => false` in `config.php` to make every page private.

## From the PDF to the database

The eight tables and their columns are the PDF's 3NF tables. A few things had to change so the data is correct and works in MySQL:

| In the PDF | In this project | Why |
| --- | --- | --- |
| IDs like `C01`, `A01`, `S01`, `P01` | Numbers `1, 2, 3…` (`INT AUTO_INCREMENT`); order numbers 101–103 are kept | Number keys are smaller, faster to join, and MySQL assigns them automatically. |
| 3NF CUSTOMER has only `C01 Ron` and `C02 Jennifer`; orders 101 and 103 both belong to C01 | `1 Gill`, `2 Jennifer`, `3 Ron`; order 101 → Gill, 103 → Ron | The raw data says order 101 was **Gill's** and 103 was **Ron's**. Gill disappeared during 2NF. Gill and Ron share address 1 (both Carmona). |
| Raw data says `Jenniller` | `Jennifer` | Typo; the UNF and later tables say Jennifer. |
| ORDER_DETAILS quantity `1899-12-31` for order 101 | `1` | A spreadsheet turned the number 1 into a date. |
| ORDER_DETAILS key (`order_id`, `item_id`) | Its own `order_detail_id`, plus `UNIQUE (order_id, item_id)` | Lines are edited by one ID. The UNIQUE key still stops the same item from appearing twice in one order. |
| Shipment S03 delivery date `—` | `NULL` | Not delivered yet. `ship_date`, `delivery_date` and `payment_date` allow NULL. |
| ADDRESS A01 Carmona ZIP `4100` | Kept as `4100` | Carmona's real ZIP code is **4116** (4100 is Cavite City). Change it on the Customers page if you want. |

Every table uses `utf8mb4` (so *Dasmariñas* and *₱* save correctly), InnoDB, and foreign keys with `ON UPDATE CASCADE ON DELETE RESTRICT`.

### Problems in the ERD photo, and how the new ERD fixes them

`erd/StreetBites.vuerd.json` is a corrected ERD for the **ERD Editor** extension in VS Code, matching the SQL exactly. If your instructor wants the ERD to match the database, open it and use it in place of the old `streetbites.vuerd.json`.

| Problem in the photo | Fixed ERD |
| --- | --- |
| Two customer tables: **Client** (CID, name, addr_city, addr_street) and **Customer** | One CUSTOMER table (`cust_id`, `cust_name`, `address_id`); the address lives in ADDRESS (3NF). |
| **Customer** has no name, `category_id` twice and `CID` twice | Customers have no category. Category belongs to ITEM. |
| **Order** has `item1` and `item2` columns | That is a repeating group (breaks 1NF). Each item is one row in ORDER_DETAILS. |
| No ITEM and no ORDER_DETAILS table | Both added, as in the PDF's 3NF tables. |
| **Order** has `CID` three times and an empty `column / dataType` row | ORDERS has `order_id`, `cust_id`, `order_date`, `total_amount`. |
| **Address** has `CID` twice and a placeholder `column` marked as a key; it is linked to Order | ADDRESS has its own columns; CUSTOMER.`address_id` points to it, as in the PDF. |
| **Payment** and **Shipment** are linked to Customer, and their `order_id` is not a foreign key | Both link to ORDERS through `order_id`. |
| **Category** is linked to Customer | CATEGORY → ITEM. |
| Every column is N-N (NOT NULL), including `delivery_date` | Dates that can be empty allow NULL (shipment 3 has no delivery date yet). |
| `CHAR` for names, `VARCHAR` and `DECIMAL` without sizes, typo `paymemet_id` | `VARCHAR(n)` for text, `DECIMAL(10,2)` for money, `payment_id`. |
| Table named `Order` | `ORDERS`, as in the PDF. `ORDER` is an SQL keyword (`ORDER BY`), so it would need backticks everywhere. |

## Run it in XAMPP on Windows

1. Extract the ZIP and copy the `streetbites` folder into `C:\xampp\htdocs\`.
2. Start **Apache** and **MySQL** in the XAMPP Control Panel.
3. Open http://localhost/phpmyadmin/, click **New**, type `streetbites`, choose `utf8mb4_unicode_ci` and click **Create**.
4. Select `streetbites`, open **Import**, and import `database/01_schema.sql`. Then import `database/02_sample_data.sql` (the PDF's data).
5. Optional: import `database/04_more_sample_data.sql` for 7 more orders, so the dashboard has more to show. Do this right after step 4, before adding records on the website, because it uses fixed ID numbers.
6. Open http://localhost/streetbites/. Click **Admin login** and use the demo login **admin** / **streetbites2026**.
7. In phpMyAdmin's **SQL** tab, run `database/03_verify.sql`. It shows the record counts, checks that every order total equals its subtotals (no rows means correct), rebuilds the raw order table from the 3NF tables with JOINs, and shows the sales and collected totals.

What The Stall should show:

| Imported | Orders | Sales | Collected | Unpaid | Records |
| --- | ---: | ---: | ---: | ---: | ---: |
| 01 + 02 (PDF data) | 3 | ₱290.00 | ₱205.00 | ₱85.00 | 21 |
| 01 + 02 + 04 | 10 | ₱1,945.00 | ₱1,510.00 | ₱435.00 | 72 |

Import each SQL file only once. The files never drop tables, so a second import gives duplicate errors.

## How the code is organized

Each page is its own PHP file. Each table has its own class with `save()` and `delete()`.

```
index.php, orders.php, order.php,     pages: read data from the database, then show a template
items.php, customers.php,
payments.php, shipments.php
login.php, logout.php, setup-password.php
save.php                              every pop-up form is sent here; answers in JSON
config.example.php                    settings (copy to config.php for hosting)
app/                                  classes (visitors cannot open this folder)
  bootstrap.php                       loads the classes and config, starts the session, error page
  Database.php                        PDO with all(), one(), scalar(), run(), transaction()
  Auth.php                            admin login, logout, CSRF token
  Form.php                            reads a form and checks each box (text, money, date, ZIP…)
  Result.php                          what a save returns: ok, message, errors, where to go next
  View.php, Html.php, Field.php       templates, formatting, pop-up form boxes
  Choices.php                         dropdown lists and the "now serving" strip
  Tables/                             one class per table, with StreetBites' rules:
    Categories, Addresses, Customers, Items, Orders, OrderDetails, Payments, Shipments
views/                                HTML templates (layout, one per page, forms/ for the pop-ups)
assets/                               sb.css, sb.js, logo, fonts
database/                             01_schema, 02_sample_data, 03_verify, 04_more_sample_data
erd/                                  StreetBites.vuerd.json
```

What happens when the admin adds an item to an order:

1. **Opening the pop-up:** `assets/sb.js` copies the form template from `views/forms/detail.php` into the pop-up.
2. **Sending it:** the form goes to `save.php` with `action=detail.save`, using `fetch()`.
3. **Checks in save.php:** it checks the login and the form token, then calls `OrderDetails::save()` in `app/Tables/OrderDetails.php`.
4. **The rules:** the order has not shipped yet, the item is not already in it, and the total stays above what was already paid.
5. **Saving:** the line is inserted, and `Orders::recalc()` updates the order total. Both happen in one transaction.
6. **The answer:** `save.php` replies with JSON. If something is wrong, the pop-up shows the message under the right box. If the save worked, the page reloads with a message.

## Admin password

- The username is **admin**. The demo password `streetbites2026` works only on your own computer (localhost), and only while no real password is set.
- To set a real password, open `setup-password.php`, type the password twice, and paste the line it shows into `config.php` (copy `config.example.php` to `config.php` first). The page switches itself off once a password is set.
- Only the `password_hash()` hash is stored. After 5 wrong tries, login pauses for 5 minutes.

## What the website checks before saving

The database already checks primary keys, foreign keys, NOT NULL and the UNIQUE keys. The pop-ups check these first, plus StreetBites' own rules:

| Rule | Example message |
| --- | --- |
| Required boxes, maximum lengths, real dates (2000 to next year) | "Order date is not a real date." |
| Fixed lists: payment method (Cash, GCash, Maya, Card), payment status (Pending, Paid), shipment status (Preparing, Shipped, Delivered), address type | "Pick a payment method from the list." |
| Whole quantities of at least 1; prices and amounts more than ₱0.00 | "Quantity must be a whole number." |
| 4-digit ZIP codes | "ZIP code must be 4 digits, like 4116." |
| No duplicate customer names, items, categories or tracking numbers (upper/lower case ignored) | "\"siomai\" is already on the list." |
| An item appears once per order | "This item is already in the order. Change that line's quantity instead." |
| An order's items lock once its shipment is Shipped or Delivered | "Order #103 is already shipped, so its items are locked." |
| An order total never drops below what was paid | "₱400.00 is already paid for this order…" |
| Payments together cannot be more than the total; a Paid payment needs a date on or after the order date | "Only ₱45.00 of the ₱445.00 total is left to pay." |
| One shipment per order, only for orders that have items | "Order #109 already has shipment #9…" |
| Preparing: no ship date. Shipped: a ship date. Delivered: ship and delivery dates. No arriving before shipping, no shipping before ordering | "A Delivered order needs its delivery date." |
| An order cannot be dated after its payment or shipment | "This order has a payment dated…" |
| Records still in use are not deleted (ON DELETE RESTRICT) | "This customer has 2 orders, so they stay (ON DELETE RESTRICT)." |

In the customer pop-up, choosing **+ New address…** saves the new ADDRESS and the CUSTOMER together in one transaction.

## Ideas for your defense

- **Why ADDRESS is its own table (3NF).** City and street depend on the customer, not on the order (order → customer → address is a transitive dependency). Now an address is typed once, and Gill and Ron share it.
- **Why ORDER_DETAILS exists.** One order has many items, and one item is in many orders. ORDER_DETAILS turns that many-to-many relationship into two one-to-many relationships.
- **The subtotal keeps the price that was charged.** Subtotal = quantity × the item's price when the line was added. If Siomai later costs ₱90, order 101 still shows ₱85. Changing only the quantity keeps the old unit price (`OrderDetails::unitPrice()`).
- **total_amount is derived data.** `Orders::recalc()` updates it inside the same transaction as the item change (`Database::transaction()`), so both are saved or neither is.
- **ON DELETE RESTRICT** stops deleting a customer with orders, an item that was sold, or an address someone lives at.
- **Security:** prepared statements stop SQL injection, `Html::e()` stops HTML injection, and the `_token` field stops forms sent from other websites (CSRF).

## Security measures

- Every query with a typed value is a prepared statement. Table and column names are written in the classes, never taken from the visitor.
- Everything printed in a template goes through `Html::e()` (`htmlspecialchars`).
- `save.php` accepts only POST, from the logged-in admin, with the session's token. Logout is also a POST form with the token.
- The session cookie is HttpOnly and SameSite=Strict; the session ID changes after login.
- Database errors are written to the PHP error log; visitors see a short message.
- `app/`, `views/`, `database/` and `erd/` have `.htaccess` files that block direct access, and every PHP file in them stops at once if opened directly.
- CSS and JavaScript links include the file's change time, so browsers load updates right away.

## Putting it online (InfinityFree)

1. In the InfinityFree client area, open **MySQL Databases** and create a database. Note the host name, database name, username and password.
2. Open that database's **phpMyAdmin → SQL** and run `01_schema.sql`, then `02_sample_data.sql` (and `04_more_sample_data.sql` if you want it). Use the original files: an export from XAMPP on Windows can change the table names to lowercase, and the online server treats `orders` and `ORDERS` as different tables.
3. Upload the PHP pages, `app/`, `views/` and `assets/` into `htdocs` with the **File Manager** (its unzip often fails, so upload the files and folders, or use FileZilla). Delete InfinityFree's `index2.html`.
4. In `htdocs`, create `config.php` from `config.example.php` with the hosting database values. Then open `setup-password.php` on the live site and paste the line it gives into `config.php`.
5. Log in on the live site. Never put `config.php` or the hosting password on GitHub or in screenshots.

Free subdomains with a bare login page are sometimes flagged as phishing, and InfinityFree suspends flagged accounts. This site opens on The Stall, works over HTTPS, and asks for a password only to change records, which lowers that risk.

## Database design

| Table | Purpose | PDF records | With 04 |
| --- | --- | ---: | ---: |
| CATEGORY | Item categories | 2 | 4 |
| ADDRESS | Customer addresses | 2 | 5 |
| CUSTOMER | People who order; each has one address | 3 | 6 |
| ITEM | Food and drinks with today's price | 2 | 10 |
| ORDERS | Who ordered, when, and the total | 3 | 10 |
| ORDER_DETAILS | Items in each order, with quantity and subtotal | 3 | 19 |
| SHIPMENT | Delivery of each order | 3 | 9 |
| PAYMENT | Payments for orders | 3 | 9 |
| **Total** | | **21** | **72** |

All relationships are one-to-many: CATEGORY → ITEM, ADDRESS → CUSTOMER, CUSTOMER → ORDERS, ORDERS → ORDER_DETAILS, ITEM → ORDER_DETAILS, ORDERS → SHIPMENT and ORDERS → PAYMENT.

## GitHub

Upload the folder to a repository (include `.gitignore` and the `.htaccess` files), check that `config.php` is not in it, and invite your instructor's username as a collaborator.

## Testing done

Tested with PHP 8.3 and MariaDB 10.11 (not on XAMPP for Windows itself):

- **SQL files:** they import cleanly with and without `04`.
- **Rules:** 69 automated checks of `save.php` passed. They cover the rules, subtotals, totals, deletes, guest access, the token, wrong actions and logout.
- **Sample data:** every sample record re-saves without changes. Lines of shipped or delivered orders are skipped because they are locked.
- **Browser:** the pop-ups, live subtotal, confirm box, "+ New address…", search and the phone layout were checked, with no JavaScript errors.

Run it once in your own XAMPP before submitting.
