# 🚗 Car Rental Portal

A full-stack web-based Car Rental Management System developed using **PHP, MySQL, HTML, CSS, Bootstrap, and JavaScript**.

This project was developed as a 6th Semester Major Project for BCA.

---

## 📌 Project Overview

Car Rental Portal is a dynamic web application designed to manage car rental operations efficiently. 

It allows users to browse cars, book vehicles, make payments, and manage their accounts. The system also includes a powerful admin dashboard to manage brands, vehicles, bookings, users, and payments.

---

## 🎯 Features

### 👤 User Module
- User Registration & Login
- Secure Password Hashing
- View Available Cars
- Car Booking System
- Booking History
- Payment Integration (Demo / Razorpay Ready)
- Profile Update
- Change Password
- Post Testimonials
- Logout

### 🛠 Admin Module
- Admin Login Dashboard
- Manage Vehicle Brands (Add / Delete)
- Manage Vehicles (Add / Delete with Image Upload)
- Manage Bookings (Confirm / Cancel)
- Manage Users
- Manage Testimonials (Activate / Deactivate)
- Manage Contact Queries
- Manage Subscribers
- View Payment Records
- Change Admin Password

### 🌐 Guest Module
- View Cars
- View Car Details
- Contact Us Form
- Browse Website Without Login

---

## 💳 Payment System

The system includes:
- Simulated Payment System (for demo purpose)
- Payment Status Tracking
- Transaction ID Generation
- Razorpay Integration (Optional for real payments)

---

## 🗄 Database Structure

Main Tables:

- users
- admin
- brands
- vehicles
- bookings
- payments
- testimonials
- contact_queries
- subscribers

Database used: **MySQL**

---

## 🛠 Technologies Used

### Frontend:
- HTML5
- CSS3
- Bootstrap 5
- JavaScript

### Backend:
- Core PHP (No Framework)

### Database:
- MySQL

### Server:
- XAMPP (Apache + MySQL)

---

## 🔐 Security Features

- Password Hashing using `password_hash()`
- Password Verification using `password_verify()`
- Prepared Statements (Prevents SQL Injection)
- Session Management
- Secure Admin Authentication

---

## 📂 Project Folder Structure