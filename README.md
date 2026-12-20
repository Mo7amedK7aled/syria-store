# Syria Store

An e-commerce store for kids' clothing and shoes, built with plain PHP and MySQL. No framework, no Composer, no build step: unzip it, import the database, and it runs.

Customers browse products by category, pick a size, add to a cart or a wishlist, and check out with cash on delivery. Admins manage products, orders and users from a dashboard.

## Features

- Storefront with category filters, site-wide search and product pages with size selection
- Cart and wishlist per logged-in user, with stock checks before an order is placed
- Checkout with cash on delivery, a fixed delivery fee, and an order confirmation showing the order number and total
- Admin dashboard for products, orders and users
- Responsive layout that works on mobile without horizontal scroll
- Local product and hero images, no hotlinks

## Tech stack

| Layer | Choice |
| --- | --- |
| Backend | PHP 8.4, PDO with prepared statements |
| Database | MySQL / MariaDB (InnoDB, utf8mb4) |
| Styling | Tailwind CSS, prebuilt into `css/tailwind.css` |
| Frontend | Vanilla JavaScript, no bundler |
| Icons | Font Awesome |

## Project structure

```
.
├── index.php              # home page, product grid, search
├── product.php            # single product, size selection
├── wishlist.php           # saved products
├── checkout.php           # cart review and order placement
├── login.php, signin.php  # sign in and register
├── logout.php
├── profile.php            # user profile
├── edit_profile.php
├── about.php
├── contact.php            # support, shipping, exchange and privacy sections
├── size-guide.php
├── admin_dashboard.php    # admin overview
├── admin_orders.php       # order management
├── add_product.php, edit_product.php, delete_product.php
├── edit_user.php, delete_user.php
├── actions/               # cart and wishlist endpoints
├── configs/               # database connection, header, helpers
├── assets/                # images, page-specific CSS and JS
├── css/                   # compiled Tailwind and custom styles
├── js/
└── database.sql           # full schema with sample data
```

## Database

Six tables: `users`, `products`, `cart_items`, `orders`, `order_items` and `wishlist`.

```mermaid
erDiagram
    users ||--o{ cart_items : "has"
    users ||--o{ orders : "places"
    users ||--o{ wishlist : "saves"
    products ||--o{ cart_items : "added to"
    products ||--o{ order_items : "included in"
    products ||--o{ wishlist : "saved in"
    orders ||--|{ order_items : "contains"

    users {
        int id PK
        varchar full_name
        varchar email
        varchar password
        varchar phone
        varchar address
        varchar profile_pic
        enum role
        timestamp created_at
    }

    products {
        int id PK
        varchar name
        text description
        decimal price
        varchar image_url
        enum category
        int stock_quantity
        varchar sizes
        timestamp created_at
    }

    cart_items {
        int id PK
        int user_id FK
        int product_id FK
        varchar size
        int quantity
        timestamp created_at
        timestamp updated_at
    }

    orders {
        int id PK
        int user_id FK
        decimal total_price
        decimal subtotal
        decimal shipping_fee
        enum status
        varchar customer_name
        varchar customer_email
        varchar customer_phone
        varchar customer_address
        varchar payment_method
        timestamp created_at
    }

    order_items {
        int id PK
        int order_id FK
        int product_id FK
        varchar product_name
        varchar size
        decimal price
        int quantity
    }

    wishlist {
        int id PK
        int user_id FK
        int product_id FK
        timestamp created_at
    }
```


## Getting started

Requirements: PHP 8.1 or newer with PDO MySQL, and MySQL or MariaDB. XAMPP or Laragon will do.

1. Copy the project folder into your web root, for example `htdocs/syria-store`.
2. Open phpMyAdmin and create a database named `syria_store`.
3. Select that database, open the Import tab, and import `database.sql`.
4. Edit `configs/db_connect.php` with your own host, database name, user and password.
5. Open `http://localhost/syria-store/index.php`.

## Demo accounts

| Role | Email | Password |
| --- | --- | --- |
| Admin | admin@syriastore.com | password123 |
| Customer | customer@syriastore.com | password123 |

These are sample accounts shipped with the database. Change the passwords before putting the site anywhere public.

## Configuration

Prices, the currency symbol and the delivery fee live in `configs/helpers.php`:

- `STORE_CURRENCY_SYMBOL` sets what is printed next to every price
- `STORE_SHIPPING_FEE` sets the flat delivery fee added at checkout
- `STORE_SUPPORT_PHONE` and `STORE_SOCIAL_LINKS` control the footer and support page

## Security notes

- Every query uses PDO prepared statements
- Every form and AJAX call carries a CSRF token
- Passwords are hashed with `password_hash()`
- Session cookies are `httponly` and `SameSite=Lax`
- Stock is decremented inside the order transaction and refuses to go negative

## License

Released for educational use.
