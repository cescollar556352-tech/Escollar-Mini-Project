# Real Estate Management – Real Estate Management System
**Course:** IT9a/L – Professional Track for IT 3  
**Mini Project:** Web-Based Portfolio Management System  

---

## 🏠 Project Overview
A dynamic, database-driven Real Estate Management System built with **PHP** and **MySQL**. It features a public-facing property listing website and a full admin panel for managing properties, agents, and inquiries.

---

## ✅ Features Implemented

### Public Website
- Homepage with featured properties and live stats
- Property listings with **search/filter** (status, type, city, price range)
- Individual property detail page
- Inquiry/contact form per property
- Agents page
- General contact form

### Admin Panel (`/admin`)
- **Authentication** – secure login/logout with password hashing
- **Dashboard** – stats overview + recent activity
- **Properties CRUD** – add, edit, delete listings with image upload
- **Agents CRUD** – add, edit, delete agents
- **Inquiries** – view, update status (New → Read → Replied), delete

---

## 🛠 Tech Stack
| Layer | Technology |
|-------|-----------|
| Server-side | PHP 7.4+ |
| Database | MySQL 5.7+ |
| Frontend | HTML5, CSS3 (Vanilla — no frameworks) |
| Auth | PHP Sessions + `password_hash()` |

---

## 📁 File Structure
```
realestate/
├── index.php              ← Homepage
├── properties.php         ← Listings + filter
├── property.php           ← Property detail + inquiry
├── agents.php             ← Public agents page
├── contact.php            ← Contact form
├── includes/
│   ├── config.php         ← DB connection & constants
│   └── functions.php      ← Helpers (auth, sanitize, upload, etc.)
├── admin/
│   ├── login.php          ← Admin login
│   ├── logout.php
│   ├── dashboard.php      ← Admin home
│   ├── properties.php     ← Manage properties
│   ├── property_form.php  ← Add/Edit property form
│   ├── agents.php         ← Manage agents
│   └── inquiries.php      ← Manage inquiries
├── assets/
│   └── css/style.css
├── uploads/properties/    ← Uploaded images
└── database.sql           ← Database schema + sample data
```

---

## 🚀 Installation

### 1. Clone / Download
```bash
git clone https://github.com/YOUR_USERNAME/realestate.git
```
Place the `realestate/` folder inside your web server root (e.g. `htdocs/` for XAMPP).

### 2. Import the Database
1. Open **phpMyAdmin**
2. Create a new database named `realestate_db`
3. Import `database.sql`

### 3. Configure Database
Edit `includes/config.php`:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');      // your MySQL username
define('DB_PASS', '');          // your MySQL password
define('DB_NAME', 'realestate_db');
define('SITE_URL', 'http://localhost/realestate');
```

### 4. Run
Open your browser and navigate to:
```
http://localhost/realestate
```

---

## 🔑 Admin Credentials
| Field | Value |
|-------|-------|
| URL | `http://localhost/realestate/admin/login.php` |
| Username | `admin` |
| Password | `admin123` |

---

## 📋 CRUD Operations
| Entity | Create | Read | Update | Delete |
|--------|--------|------|--------|--------|
| Properties | ✅ | ✅ | ✅ | ✅ |
| Agents | ✅ | ✅ | ✅ | ✅ |
| Inquiries | ✅ (public form) | ✅ | ✅ (status) | ✅ |

---

## 📌 Notes
- Uploaded images are stored in `uploads/properties/`
- Passwords are hashed using PHP's `password_hash()` (bcrypt)
- All inputs are sanitized to prevent SQL injection and XSS
- Responsive design works on mobile and desktop
