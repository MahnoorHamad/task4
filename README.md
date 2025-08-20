# Task 4 – REST API for Blog System

 RESTful API in Core PHP with MySQL. Minimal session-based auth, CRUD for posts, and role checks where needed.

## Tech Stack
 - PHP (Core PHP)
    - MySQL
    - Apache (XAMPP/Laragon)
    - HTML/CSS (basic)
    - Postman (for API tasks)

## Setup & Run
 1. Create a database in MySQL (phpMyAdmin): **`internship_tasks`** (or change in `config.php`).
    2. Import the SQL file in this folder (e.g., `database.sql`).
    3. Copy this folder into your webroot:
       - **XAMPP (Windows):** `C:/xampp/htdocs/task_4_–_rest_api_for_blog_system`
       - **Linux/Mac:** `/opt/lampp/htdocs/task_4_–_rest_api_for_blog_system`
    4. Update database credentials in `config.php` if needed.
    5. Start Apache & MySQL, then visit in browser:
       - `http://localhost/task_4_–_rest_api_for_blog_system/`



### API Routes
- `POST /auth/register`
- `POST /auth/login`
- `POST /auth/logout`
- `GET /posts`
- `GET /posts/{id}`
- `POST /posts`
- `PUT /posts/{id}`
- `DELETE /posts/{id}`


