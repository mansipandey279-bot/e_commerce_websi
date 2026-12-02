import os
from create_pdf import CanvasPDF


def add_file_map_section(pdf):
    pdf.add_page()
    pdf.add_title("1. Complete Project File Map (Where Every Feature Lives)")
    pdf.add_paragraph(
        "Teachers very often point at a feature on the screen and ask: 'Which file handles this?' Memorize this quick table so you can open the exact file in seconds."
    )

    pdf.add_table(
        ["Feature / Module", "Frontend File(s)", "Backend / DB File(s)"],
        [
            ["Storefront & Product Grid", "index.html, js/app.js", "api/products.php"],
            ["Category Filter Pills", "index.html, js/app.js", "api/categories.php"],
            ["Live Search & Sorting", "index.html, js/app.js", "api/products.php"],
            ["Shopping Bag Drawer (Cart)", "index.html, js/app.js", "Browser localStorage"],
            ["Product Detail & Reviews", "product-detail.html", "api/products.php?id=..."],
            ["Open Image Library Search", "js/image-api.js, index.html", "api/image_search.php"],
            ["Checkout & Coupon Check", "checkout.html, js/checkout.js", "api/coupons.php, api/checkout.php"],
            ["Order Receipt / Invoice", "order-success.html", "api/orders.php?order_number=..."],
            ["Admin Add Product & Orders", "admin.html, js/image-api.js", "api/products.php, api/orders.php"],
            ["MySQL Connection & Auto-Setup", "api/status.php (indicator)", "config/db.php, database/schema.sql"],
            ["Sample Products & Coupons", "js/app.js (offline fallback)", "database/seed.sql, api/setup_db.php"],
            ["Light & Premium UI Design", "css/style.css", "Google Fonts + CSS Variables"]
        ],
        col_widths=[145, 165, 189]
    )

    pdf.add_callout(
        "Quick Viva Tip: How Everything Connects",
        "HTML builds the structure, CSS makes it look clean and premium, JavaScript handles clicks and sends requests using fetch(), PHP processes the request and talks to MySQL using PDO, and MySQL saves or returns the data."
    )


def add_html_css_viva(pdf):
    pdf.add_page()
    pdf.add_title("2. HTML & CSS Fundamentals (Viva Q&A)")

    qas = [
        (1, "Why did you use HTML5 semantic tags instead of only <div> tags?",
         "Semantic tags like <header>, <nav>, <main>, <section>, <aside>, and <footer> clearly describe what each part of the page does. For example, in index.html, <header> holds the top bar, <main> holds the product catalog, and <aside id='cartDrawer'> holds the sliding shopping bag. This helps browsers, search engines (SEO), and screen readers understand the page."),
        (2, "What is the difference between id and class in HTML/CSS?",
         "An 'id' must be unique for one single element on the page (for example id='productsGrid' or id='cartBadge' in index.html), so JavaScript can quickly target it with document.getElementById(). A 'class' can be reused on many elements (for example class='product-card' or class='btn-primary' in css/style.css) to apply the same styling to all of them."),
        (3, "What does <meta name='viewport' ...> do at the top of every HTML file?",
         "It tells mobile and tablet browsers to match the screen width and set zoom to 1.0. Without it, a phone browser shrinks the whole desktop layout into a tiny unreadable page."),
        (4, "How did you make the product grid responsive for mobile and desktop in css/style.css?",
         "We used CSS Grid with 'grid-template-columns: repeat(auto-fill, minmax(280px, 1fr))'. This tells the browser: fit as many 280px cards per row as possible, and automatically wrap extra cards onto the next row on smaller screens."),
        (5, "What is the difference between Flexbox and CSS Grid in your project?",
         "Flexbox is 1-dimensional (one row or one column), so we used it for the navbar, cart item rows, and button groups. CSS Grid is 2-dimensional (rows and columns together), so we used it for the product catalog (.products-grid) and checkout layout (.checkout-grid)."),
        (6, "Why did you put colors inside :root { ... } in css/style.css?",
         ":root stores CSS Custom Properties (variables) like --bg-secondary: #fbfaf8 and --accent-gold: #c5a880. If we want to change the gold color across the whole website, we only edit that one line in :root instead of searching through hundreds of lines of CSS."),
        (7, "How is the frosted-glass top navbar effect created?",
         "In css/style.css (.site-header), we combined a semi-transparent background (--bg-glass: rgba(255,255,255,0.88)) with 'backdrop-filter: blur(14px)' and 'position: sticky; top: 0;' so the header stays at the top and softly blurs content scrolling behind it."),
        (8, "How does the Print Receipt button work on order-success.html?",
         "In order-success.html, there is an '@media print' CSS rule that hides buttons and headers (.no-print) and prints only the receipt card (.success-container) cleanly when window.print() is called.")
    ]
    for num, q, a in qas:
        pdf.add_viva_qa(num, q, a)


def add_js_features_viva(pdf):
    pdf.add_page()
    pdf.add_title("3. JavaScript & Interactive Features (Viva Q&A)")

    qas = [
        (9, "Where does the storefront load products when index.html opens?",
         "At the bottom of js/app.js, DOMContentLoaded calls Store.init(). That calls Store.fetchCategories() and Store.fetchProducts(), which use fetch() to request JSON from api/categories.php and api/products.php, and then Store.renderProducts() builds the HTML cards inside #productsGrid."),
        (10, "What is fetch() and async / await in js/app.js?",
         "fetch() sends an HTTP request to our PHP backend in the background without reloading the webpage. 'async' marks a function as asynchronous, and 'await' pauses that function until the server responds, keeping the UI smooth and readable."),
        (11, "How does live search work, and what is debouncing in handleSearch()?",
         "In index.html, the search input has oninput='Store.handleSearch(this.value)'. Instead of calling the PHP API on every single keystroke, handleSearch() in js/app.js uses setTimeout(..., 280) and clearTimeout(). It waits 280 milliseconds after the user stops typing before sending one clean request to api/products.php."),
        (12, "How does the Shopping Bag (Cart) remember items across pages and page reloads?",
         "The cart array is saved in the browser's localStorage under the key 'aura_cart' using JSON.stringify(this.cart) inside saveCartToStorage() in js/app.js. When you move to checkout.html, js/checkout.js reads localStorage.getItem('aura_cart') and converts it back with JSON.parse()."),
        (13, "What is the difference between localStorage and sessionStorage in your project?",
         "localStorage stays saved in the browser even if you close the tab or restart the browser (used for 'aura_cart' and 'aura_pending_orders'). sessionStorage is temporary for the current browser tab only (used for 'aura_last_order' to show the receipt immediately on order-success.html)."),
        (14, "How does the Free Shipping progress bar in the cart drawer work?",
         "In renderCartItems() inside js/app.js, we calculate the subtotal and compare it against $150.00. The percentage (subtotal / 150 * 100, capped at 100%) sets the CSS width of #shippingMeterFill, and checkout.php applies $0 shipping if subtotal >= 150, else $15."),
        (15, "How does the Open Image Library API feature work?",
         "In js/image-api.js (OpenImageAPI.search), typing a keyword like 'watch' or 'bag' queries our PHP proxy api/image_search.php, and can also fall back to the public DummyJSON API (dummyjson.com/products/search) or curated Unsplash CDN URLs. In admin.html and Quick View, clicking an image updates the image URL immediately."),
        (16, "What happens if PHP or MySQL is offline when someone opens index.html?",
         "In js/app.js, if fetch('api/products.php') fails, Store.filterClientFallback() runs on a built-in fallback catalog so products, search, categories, and cart still work. And in js/checkout.js, if an order is placed while MySQL is offline, it saves in 'aura_pending_orders' and auto-syncs to XAMPP MySQL when MySQL comes back online.")
    ]
    for num, q, a in qas:
        pdf.add_viva_qa(num, q, a)


def add_mysql_id_viva(pdf):
    pdf.add_page()
    pdf.add_title("4. MySQL Database, Connection & Where 'id' Comes From")

    qas = [
        (17, "How does PHP connect to the XAMPP MySQL database? (Which file?)",
         "In config/db.php, the function getDBConnection() uses PDO (PHP Data Objects). It connects to host '127.0.0.1', port '3306', database 'ecommerce_store', username 'root', and blank password '' (standard XAMPP defaults)."),
        (18, "Why did you use PDO instead of mysqli?",
         "PDO supports 12+ databases (not just MySQL), has clean try-catch error handling with PDOException, and supports secure Prepared Statements with both '?' and ':name' placeholders."),
        (19, "Where does the 'id' column come from in your tables? Do we type it manually?",
         "No! In database/schema.sql and config/db.php, every table's 'id' column is defined as 'id INT AUTO_INCREMENT PRIMARY KEY'. MySQL automatically generates 1, 2, 3... every time a new row is inserted. We never pass 'id' manually in INSERT queries."),
        (20, "How does PHP know the newly created order 'id' to save order_items?",
         "Right after inserting the row into the 'orders' table in api/checkout.php, PHP calls '$orderId = (int)$pdo->lastInsertId();'. MySQL returns the exact auto-generated ID of that new order, and PHP uses $orderId as the foreign key when inserting each item into 'order_items'."),
        (21, "What is a Primary Key vs a Foreign Key in your database?",
         "A Primary Key (like 'id' in categories, products, orders) uniquely identifies every row in its own table. A Foreign Key links two tables together: for example, 'category_id' in 'products' points to 'categories(id)', 'order_id' in 'order_items' points to 'orders(id)', and 'product_id' in 'reviews' points to 'products(id)'."),
        (22, "What does ON DELETE CASCADE do in schema.sql?",
         "If a parent record is deleted (for example, deleting an order in 'orders' or a category in 'categories'), MySQL automatically deletes its child rows in 'order_items' or 'products' so no orphan broken records remain."),
        (23, "How is the database created automatically without manual phpMyAdmin import?",
         "In config/db.php, getDBConnection(true) runs 'CREATE DATABASE IF NOT EXISTS ecommerce_store' and then ensureDatabaseSchema($pdo) creates all 6 tables using 'CREATE TABLE IF NOT EXISTS'. If the 'categories' table has 0 rows, it automatically runs database/seed.sql once. We also have api/setup_db.php for a manual 1-click reset."),
        (24, "Why do you use beginTransaction(), commit(), and rollBack() in api/checkout.php?",
         "Placing an order does 3 database writes: insert into 'orders', insert into 'order_items', and subtract stock in 'products'. Wrapping them in a transaction ensures all 3 succeed together (commit) or, if anything fails, all 3 are undone (rollBack) so you never get half-saved orders.")
    ]
    for num, q, a in qas:
        pdf.add_viva_qa(num, q, a)


def add_api_security_viva(pdf):
    pdf.add_page()
    pdf.add_title("5. REST API, Data Flow & Security (Viva Q&A)")

    qas = [
        (25, "What is an API and how are your PHP API files organized?",
         "An API (Application Programming Interface) is the bridge between our frontend (HTML/JS) and database (MySQL). All our API endpoints live inside the 'api/' folder: products.php, categories.php, coupons.php, checkout.php, orders.php, status.php, setup_db.php, and image_search.php. Each returns structured JSON."),
        (26, "How does PHP receive JSON data sent by JavaScript fetch() in checkout.php?",
         "In js/checkout.js, fetch() sends JSON in the request body with header 'Content-Type: application/json'. In PHP (api/checkout.php), we read raw body data using \"file_get_contents('php://input')\" and convert it into a PHP array using \"json_decode(..., true)\"."),
        (27, "How does PHP send data back to JavaScript?",
         "In config/db.php, our helper sendJsonResponse($data, $statusCode) sets the HTTP status code (like 200 OK, 201 Created, 400 Bad Request, 404 Not Found), sets the header 'Content-Type: application/json', and prints json_encode($data)."),
        (28, "What is SQL Injection and how did you prevent it?",
         "SQL Injection happens when a user types SQL code (like ' OR 1=1) into a search box or form and the server runs it directly. We prevented it everywhere by using PDO Prepared Statements ($pdo->prepare('... WHERE id = ?') and $stmt->execute([$id])), where user input is treated strictly as text data, never SQL commands."),
        (29, "How does coupon validation work securely?",
         "When the user clicks Apply on checkout.html, js/checkout.js sends the code and subtotal to api/coupons.php. Even more importantly, when the order is submitted to api/checkout.php, the server re-checks the coupon and recalculates subtotal, discount, shipping fee, and total on the PHP backend so nobody can fake a $0 price in browser DevTools!"),
        (30, "How does product stock get updated when someone buys an item?",
         "Inside the transaction in api/checkout.php, for every purchased item, PHP runs: 'UPDATE products SET stock = GREATEST(0, stock - ?) WHERE id = ?'. GREATEST(0, ...) prevents stock from ever going negative."),
        (31, "How does the Admin page (admin.html) update order status in MySQL?",
         "In admin.html, loadAdminOrders() fetches all orders from api/orders.php (which joins each order with its order_items). Changing the status dropdown calls updateOrderStatus(), which sends a POST JSON request ({order_id, order_status}) to api/orders.php, running an UPDATE orders SET order_status = ? WHERE id = ? query."),
        (32, "How were you able to open admin.html from another desktop on the same Wi-Fi?",
         "By default, '127.0.0.1:8000' only listens on the same PC. Starting PHP with '0.0.0.0:8000' tells the server to listen on all network adapters, so another computer on the same LAN/Wi-Fi can open http://<This-PC-IP>:8000/admin.html and read/write the same XAMPP MySQL database.")
    ]
    for num, q, a in qas:
        pdf.add_viva_qa(num, q, a)


def main():
    out_path = r"C:\excel\website\Aura_Luxe_Viva_Questions_Guide.pdf"
    pdf = CanvasPDF(out_path)

    # Cover Page
    pdf.add_page()
    pdf.draw_rect(
        pdf.margin_x, 50,
        pdf.page_w - 2 * pdf.margin_x, pdf.page_h - 100,
        fill_rgb=(0.98, 0.99, 1.0), stroke_rgb=(0.8, 0.85, 0.92), line_w=1.5
    )

    pdf.cursor_y = pdf.page_h - 115
    pdf.draw_text("COLLEGE PRACTICAL & VIVA PREPARATION GUIDE", pdf.margin_x + 30, pdf.cursor_y, font_tag="F2", size=9, rgb=(0.02, 0.45, 0.70))

    pdf.cursor_y -= 34
    pdf.draw_text("E-Commerce Website Viva Q&A", pdf.margin_x + 30, pdf.cursor_y, font_tag="F2", size=22, rgb=(0.06, 0.10, 0.20))
    pdf.cursor_y -= 24
    pdf.draw_text("Fundamentals, Code Locations, MySQL Connection, IDs & APIs", pdf.margin_x + 30, pdf.cursor_y, font_tag="F1", size=12, rgb=(0.35, 0.42, 0.52))

    pdf.cursor_y -= 24
    pdf.draw_line(pdf.margin_x + 30, pdf.cursor_y, pdf.page_w - pdf.margin_x - 30, pdf.cursor_y, rgb=(0.82, 0.86, 0.90), line_w=1)

    pdf.cursor_y -= 28
    pdf.draw_text("What Is Inside This Guide (Easy Language Answers):", pdf.margin_x + 30, pdf.cursor_y, font_tag="F2", size=10, rgb=(0.1, 0.15, 0.25))
    pdf.cursor_y -= 18
    sections = [
        "1. Complete File Map: Exact file path for every website feature",
        "2. HTML5 & CSS3 Fundamentals: Semantic tags, Grid, Flexbox, :root, Print CSS",
        "3. JavaScript Features: fetch(), async/await, Debounced Search, LocalStorage",
        "4. MySQL & PDO Connection: How PHP connects, where 'id' comes from, Transactions",
        "5. REST API & Security: JSON, GET vs POST, SQL Injection, Server-side Totals",
        "32 Structured Viva Questions & Clear Answers Ready for Examiner Questions"
    ]
    for s in sections:
        pdf.draw_text("•  " + s, pdf.margin_x + 38, pdf.cursor_y, font_tag="F1", size=9.2, rgb=(0.2, 0.25, 0.35))
        pdf.cursor_y -= 16

    meta_box_y = 120
    meta_box_h = 135
    pdf.draw_rect(
        pdf.margin_x + 30, meta_box_y,
        pdf.page_w - 2 * pdf.margin_x - 60, meta_box_h,
        fill_rgb=(1.0, 1.0, 1.0), stroke_rgb=(0.75, 0.80, 0.88), line_w=1
    )

    labels = [
        ("PROJECT:", "AURA LUXE E-Commerce Website (Static HTML/CSS/JS + PHP + MySQL)"),
        ("DATABASE:", "XAMPP MySQL / MariaDB (ecommerce_store, 6 Relational Tables)"),
        ("API LAYER:", "PHP 8 PDO REST Endpoints in /api/*.php (JSON format)"),
        ("IMAGE API:", "Unsplash Open CDN & DummyJSON Open Product Library"),
        ("PURPOSE:", "Easy-to-explain Viva Voce Reference for College Evaluation")
    ]
    cur_m_y = meta_box_y + meta_box_h - 22
    for l_title, l_val in labels:
        pdf.draw_text(l_title, pdf.margin_x + 45, cur_m_y, font_tag="F2", size=8.0, rgb=(0.4, 0.45, 0.55))
        pdf.draw_text(l_val, pdf.margin_x + 125, cur_m_y, font_tag="F1", size=8.5, rgb=(0.08, 0.12, 0.22))
        cur_m_y -= 22

    pdf.draw_text("Tip: Read Section 1 (File Map) first before entering your Viva!", pdf.margin_x + 95, 75, font_tag="F1", size=8.5, rgb=(0.45, 0.50, 0.60))

    add_file_map_section(pdf)
    add_html_css_viva(pdf)
    add_js_features_viva(pdf)
    add_mysql_id_viva(pdf)
    add_api_security_viva(pdf)

    pdf.build()


if __name__ == "__main__":
    main()
