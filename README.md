# Student Marketplace

**Live Website:** [https://student-marketplace.infinityfreeapp.com/](https://student-marketplace.infinityfreeapp.com/)

## Project Overview
Student Marketplace is a web-based platform where university students can buy and sell new or used books, gadgets, and study-related items. It provides dedicated Buyer and Seller portals with account authentication, product browsing, search, cart management, Cash on Delivery (COD) checkout, listing management, and real-time order status tracking.

## Tech Stack
- **Frontend:** HTML5, CSS3, Tailwind CSS
- **Backend:** PHP (MySQLi)
- **Database:** MySQL (managed via MySQL Workbench)
- **Design & Prototyping:** Figma
- **Hosting:** InfinityFree (Apache / PHP / MySQL with SSL/HTTPS)

## Setup Instructions
1. Clone or download this repository into your local server folder (e.g., `htdocs/` in XAMPP).
2. Open **MySQL Workbench** (or phpMyAdmin) and create a new database named `marketplace`.
3. Import the `.sql` database file located in the `/docs` folder into your database.
4. Open `db.php` and update the database credentials:
   ```php
   $host     = "localhost";
   $username = "root";
   $password = ""; 
   $database = "marketplace";
