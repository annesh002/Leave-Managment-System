# 🏖️ Leave Management System — PHP + PDO + OOP

A web-based Leave Management System built with PHP, PDO (MySQL), OOP architecture, Bootstrap 5, and CSRF protection. Supports role-based access for Admin and Employee.

---

## 🚀 Features

### Employee
- View leave balance (by type and year)
- Apply for leave with date range and reason
- View past leave application history with status

### Admin
- View all leave requests from employees
- Approve / Reject pending leave applications
- Assign leave balance to employees by leave type

### Security
- Session-based authentication
- Role-based access control (Admin / Employee)
- CSRF token protection on all forms
- PDO prepared statements (SQL injection prevention)

---

## 🛠️ Tech Stack

| Technology | Purpose |
|---|---|
| PHP 8.x | Backend logic |
| PDO | Database access (prepared statements) |
| MySQL | Database |
| Bootstrap 5 | Frontend UI |
| OOP (Classes) | Structured, reusable code |
| CSRF Tokens | Form security |
| Sessions | Authentication |

---

## 📁 Project Structure

```
leave-management-system/
│
├── assets/
│   ├── include/
│   │   ├── db.php              ← PDO Database connection class
│   │   ├── auth.php            ← Auth class (check, adminOnly, employeeOnly)
│   │   └── csrf.php            ← CSRF generate & validate
│   │
│   ├── classes/
│   │   ├── leave_application.php  ← LeaveApplication class (apply, approve, reject)
│   │   ├── leave_balance.php      ← LeaveBalance class (assign)
│   │   └── leave_type.php         ← LeaveType class (create)
│   │
│   └── handlers/
│       ├── apply_leave.php        ← Handle leave application form POST
│       ├── approve_leave.php      ← Handle approve action
│       ├── reject_leave.php       ← Handle reject action
│       └── assign_balance.php     ← Handle balance assignment
│
├── index.php                   ← Home / entry point
├── login.php                   ← Login page
├── logout.php                  ← Session destroy + redirect
├── employee_dashboard.php      ← Employee: balance + history
├── leave_apply.php             ← Employee: apply leave form
├── leave_manage.php            ← Admin: manage all leaves + assign balance
└── README.md
```

---

## 🗄️ Database Setup

**1. Create the database**
```sql
CREATE DATABASE leave_managment_system;
USE leave_managment_system;
```

**2. Create tables**
```sql
CREATE TABLE employees (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    name       VARCHAR(100) NOT NULL,
    email      VARCHAR(150) UNIQUE NOT NULL,
    role       ENUM('Admin', 'Employee') DEFAULT 'Employee',
    status     ENUM('Active', 'Inactive') DEFAULT 'Active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE leave_types (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    name          VARCHAR(100) NOT NULL,
    yearly_limit  INT NOT NULL,
    carry_forward TINYINT(1) DEFAULT 0,
    status        ENUM('Active', 'Inactive') DEFAULT 'Active'
);

CREATE TABLE leave_balances (
    id               INT AUTO_INCREMENT PRIMARY KEY,
    employee_id      INT NOT NULL,
    leave_type_id    INT NOT NULL,
    year             YEAR NOT NULL,
    total_allocated  INT DEFAULT 0,
    remaining_days   INT DEFAULT 0,
    FOREIGN KEY (employee_id)   REFERENCES employees(id),
    FOREIGN KEY (leave_type_id) REFERENCES leave_types(id)
);

CREATE TABLE leave_applications (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    employee_id   INT NOT NULL,
    leave_type_id INT NOT NULL,
    from_date     DATE NOT NULL,
    to_date       DATE NOT NULL,
    total_days    INT NOT NULL,
    reason        TEXT,
    status        ENUM('Pending','Approved','Rejected') DEFAULT 'Pending',
    applied_year  YEAR,
    created_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (employee_id)   REFERENCES employees(id),
    FOREIGN KEY (leave_type_id) REFERENCES leave_types(id)
);
```

**3. Insert sample data**
```sql
-- Leave types
INSERT INTO leave_types (name, yearly_limit, carry_forward, status) VALUES
('Casual Leave',  12, 0, 'Active'),
('Sick Leave',    10, 0, 'Active'),
('Earned Leave',  15, 1, 'Active');

-- Admin user
INSERT INTO employees (name, email, role, status) VALUES
('Admin User', 'admin@company.com', 'Admin', 'Active');

-- Employee users
INSERT INTO employees (name, email, role, status) VALUES
('Rahul Sharma', 'rahul@company.com', 'Employee', 'Active'),
('Priya Singh',  'priya@company.com', 'Employee', 'Active');
```

---

## ⚙️ Installation

**1. Requirements**
- PHP 8.x
- MySQL 5.7+ / MariaDB
- XAMPP / WAMP

**2. Setup**
- Copy project folder to `C:\xampp\htdocs\leave-management-system\`
- Import the SQL above in phpMyAdmin
- Open browser: `http://localhost/leave-management-system/`

**3. Login**

| Role     | Email                  |
|----------|------------------------|
| Admin    | admin@company.com      |
| Employee | rahul@company.com      |

---

## 🔑 Key Classes

### `Database` — `assets/include/db.php`
PDO connection class. Creates a configured PDO instance with exception mode and associative fetch.

### `Auth` — `assets/include/auth.php`
Static methods for session-based access control.
- `Auth::check()` — redirect to login if not logged in
- `Auth::adminOnly()` — block non-admins
- `Auth::employeeOnly()` — block non-employees

### `CSRF` — `assets/include/csrf.php`
- `CSRF::generate()` — create token and store in session
- `CSRF::validate($token)` — compare and die on mismatch

### `LeaveApplication` — `assets/classes/leave_application.php`
Core business logic:
- `apply()` — validates dates, checks balance, prevents overlap, inserts application
- `approve()` — uses DB transaction + `FOR UPDATE` lock to safely deduct balance
- `reject()` — marks application as rejected

### `LeaveBalance` — `assets/classes/leave_balance.php`
- `assign()` — inserts or updates yearly balance for an employee

### `LeaveType` — `assets/classes/leave_type.php`
- `create()` — inserts a new leave type

---

## 🔒 Security Features

- **CSRF Protection** — every form includes a token validated server-side
- **PDO Prepared Statements** — all DB queries parameterized, no SQL injection possible
- **Role-Based Access** — Admin and Employee see different pages; unauthorized access is blocked
- **Session Authentication** — every protected page calls `Auth::check()`
- **DB Transaction + FOR UPDATE** — approve uses a transaction with row lock to prevent race conditions

---

## 👤 Author

**Annesh Chatterjee**  
Web Developer · PHP + MySQL 
