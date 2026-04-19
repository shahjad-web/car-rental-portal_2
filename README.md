# 🚗 Car Rental Management System

## 📌 Project Overview

The **Car Rental Management System** is a web-based application developed for **Zenith Travels**.  
It allows users to browse available vehicles, book cars online, make payments, and manage their bookings.  

The system also includes an Admin Panel for managing vehicles, bookings, testimonials, subscribers, and revenue tracking.

---

## 🏢 Company Name
**Zenith Travels**

---

## 🛠 Technologies Used

### Frontend:
- HTML
- CSS
- Bootstrap
- JavaScript

### Backend:
- PHP (Core PHP)

### Database:
- MySQL

### Server:
- XAMPP (Apache + MySQL)

---

## 👤 User Features

- User Registration & Login
- Browse Vehicles (Luxury / Comfort / Affordable)
- Vehicle Details View
- Booking with Date Selection
- Automatic Total Price Calculation
- Online Payment
- Booking History
- Submit Testimonials
- Contact Form
- Newsletter Subscription

---

## 🔐 Admin Features

- Secure Admin Login
- Dashboard with Statistics
- Manage Vehicles (Add / Edit / Delete)
- Manage Brands
- Manage Bookings (Confirm / Cancel)
- Revenue Tracking
- Manage Testimonials
- Manage Subscribers
- Manage Contact Queries

---

## 📊 Database Structure

The system includes the following main tables:

- admin
- users
- brands
- vehicles
- bookings
- payments
- testimonials
- subscribers
- contact_queries

---

## 🚀 How to Run the Project

1. Install XAMPP
2. Copy project folder into:


---

## 🔑 Default Admin Login

Username: admin  
Password: admin123  

---

## 📌 Project Objective

The objective of this project is to automate car rental operations by providing a secure, user-friendly online booking platform and administrative control system.

---

## ✅ Key Features

✔ Secure Login System  
✔ Category-Based Filtering  
✔ Booking & Payment Integration  
✔ Revenue Tracking  
✔ Professional Admin Dashboard  

---

## 📄 License

This project is developed for academic purposes (BCA Final Year Project).

---

⭐ If you like this project, consider giving it a star!

this is my SQL QUERY DATA BASE 

CREATE DATABASE IF NOT EXISTS car_rental_portal;
USE car_rental_portal;

-- ================= ADMIN TABLE =================
CREATE TABLE admin (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ================= USERS TABLE =================
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    phone VARCHAR(15),
    password VARCHAR(255) NOT NULL,
    address TEXT,
    city VARCHAR(100),
    country VARCHAR(100),
    reg_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ================= BRANDS TABLE =================
CREATE TABLE brands (
    id INT AUTO_INCREMENT PRIMARY KEY,
    brand_name VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ================= VEHICLES TABLE =================
CREATE TABLE vehicles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    brand_id INT,
    vehicle_title VARCHAR(150) NOT NULL,
    price_per_day DECIMAL(10,2) NOT NULL,
    fuel_type VARCHAR(50),
    model_year VARCHAR(10),
    seating_capacity INT,
    image VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (brand_id) REFERENCES brands(id) ON DELETE SET NULL
);

-- ================= BOOKINGS TABLE =================
CREATE TABLE bookings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    vehicle_id INT,
    from_date DATE,
    to_date DATE,
    message TEXT,
    status ENUM('Pending','Confirmed','Cancelled') DEFAULT 'Pending',
    booking_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (vehicle_id) REFERENCES vehicles(id) ON DELETE CASCADE
);

-- ================= PAYMENTS TABLE =================
CREATE TABLE payments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    booking_id INT,
    user_id INT,
    payment_method VARCHAR(50),
    transaction_id VARCHAR(100),
    amount DECIMAL(10,2),
    payment_status ENUM('Paid','Pending','Failed') DEFAULT 'Pending',
    payment_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (booking_id) REFERENCES bookings(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- ================= TESTIMONIALS TABLE =================
CREATE TABLE testimonials (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    message TEXT,
    status ENUM('Active','Inactive') DEFAULT 'Inactive',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- ================= CONTACT QUERIES TABLE =================
CREATE TABLE contact_queries (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    email VARCHAR(100),
    subject VARCHAR(150),
    message TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ================= SUBSCRIBERS TABLE =================
CREATE TABLE subscribers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(100) UNIQUE,
    subscribed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
