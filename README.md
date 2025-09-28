# GUVI Internship - User Authentication System

This project is developed as part of the **GUVI Internship Task**.
It is a **Signup, Login, and Profile Management system** built using **HTML, CSS, Bootstrap, JavaScript (jQuery AJAX), PHP, MySQL, and Redis**.

## 📂 Folder Structure
assets/
 ├── css/
 └── js/
php/
 ├── db.php
 ├── login.php
 ├── register.php
 └── profile.php
index.html
login.html
register.html
profile.html

## 🚀 Tech Stack
- **Frontend**: HTML, CSS, Bootstrap, jQuery
- **Backend**: PHP (with Prepared Statements)
- **Database**: MySQL
- **Session Management**: Redis + LocalStorage
- **AJAX**: Used for all requests (No form submission)

## Screenshots
![Register](docs/register.png)
![Login](docs/login.png)
![Profile](docs/profile.png)
![db](docs/db.png)

## 🗄️ Database Setup (MySQL)
```sql
CREATE DATABASE guvi_task;
USE guvi_task;
CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(100) UNIQUE NOT NULL,
  password VARCHAR(255) NOT NULL,
  age INT DEFAULT NULL,
  dob DATE DEFAULT NULL,
  contact VARCHAR(15) DEFAULT NULL
);
```

## 🔑 Redis Setup
Run Redis server locally:
```bash
redis-server
```

## ▶️ How to Run
1. Clone this repo
2. Move to server directory (htdocs / var/www/html)
3. Import SQL above
4. Start Apache, MySQL, Redis
5. Open browser:
   - `http://localhost/register.html`
   - `http://localhost/login.html`
   - `http://localhost/profile.html`

## 👩‍💻 Author
- K.S.GEETHA AMIRTHA VARSHINI – Final Year B.Tech CSE
