# CRM System — ABB Robotics

A full-stack Customer Relationship Management web application built for ABB Robotics, enabling sales teams to manage customers, leads, and client interactions through a role-based interface. Developed as a group project at the University of Nottingham Malaysia (group of 3, 2025). I led the team and was responsible for the majority of the backend logic, database design, and frontend implementation.

## What It Does

The system supports two user roles with separate dashboards and access levels:

**Admin**
- Manage all users (add, update, delete)
- Assign customers to specific Sales Representatives
- Full access to customers, leads, and interactions

**Sales Representative**
- View and manage their assigned customers
- Track and update leads
- Log interactions (meetings, calls, emails)

All data is stored in a MySQL database and managed through phpMyAdmin, with PHP handling all server-side logic.

## Features

- Role-based authentication with hashed passwords (bcrypt)
- Separate dashboards for Admin and Sales Representative
- Full CRUD operations on customers, leads, and interactions
- Customer assignment system linking Sales Reps to specific accounts
- Interaction logging with type tracking (meeting, call, email)
- Clean, responsive UI built with HTML and CSS

## Tech Stack

| Layer | Technology |
|-------|-----------|
| Backend | PHP (procedural) |
| Database | MySQL |
| Frontend | HTML, CSS, JavaScript |
| Server | Apache via XAMPP |

## Database Schema

Four core tables:

- `users` — stores all accounts with role field (Admin / Sales)
- `customers` — customer records linked to assigned Sales Rep
- `leads` — potential customers with status tracking
- `interactions` — logs of all client communications per customer

## Setup

1. Install XAMPP and start Apache and MySQL
2. Clone or copy the project folder into `htdocs/`
3. Open phpMyAdmin and create a database named `crm_system`
4. Import the provided `crm_system.sql` file
5. Navigate to `localhost/crm_sales/index.php`

**Default credentials**

| Role | Email | Password |
|------|-------|----------|
| Admin | admin@gmail.com | admin123 |
| Sales | sales1@gmail.com | sales123 |

## Module

COMP2025: Databases and Interfaces — University of Nottingham Malaysia, 2025
