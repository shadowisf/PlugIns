# 🔌 Plug-Ins

A small PHP and MySQL database project for Plug-Ins, a computer and electronics shop in the UAE.

Shop staff use four plain web pages to add customers, place orders, search the product list and print a daily order report. Behind them is a MySQL database that also tracks staff, suppliers, deals and sales.

<img width="1680" alt="Plug-Ins screenshot" src="https://github.com/shadowisf/Plug-insDatabase/assets/97739695/b204619e-1b44-4db9-81b0-1c1c98451eb6">

<br>

## Pages

| Page                   | What it's for                                                                                                                               |
| ---------------------- | ------------------------------------------------------------------------------------------------------------------------------------------- |
| `index_customer.php`   | Add a customer: name, email, contact number, and address (emirate, area, street). Saved by `insert_customer.php`.                           |
| `index_order.php`      | Place an order: pick the customer, staff member and product from the database, then enter quantity, total, payment method and date. Saved by `insert_order.php`. |
| `search_product.php`   | Search products by name or category. Results are shown by `display_product.php`.                                                            |
| `search_order.php`     | Daily report: every order placed on a given date (`YYYY-MM-DD`). Results are shown by `display_order.php`.                                  |

There is no login and no navigation between pages: open each one by its address.

<br>

## Tech stack

| Part     | What                                     |
| -------- | ---------------------------------------- |
| Pages    | PHP with `mysqli`, plain HTML            |
| Database | MySQL / MariaDB, run locally with XAMPP  |

```
PlugIns/
├─ SQL.txt                  # creates the plug-ins database with sample data
├─ index_customer.php       # add customer form
├─ insert_customer.php      #   saves it
├─ index_order.php          # place order form
├─ insert_order.php         #   saves it
├─ search_product.php       # product search form
├─ display_product.php      #   shows the results
├─ search_order.php         # daily order report form
└─ display_order.php        #   shows the report
```

### Data model

| Table                                    | Holds                                                                                    |
| ---------------------------------------- | ---------------------------------------------------------------------------------------- |
| `customer`, `staff`, `supplier`          | People and companies. Staff also have a department and salary.                           |
| `address`, `email`, `contact_number`     | Shared by all three: each row points to a customer, staff member or supplier.            |
| `emirate`                                | The seven emirates, used by `address`.                                                   |
| `product`                                | Name, category, price, stock and availability                                            |
| `product_supplier`                       | Which supplier provides which product                                                    |
| `order_`, `order_items`                  | An order (customer, staff member, total, payment method, date) and the products in it   |
| `deal`, `product_deal`                   | Discount periods (Ramadan, Black Friday and so on) and the products they apply to       |
| `sales`                                  | Sales by product, staff member and date                                                  |

`SQL.txt` also creates two views: `products_less_than_5` (products with fewer than 55 in stock, despite the name) and `sales_monthly_report` (this month's sales). It fills every table with sample data, and deleting a customer, staff member, supplier or product also deletes the rows linked to it.

### Security

- Every query uses prepared statements, so form input can't change the SQL.
- Values from the database and the form are escaped before they're printed on the page.
- There is no login: anyone who can open the pages can add data and read orders. Keep it on your own machine.
- Each PHP file connects with XAMPP's default local account (`root`, no password) to the `plug-ins` database. If your MySQL is set up differently, change the `mysqli_connect` lines in each file.

### Known issues

- The emirate list on `index_customer.php` doesn't match the `emirate` table for IDs 3 to 6. The form has 3 Ras Al Khaimah, 4 Abu Dhabi, 5 Ajman, 6 Umm Al Quwain; the database has 3 Abu Dhabi, 4 Ajman, 5 Umm Al Quwain, 6 Ras Al Khaimah.
- `contact_number` holds at most 13 characters, so type the number without dashes (for example `+971501234567`), even though the form suggests `+971-XX-XXXXXXX`.
- The order total is typed in by hand, not worked out from the product price.

<br>

## Running it locally

Requires **XAMPP** (Apache, PHP and MySQL/MariaDB).

1. Open the XAMPP control panel and start **Apache** and **MySQL**.
2. Go to http://localhost/phpmyadmin, open the **SQL** tab, paste the contents of `SQL.txt` and click **Go**. This creates the `plug-ins` database.
3. Put this folder in XAMPP's `htdocs` folder, for example as `htdocs/PlugIns`:
   - Windows: `C:\xampp\htdocs\`
   - macOS: `/Applications/XAMPP/xamppfiles/htdocs/`
4. Open http://localhost/PlugIns/index_customer.php, or any of the other pages listed above.
