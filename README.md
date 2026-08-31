# E-Commerce Management System

## Project Description

The E-Commerce Management System is a web-based application developed to manage products and basic user accounts in an organized way.

The system allows users to create an account, log in securely, access a protected dashboard, and manage product information. It provides basic product management features such as adding, viewing, editing, deleting, searching, and filtering products.

The project is developed as a practical web development application using PHP and MySQL.

---

## Technologies Used

- HTML5
- CSS3
- JavaScript
- PHP
- MySQL
- XAMPP
- phpMyAdmin

---

## Main Features

### User Authentication

- User registration
- User login
- Secure password hashing
- Session-based authentication
- Logout functionality
- Protected pages for authenticated users
- Form validation
- Duplicate email checking

### Dashboard

The dashboard provides an overview of the system, including:

- Total number of products
- Total registered users
- Low-stock products
- Recently added products
- Quick links for product management

### Product Management

The system supports complete CRUD operations:

- Add products
- View products
- Edit products
- Delete products

Each product contains:

- Product name
- Category
- Price
- Stock quantity
- Description
- Date added

### Search and Filtering

Users can:

- Search products by name
- Search products by description
- Filter products by category
- Clear search and filters

### Security and Validation

The application includes:

- Password hashing using PHP password functions
- Prepared SQL statements
- Input validation
- Session authentication
- Protected pages
- Output escaping to reduce security risks

### Responsive Design

The website is designed to work on:

- Desktop computers
- Laptops
- Tablets
- Mobile devices

---

## Project Structure

```text
ecommerce/
│
├── assets/
│   ├── css/
│   │   └── style.css
│   │
│   └── js/
│       └── script.js
│
├── config/
│   └── database.php
│
├── includes/
│   ├── header.php
│   ├── footer.php
│   └── auth.php
│
├── index.php
├── register.php
├── login.php
├── logout.php
├── dashboard.php
├── products.php
├── add_product.php
├── edit_product.php
├── delete_product.php
│
└── README.md
