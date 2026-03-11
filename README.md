# LaraCommerce 🛒

Welcome to **LaraCommerce**, a modern and robust e-commerce platform built with the Laravel framework. This project focuses on providing a smooth shopping experience with a strong emphasis on security and clean code architecture.

## ✨ Key Features

- **🛍️ Complete Shopping Flow:** From product discovery to a multi-step checkout.
- **🔐 Secure Authentication:** Fully integrated user registration and login system.
- **🛒 Dynamic Shopping Cart:** 
  - Real-time cart management.
  - Restricted "Add to Cart" access for authenticated users to ensure data consistency.
- **💳 Flexible Payments:** 
  - Support for multiple payment gateways: **Cash on Delivery**, **Credit/Visa**, and **Digital Wallets**.
  - Validation logic to ensure payment method selection before order placement.
- **🛡️ Advanced Security:**
  - **Secure Image Uploads:** Implemented magic-byte verification (MIME types) to ensure uploaded files are genuine images, protecting the server from malicious scripts.
  - CSRF protection and SQL injection prevention via Eloquent ORM.
- **📱 Responsive Design:** A clean, professional UI built with **Bootstrap 5**, fully optimized for mobile, tablet, and desktop views.

## 🛠️ Tech Stack

- **Backend:** Laravel (PHP 8.2+)
- **Frontend:** Blade Templates, CSS (Vanilla/Bootstrap), JavaScript (ES6)
- **Database:** MySQL
- **Icons:** FontAwesome / Bootstrap Icons

## 🚀 Getting Started

Follow these steps to set up the project on your local machine:

### 1. Prerequisites
Ensure you have **Composer**, **Node.js**, and a local server environment (like **XAMPP** or **Laravel Herd**) installed.

### 2. Installation
```bash
# Clone the repository
git clone https://github.com/yourusername/LaraCommerce.git
cd LaraCommerce

# Install PHP dependencies
composer install

# Install JS dependencies
npm install && npm run dev
```

### 3. Configuration
- Create a copy of the `.env` file:
  ```bash
  cp .env.example .env
  ```
- Generate the Application Key:
  ```bash
  php artisan key:generate
  ```
- Configure your database in the `.env` file:
  ```env
  DB_CONNECTION=mysql
  DB_HOST=127.0.0.1
  DB_PORT=3306
  DB_DATABASE=your_db_name
  DB_USERNAME=your_username
  DB_PASSWORD=your_password
  ```

### 4. Database Setup
```bash
# Run migrations and seed the database with sample data
php artisan migrate --seed
```

### 5. Final Steps
```bash
# Link storage for product images
php artisan storage:link

# Start the development server
php artisan serve
```

## 🧠 Why I Built This
This project was developed as a deep dive into Laravel's ecosystem. My goal was to move beyond basic CRUD operations and implement features that reflect real-world e-commerce challenges, such as secure file handling and complex checkout logic.

## 📄 License
Distributed under the MIT License. See `LICENSE` for more information.

---
*Built with passion by [Your Name]*
