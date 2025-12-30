📌 Task Scheduler System (Role-Based PHP Project)
🧠 Project Overview

This is a beginner-level PHP & MySQL task management system built to understand:

1. Authentication using PHP sessions

2. Role-based authorization (Admin vs User)

3. CRUD operations

4 Basic frontend + backend integration

The focus of this project is learning logic, not advanced architecture.

👥 User Roles

The system has two roles:

Role	user_role	Permissions
Admin	0	View all tasks, add, edit, delete tasks, manage users
User	1	View only their own tasks

🔐 Authentication Flow

1. User logs in

2. user_id and user_role are stored in $_SESSION

3. Every protected page checks session values before loading

4. Unauthorized users are redirected to sign_in.php

⚠️ Frontend button hiding is used only for UI, not security.

🛂 Authorization Logic

Authorization is enforced by:

SQL queries filtered by user_role

Backend PHP conditions (not JavaScript)

Example:

Admin fetches all records

Normal user fetches only their own records

🗄️ Database

MySQL (XAMPP)

Tables:

users

task

⚠️ Security Limitations (Known Issues)

This project intentionally keeps things simple.

Limitations:

SQL queries are not fully prepared statements

No CSRF protection

No password hashing upgrade

No middleware pattern

These will be addressed in future advanced projects.

🚀 How to Run Locally

Install XAMPP

Clone this repository

Place it inside:

htdocs/


Import the database using phpMyAdmin

Update database credentials in:

Requests/config.php


Start Apache & MySQL

Open browser:

http://localhost/taskSch/

📚 Learning Outcome

This project helped me understand:

Difference between authentication and authorization

Why backend validation matters

How role-based access control works

Common beginner mistakes in PHP projects

🧑‍💻 Author

Malik Talha
Beginner PHP Developer | Learning Backend & Security Concepts