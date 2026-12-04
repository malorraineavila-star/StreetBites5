# StreetBites Database Creation and Connection

Name: Lorraine Gillian [complete your full name]  
Section: [Your section]  
Subject: Fundamentals of Database Systems  
Project: StreetBites Order System  
Date completed: [Enter the actual date]

Complete this outline in Google Docs with screenshots from your own XAMPP and hosting setup. Replace each placeholder only after you finish that step, and do not describe unfinished work as finished.

## Project purpose

Explain how the system records StreetBites' item categories and items, customers and their addresses, orders and the items in each order, shipments and payments.

## Normalization and ERD

- Show the raw data, UNF, 1NF, 2NF and 3NF tables from your PDF.
- Explain the corrections made for the database (README, "From the PDF to the database"): Gill as customer 1 and Ron as customer 3, quantity 1 instead of 1899-12-31, number keys, and order_detail_id with UNIQUE (order_id, item_id).
- Evidence 1: [Corrected ERD: erd/StreetBites.vuerd.json opened in ERD Editor]
- Explain the seven one-to-many relationships, and that ORDER_DETAILS resolves the many-to-many relationship between ORDERS and ITEM.

## GitHub repository

- Repository URL: [Paste the actual repository URL]
- Collaborator username required by the assignment: [Instructor's username]
- Invitation status: [What you actually saw]
- Evidence: [Screenshots of the repository files and the collaborator invitation]

## Database creation

- Database name: streetbites
- Database tool and actual version: [Your installed version]
- Evidence 2: [The new database]
- Evidence 3: [All eight tables in Structure]
- Evidence 4: [ORDER_DETAILS columns, primary key, foreign keys, UNIQUE key and types]

## Sample records

The PDF data has 21 records in eight tables (3 orders). [If you also imported 04_more_sample_data.sql, write 72 records and 10 orders.]

- Evidence 5: [Successful data import]
- Evidence 6: [ORDERS in Browse]
- Evidence 7: [Results of 03_verify.sql: counts, order total check, the raw table rebuilt with JOINs]

## PHP database connection

| Setting | Actual value |
| --- | --- |
| Database name | [Your value] |
| Database username | [Your value] |
| Database password | [Your local demonstration value; write "empty" if it really is empty] |
| Database host | [Your value] |
| Database port | [Your value] |
| Connection code | app/Database.php (values from config.php) |

- Evidence 8: [The connection code, with no private passwords visible]
- Evidence 9: [The Stall showing the sales, collected and unpaid totals]
- Observed test result: [What actually happened]

## Website features

Explain that the pop-up forms are sent to save.php, that one class per table (app/Tables/) checks the rules, that every query uses PDO prepared statements, and that the subtotal and order total are recalculated in a transaction whenever an order item changes.

- Evidence 10: [Admin login page]
- Evidence 11: [Orders page with stages and balances]
- Evidence 12: [Adding an item to an order in the pop-up, and the order total changing]
- Evidence 13: [A rule in action, for example adding an item to a shipped order, or a payment larger than the total]
- Evidence 14: [Deleting a customer who has orders being refused, explained with ON DELETE RESTRICT]

## Hosting

- Provider: [InfinityFree or Hostinger]
- Live URL: [Your site address]
- Deployment status: [Actual status]
- Evidence 15: [Hosting dashboard, with no passwords visible]
- Evidence 16: [The live site in the browser, showing the URL]

## Conclusion

Briefly describe what you completed, any problems you ran into, and what happened when you tested the database connection. Describe any remaining work honestly.
