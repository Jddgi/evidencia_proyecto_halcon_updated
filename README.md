# HALCON Order Management System

## Project Description

HALCON Order Management System is a web-based logistics and order tracking platform developed to manage the complete lifecycle of customer orders.

The system allows different departments to interact with orders through role-based access control. Employees can create orders, manage order status, process logistics operations, and track deliveries from creation to final delivery.

The application includes public order tracking functionality, employee authentication, role management, logical deletion and restoration of orders, purchasing management, warehouse processing, and route delivery management.

---

# Technologies Used

- PHP 8.2
- Laravel 12
- MySQL
- Bootstrap 5
- Vue.js
- JavaScript
- HTML5
- CSS3
- Vite

---

# Installation Instructions

1. Clone the repository:

```bash
git clone <repository-url>
```

2. Enter the project directory:

```bash
cd halcon
```

3. Install PHP dependencies:

```bash
composer install
```

4. Install JavaScript dependencies:

```bash
npm install
```

---

# Configuration Instructions

Create a copy of the environment file:

```bash
cp .env.example .env
```

Generate the application key:

```bash
php artisan key:generate
```

Configure database credentials in the `.env` file:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=halcon
DB_USERNAME=root
DB_PASSWORD=
```

---

# How to Run the Application

Run the Laravel server:

```bash
php artisan serve
```

Run Vite:

```bash
npm run dev
```

Access the application:

```text
http://127.0.0.1:8000
```

---

# Database Setup Instructions

Run migrations:

```bash
php artisan migrate
```

If seeders are available:

```bash
php artisan db:seed
```

---

# Administrator Information

Create an employee using the employee registration form.

Assign the role:

```text
Administrator
```

The administrator can access all employee management functions and administrative modules.

---

# Role Description

## Administrator

- Manage employees
- Assign roles
- Access administrative features

## Sales

- Create customer orders
- Search orders
- Edit order notes
- View order details
- Delete orders logically
- Restore deleted orders

## Purchasing

- Create purchase requests
- Monitor purchase requests
- Review supplier follow-up information

## Warehouse

- Review orders
- Change order status:
  - Ordered
  - In Process

## Route

- Change order status:
  - In Route
  - Delivered

- Manage delivery operations

---

# Order Lifecycle

The application manages orders using the following workflow:

```text
Sales
↓
Ordered

Warehouse
↓
In Process

Route
↓
In Route

Route
↓
Delivered
```

Each status change is reflected throughout the system, including:

- Administrative order views
- Order details
- Public order tracking

---

# Public Order Tracking

Customers can search orders using:

- Invoice Number

The system displays:

- Invoice Number
- Order Total
- Current Status

---

# Security Notes

Sensitive information such as:

- Database credentials
- Production passwords
- API tokens
- Secret keys

must not be committed to the repository.

The `.env` file should never be uploaded to version control.

---

# Developer

Juan de Dios Guzman Isaias

Diseño de Aplicaciones Web

TEC MILENIO
