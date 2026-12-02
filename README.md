# 🏠 Wealthome — Project Documentation

Wealthome is a modern, premium Real Estate Management System built with PHP and MySQL. It provides a seamless experience for both potential property buyers (front-end) and administrators managing the listings and inquiries (back-end).

---

## 🚀 Technology Stack

- **Backend**: PHP 8.x (using PDO for secure database interactions)
- **Frontend**: HTML5, Vanilla CSS3 (Custom design system), Vanilla JavaScript
- **Database**: MySQL (Database name: `projetw`)
- **Icons & Fonts**: Google Fonts (Inter), Custom SVG icons
- **Animations**: CSS Transitions & Scroll-triggered animations

---

## 📂 Project Structure

```text
ilyass-kh/
├── api/                # Internal AJAX endpoints
│   ├── auth.php        # JSON-based authentication handlers
│   ├── inquiries.php   # Inquiry creation and management API
│   └── properties.php  # Property data and filtering API
├── assets/             # Static resources
│   ├── css/            # Style sheets (Design system, responsive layouts)
│   ├── images/         # Property images and branding elements
│   └── js/             # Client-side logic and UI interactions
├── basse/              # Database backups and schema files
│   └── database.sql    # Raw SQL schema for manual import
├── config/             # Core configurations
│   ├── db.php          # PDO Database connection singleton
│   └── auth.php        # Authentication middleware and session logic
├── includes/           # Reusable PHP components (Header, Footer, etc.)
├── admin_*.php         # Administrative dashboard and management pages
├── index.php           # Main landing page
├── properties.php      # Public property listing page
├── about.php           # Company information page
├── contact.php         # Contact and inquiry page
├── login.php           # Secure admin login
├── logout.php          # Session termination
└── setup.php           # Initial database migration and seeding script
```

---

## 🛠 Main Features

### 👤 Client-Facing (Public)
1. **Premium Landing Page**: A high-end, responsive homepage showcasing featured properties and services.
2. **Dynamic Property Filter**: Users can browse properties with details like price, area (sqft), beds, and baths.
3. **Inquiry System**: Professional contact forms allowing visitors to inquire about specific properties directly.
4. **Responsive Design**: Fully optimized for mobile, tablet, and desktop viewing.

### 🛡 Admin-Facing (Management)
1. **StadiumTick Dashboard**: A modern, sidebar-based control panel with real-time statistics.
2. **Property Management**:
    - **Add/Edit**: Upload property images, set pricing, and details.
    - **Status Control**: Mark properties as `Available`, `Sold`, or `Rented`.
3. **Inquiry Management**:
    - Centralized list of all client messages.
    - Status tracking (`New`, `Read`, `Replied`).
4. **Secure Authentication**: Protected admin routes using `bcrypt` password hashing and session management.
5. **Modern UI**: Custom logout modals and glassmorphism-inspired components.

### 🔌 Internal API Endpoints
Wealthome uses an internal REST-like API for dynamic content:
- **`api/properties.php`**: Provides property data as JSON for the public filters.
- **`api/inquiries.php`**: Handles contact form AJAX submissions and admin inquiry updates.
- **`api/auth.php`**: Validates credentials and manages session state via AJAX.

---

## 🗄 Database Schema

The system uses the `projetw` database with the following key tables:

- **`local`**: Stores property data (Title, Type, Price, Address, Specs, Images).
- **`inquiries`**: Stores client messages and links them to property IDs.
- **`admins`**: Stores encrypted credentials for dashboard access.
- **`proprietaire`**: Stores information about property owners or agents.
- **`client`**: Tracks client details from inquiries.

---

## 🔑 Security Features

- **PDO Prepared Statements**: Prevents SQL Injection attacks across all database queries.
- **Bcrypt Hashing**: Secure storage of administrative passwords.
- **Authentication Middleware**: The `require_admin()` function ensures only authorized users can access the dashboard.
- **Session Protection**: Secure session handling to prevent unauthorized access.

---

## ⚙️ Installation & Setup

1. **Environment**: Use a local server environment like **Laragon**, **XAMPP**, or **WampServer**.
2. **Database Setup**:
   - Create a MySQL database named `projetw`.
   - Update `config/db.php` with your local database credentials.
3. **Initial Migration (Recommended)**:
   - Visit `http://localhost/ilyass-kh/setup.php` in your browser.
   - This will automatically create all tables and seed 8 default properties and an admin user.
4. **Alternative Migration**:
   - Manually import `basse/database.sql` into your MySQL database using phpMyAdmin or a CLI.
5. **Admin Credentials**:
   - **Username**: `admin`
   - **Password**: `admin123`
6. **Cleanup**: After setup, delete `setup.php` for security reasons.

---

## 🎨 Design Philosophy
Wealthome follows a "Premium & Minimalist" aesthetic. It utilizes:
- **Glassmorphism**: Subtle blurs and transparency for a modern feel.
- **Variables-based CSS**: A central root system for colors, spacing, and shadows (`style-guide.md`).
- **Interactive Elements**: Hover states, smooth scrolling, and animated modals.

---
*Documentation generated by Antigravity.*



give me a rapport like this im showing you based on the project_details.md i showing you

Change all colors in the website to blue.
Replace any color that is not blue (like purple, pink, etc.) with the same blue used in the buttons.
Make all elements (buttons, cards, icons, badges) consistent with this blue color.
Keep the design clean and professional.
Give me ready-to-use CSS.
Generating
