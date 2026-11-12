# 🏢 Hostel Complaint Management System (HCMS)

A web-based Complaint Management and Resolution System designed for **SSN College of Engineering** hostels. The application streamlines complaint tracking between students, maintenance staff, hostel wardens, and administrators through a robust 4-tier Role-Based Access Control (RBAC) model.

---

## 🌟 Key Features

### 👨‍🎓 1. Student Portal
- **Secure Registration & Authentication**: Student registration with `@ssn.edu.in` domain verification and Bcrypt password hashing.
- **Raise Complaints**: File maintenance requests with categorized departments (Electrical, Plumbing, Internet, Furniture, Cleaning, etc.), urgency/priority calculation, preferred visit time, and photo evidence upload.
- **Track Status**: Real-time progress monitoring (`Submitted` ➔ `In Progress` ➔ `Resolved`).
- **Feedback & Rating**: 5-star rating system with qualitative review upon issue resolution.

### 🔧 2. Maintenance Staff Portal
- **Department-Filtered Assignments**: Staff only access complaints assigned to their specific expertise.
- **Task Lifecycle Control**: Mark tickets as `In Progress` when commencing work and `Resolved` upon completion.
- **Secure Ownership Verification**: IDOR-protected updates ensure staff can only update complaints assigned to their account.

### 🏢 3. Warden Portal
- **Complaint Assignment Engine**: Review pending student complaints and assign them to active maintenance personnel by department.
- **Staff Directory**: Inspect registered staff availability and authorized maintenance rosters.
- **Feedback & Rating Monitoring**: Review student satisfaction scores and feedback history.

### 👨🏻‍💼 4. Admin Portal
- **System-Wide Dashboard**: Unified analytics covering total complaints, resolution ratios, and department breakdowns.
- **Role & Access Governance**: Authorize and manage warden and maintenance staff accounts.
- **User Directory**: Full visibility over all registered students, staff, wardens, and system administrators.
- **Email OTP Recovery**: Password reset workflow via Gmail SMTP using PHPMailer with 5-minute time-based OTP expiry.

---

## 🛠️ Tech Stack & Architecture

- **Backend**: PHP 8.x (Object-Oriented Programming — `User`, `Complaint`, `Feedback`, `Database`)
- **Database**: MySQL / MariaDB (InnoDB, Foreign Key Constraints, UTF8mb4)
- **Email Service**: PHPMailer with TLS / Gmail SMTP integration
- **Frontend**: Responsive HTML5, CSS3 Custom Properties (Vanilla Design System)
- **Local Server**: XAMPP (Apache + MariaDB)

---

## 📁 Project Directory Structure

```text
hostel_project/
├── admin/                     # Admin modules (Authorized wardens, user management)
├── auth/                      # Authentication (Login, Register, OTP verification, Reset)
├── classes/                   # OOP Data Access Layer
│   ├── Database.php           # Database connection & charset setup
│   ├── User.php               # User registration, authentication & RBAC
│   ├── Complaint.php          # Complaint lifecycle, assignment & priority engine
│   └── Feedback.php           # Rating & review calculations
├── complaints/                # Complaint filing, tracking, assignment & details
├── config/                    # Application configuration & mailer service
│   ├── constants.php          # Category, hostel block, and status definitions
│   ├── config.local.php       # Local environment credentials (SMTP)
│   └── mailer.php             # PHPMailer SMTP OTP delivery
├── css/                       # Modular CSS stylesheets
├── dashboard/                 # Role-specific dashboard views
├── feedback/                  # Rating & review submission
├── reports/                   # Analytics, datewise filtering & feedback review
├── shared/                    # Shared administrative components
├── staff/                     # Staff-specific assignment views & status actions
├── uploads/                   # Uploaded complaint photo evidence
├── index.php                  # Root router & session redirector
├── schema.sql                 # Complete database schema & seed data
└── README.md                  # Project documentation
```

---

## 🚀 Installation & Local Setup

### 1. Prerequisites
- **XAMPP** (PHP 8.0+ and MySQL / MariaDB)
- Git installed on your system
- Composer (for PHPMailer dependencies)

### 2. Clone the Repository
Clone into your XAMPP `htdocs` directory:
```bash
cd C:/xampp/htdocs
git clone https://github.com/<your-username>/hostel_project.git
```

### 3. Database Configuration
1. Open **XAMPP Control Panel** and start **Apache** and **MySQL**.
2. Open **phpMyAdmin** (`http://localhost/phpmyadmin`) or your MySQL CLI.
3. Import the `schema.sql` file:
   ```sql
   source C:/xampp/htdocs/hostel_project/schema.sql;
   ```
4. Verify database credentials in [`classes/Database.php`](classes/Database.php):
   ```php
   private $host = "localhost";
   private $username = "root";
   private $password = "";
   private $dbname = "hostel_complaint_system";
   private $port = 3307; // Change to 3306 if using standard default MySQL port
   ```

### 4. Mailer Configuration (Optional for Password Reset)
Create or verify [`config/config.local.php`](config/config.local.php):
```php
<?php
define("SMTP_USERNAME", "your-email@gmail.com");
define("SMTP_PASSWORD", "your-16-character-app-password");
```

### 5. Run the Application
Open your browser and navigate to:
```text
http://localhost/hostel_project/
```

---

## 🔑 Default Credentials for Testing

| Role | Email | Password | Access / Capabilities |
| :--- | :--- | :--- | :--- |
| **Admin** | `admin@ssn.edu.in` | `Admin@123` | Full system governance, authorize staff & wardens |
| **Warden** | `warden@ssn.edu.in` | *(Register via register.php)* | Pre-authorized to register as Warden; assigns complaints |
| **Staff** | `electrician@ssn.edu.in` | *(Register via register.php)* | Pre-authorized to register for Electrical Department |
| **Student** | Any `name<id>@ssn.edu.in` | Any valid password | Can register directly |

---

## 🛡️ Security Highlights

- **SQL Injection Prevention**: 100% of parameterized user queries utilize `mysqli::prepare()` and `bind_param()`.
- **Cross-Site Scripting (XSS)**: Dynamic user outputs sanitized through `htmlspecialchars()`.
- **Session Security**: Session fixation mitigated via `session_regenerate_id(true)` during authentication.
- **Broken Object-Level Authorization (IDOR) Guard**: Staff status modifications strictly validate staff ownership before executing updates.
- **File Upload Hardening**: MIME and extension whitelist checking paired with `getimagesize()` prevents script execution via image uploads.
- **Bcrypt Password Storage**: Strong one-way password hashing via PHP's native `PASSWORD_DEFAULT`.

---

## 👨‍💻 Developer & Interview Summary

- **Architecture**: Modular Object-Oriented PHP with Data Access Layer encapsulation.
- **Design Patterns**: Encapsulation, Separation of Concerns, Role-Based Access Control (RBAC).
- **Core Competencies Demonstrated**: Relational database modeling, session management, asynchronous email integration, input validation, and secure authentication lifecycles.

