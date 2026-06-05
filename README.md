# TaskFlow – Task Management System

## Overview

TaskFlow is a web-based task management application developed using PHP and MySQL. The system helps users organize and manage their tasks efficiently through a simple and user-friendly interface. It also includes role-based access control, allowing administrators and users to have different permissions within the application.

## Features

### User Features
- User Registration
- Secure Login and Logout
- Create New Tasks
- View Personal Tasks
- Delete Tasks
- Personalized Dashboard

### Admin Features
- Admin Dashboard
- View Registered Users
- Manage User Roles
- Monitor System Activities

### Security Features
- Password Hashing
- Session Management
- Role-Based Access Control
- Protected Pages

## Technologies Used

### Frontend
- HTML5
- CSS3
- JavaScript

### Backend
- PHP

### Database
- MySQL

### Development Environment
- XAMPP

## Project Structure

```text
TaskFlow/
│
├── admin/
│   ├── dashboard.php
│   └── manage_users.php
│
├── user/
│   └── dashboard.php
│
├── actions/
│   ├── add_task.php
│   ├── delete_task.php
│   └── update_task.php
│
├── assets/
│   ├── css/
│   └── js/
│
├── includes/
│   └── db.php
│
├── login.php
├── register.php
├── logout.php
├── dashboard.php
└── index.php
```

## Installation Steps

1. Install XAMPP on your system.
2. Start Apache and MySQL from the XAMPP Control Panel.
3. Copy the project folder into:

```text
C:\xampp\htdocs\
```

or

```text
C:\xampp_new\htdocs\
```

4. Create a database named:

```sql
CREATE DATABASE taskflow;
```

5. Import the SQL file into the database.
6. Configure database credentials in `db.php`.
7. Open the application in a browser:

```text
http://localhost/taskflow
```

## Working

1. Users register with their details.
2. Login credentials are verified using the database.
3. After successful login, users are redirected to their dashboard.
4. Users can create, view, and delete tasks.
5. Administrators can manage users and assign roles.
6. All information is stored and retrieved from the MySQL database.

## Learning Outcomes

This project demonstrates:
- CRUD Operations
- User Authentication
- Session Handling
- Database Connectivity
- Role-Based Access Control
- Full-Stack Web Development Concepts

## Future Enhancements

- Task Status Tracking
- Task Editing Functionality
- Search and Filter Options
- Email Notifications
- Team Collaboration Features
- Dashboard Analytics

## Author

Developed as a Web Application Project using PHP, MySQL, HTML, CSS, and JavaScript.
