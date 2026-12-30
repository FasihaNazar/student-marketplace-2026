# Student Marketplace

**Live Website:** [https://student-marketplace.infinityfreeapp.com/](https://student-marketplace.infinityfreeapp.com/)

## Project Overview
Student Marketplace is a web-based platform where university students can buy and sell new or used books, gadgets, and study-related items. It provides dedicated Buyer and Seller portals with account authentication, product browsing, search, cart management, Cash on Delivery (COD) checkout, listing management, and real-time order status tracking.

## Tech Stack
- **Frontend:** HTML5, CSS3, Tailwind CSS
- **Backend:** PHP (MySQL)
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
   $database = "student-marketplace";

 Team Roles:

| **Fasiha**|  Project & Deployment Lead | Frontend development (HTML/Tailwind CSS), Backend logic (PHP/MySQL), Database design & management (MySQL Workbench), InfinityFree hosting & SSL setup, **Jira** sprint & task management, Figma UI screens |
| **Sarina** | UI/UX & Project Coordination | Figma screen designs, **Jira** tracking, user stories & testing support |
| **Tayyaba** | UI/UX, Communication & Documentation Lead | Figma screen designs, **Jira** tracking, Slack workspace setup & team communication, project documentation |


**Project Links**
SLACK:https://app.slack.com/client/T0CU5MJUCQ5/C0CUCSW9J3B
FIGMA:https://www.figma.com/proto/pDBFvNLmdd5LcdLaaxfUgm/Student-Marketplace?node-id=114-231&p=f&t=qPd2L0tYSUyDtEFB-1&scaling=min-zoom&content-scaling=fixed&page-id=0%3A1&starting-point-node-id=114%3A231
JIRA:
