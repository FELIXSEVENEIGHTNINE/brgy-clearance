# Barangay Clearance Certificate Management System

<p align="center">
  <img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="300" alt="Laravel Logo">
</p>

<p align="center">
  A modern, full-stack web application for managing barangay clearance certificate requests, approvals, and issuance.
</p>

---

## 📋 Table of Contents

- [About the Project](#about-the-project)
- [Features](#features)
- [Technology Stack](#technology-stack)
- [System Architecture](#system-architecture)
- [Installation & Setup](#installation--setup)
- [How It Works](#how-it-works)
- [API Endpoints](#api-endpoints)
- [Project Structure](#project-structure)
- [Development](#development)
- [Testing](#testing)
- [Code Quality](#code-quality)
- [License](#license)

---

## About the Project

The **Barangay Clearance Certificate Management System** is a comprehensive digital solution designed for barangay offices in the Philippines. It streamlines the process of requesting, approving, and issuing barangay clearance certificates and other related documents.

This system eliminates the need for residents to visit the barangay office in person to request certificates. Instead, they can submit requests online, and administrators can review and process them efficiently through an admin dashboard.

### Key Goals
- ✅ Simplify certificate request workflow
- ✅ Reduce paperwork and manual processing
- ✅ Provide transparent request tracking
- ✅ Automate PDF certificate generation
- ✅ Ensure secure authentication and authorization

---

## ✨ Features

### For Residents (Public)
- 📝 **Public Certificate Request Form** - No login required
- 📧 **Email Notifications** - Receive certificates via email after approval
- 🔄 **Request Status Tracking** - Monitor pending, approved, and rejected requests
- 📱 **Responsive Design** - Works on desktop, tablet, and mobile devices
- 🌙 **Dark Mode Support** - Comfortable viewing in any lighting condition

### For Admin Users
- 📊 **Admin Dashboard** - Central hub for all administrative tasks
- ⏳ **Pending Requests Queue** - View and manage all pending certificate requests
- ✅ **Approve/Reject Workflow** - Quick approve or reject certificates with reasons
- 📄 **Certificate Log** - View history of all issued certificates
- 📥 **Appointment Management** - Schedule and manage resident appointments
- 📢 **Announcements** - Post important notices and updates
- 👥 **Resident Management** - Maintain resident database
- 🔐 **Role-Based Access** - Secure admin-only sections

---

## 🛠️ Technology Stack

### Backend

| Technology | Version | Purpose |
|-----------|---------|---------|
| **PHP** | 8.2+ | Server-side programming language |
| **Laravel** | 12.0 | Web application framework |
| **MySQL** | Latest | Relational database |
| **Eloquent ORM** | Built-in | Database abstraction layer |
| **Laravel Breeze** | 2.3 | Authentication scaffolding |
| **DomPDF** | 3.1 | PDF generation for certificates |
| **Laravel Queue** | Built-in | Job processing & email sending |
| **Laravel Mail** | Built-in | Email notifications |

### Frontend

| Technology | Version | Purpose |
|-----------|---------|---------|
| **Blade Templating** | Built-in | Server-side template rendering |
| **Tailwind CSS** | 3.1 | Utility-first CSS framework |
| **Alpine.js** | 3.4.2 | Lightweight JavaScript reactivity |
| **Axios** | 1.11 | HTTP client for AJAX requests |
| **Vite** | 7.0.7 | Modern frontend build tool |

### Development & Testing

| Technology | Version | Purpose |
|-----------|---------|---------|
| **PHPUnit** | 11.5.3 | Unit & feature testing |
| **Mockery** | 1.6 | Mock object library |
| **FakerPHP** | 1.23 | Test data generation |
| **Laravel Pint** | 1.24 | PHP code style formatter |
| **Laravel Sail** | 1.41 | Docker development environment |
| **Laravel Tinker** | 2.10.1 | Interactive shell |

---

## 🏗️ System Architecture

### MVC Pattern
The application follows the **Model-View-Controller** architectural pattern:

```
Request → Router → Controller → Model/Service → Database
                ↓
            View (Blade Template)
                ↓
            Response (HTML/JSON)
```

### Key Components

#### Models (Database Layer)
- **Resident** - Barangay resident information
- **CertificateLog** - Issued certificates history
- **CertificateRequest** - Pending certificate requests
- **Appointment** - Scheduled appointments
- **Announcement** - System announcements
- **User** - Admin users with role-based access

#### Controllers (Business Logic Layer)
- **CertificateController** - Handles public and authenticated certificate requests
- **CertificateRequestController** - Admin panel for approving/rejecting requests
- **AppointmentController** - Manages appointments
- **AnnouncementController** - Posts announcements
- **CertificateLogController** - Views certificate history

#### Services (Application Layer)
- **CertificateService** - Core logic for certificate generation, PDF creation, and email sending

#### Middleware (Security Layer)
- **AdminMiddleware** - Ensures only authorized admins access admin routes
- **AuthMiddleware** - Laravel's built-in authentication
- **VerifyEmailMiddleware** - Email verification for users

---

## 📦 Installation & Setup

### Prerequisites
- PHP 8.2 or higher
- Composer
- Node.js & npm
- MySQL 8.0+
- Git

### Quick Start

```bash
# 1. Clone the repository
git clone <repository-url>
cd brgy-clearance

# 2. Install PHP dependencies
composer install

# 3. Install Node.js dependencies
npm install

# 4. Set up environment file
cp .env.example .env

# 5. Generate application key
php artisan key:generate

# 6. Run database migrations
php artisan migrate

# 7. (Optional) Seed test data
php artisan db:seed

# 8. Build frontend assets
npm run build

# 9. Start development server
php artisan serve
```

The application will be available at `http://localhost:8000`

### Using Laravel Sail (Docker)

```bash
# Install Sail
composer require laravel/sail --dev

# Start Docker containers
./vendor/bin/sail up

# Run migrations
./vendor/bin/sail artisan migrate
```

---

## 🔄 How It Works

### Certificate Request Flow

```
┌─────────────────────────────────────────────────────────────┐
│                   RESIDENT WORKFLOW                          │
└─────────────────────────────────────────────────────────────┘

1. Visit /certificates/request (no login required)
2. Fill out form with:
   - Full name
   - Email address
   - Address
   - Purpose (e.g., employment, travel)
   - Certificate type
3. Submit request
4. Request stored as "PENDING"
5. Receive confirmation page
6. Wait for admin approval

┌─────────────────────────────────────────────────────────────┐
│                    ADMIN WORKFLOW                            │
└─────────────────────────────────────────────────────────────┘

1. Admin logs in to /admin dashboard
2. Visit /admin/certificate-requests
3. See all PENDING requests in queue
4. Click "View" to see request details
5. Choose to:
   
   A. APPROVE:
      - Find or create resident record
      - Generate PDF certificate
      - Create certificate log entry
      - Send email with attachment
      - Mark request as "APPROVED"
   
   B. REJECT:
      - Provide rejection reason
      - Send notification email (optional)
      - Mark request as "REJECTED"

6. Resident receives email with certificate or rejection notice
```

### Database Schema Overview

```
residents
├── id (PK)
├── full_name
├── address
├── birthdate
├── civil_status
├── email (UNIQUE)
└── timestamps

certificate_requests (NEW)
├── id (PK)
├── full_name
├── email
├── address
├── purpose
├── certificate_type
├── status (pending|approved|rejected)
├── resident_id (FK)
├── rejection_reason
├── approved_by (FK → users)
├── approved_at
└── timestamps

certificate_logs
├── id (PK)
├── resident_id (FK)
├── certificate_type
├── control_number (UNIQUE)
├── issued_by
├── pdf_path
└── timestamps

appointments
├── id (PK)
├── resident_id (FK)
├── appointment_date
├── purpose
├── status (pending|confirmed|cancelled|completed)
└── timestamps

announcements
├── id (PK)
├── title
├── content
├── start_date
├── end_date
└── timestamps

users
├── id (PK)
├── name
├── email (UNIQUE)
├── password (hashed)
├── is_admin (boolean)
├── phone
├── email_verified_at
└── timestamps
```

---

## 🔌 API Endpoints

### Public Routes (No Authentication Required)

| Method | Endpoint | Purpose |
|--------|----------|---------|
| GET | `/` | Homepage |
| GET | `/certificates/request` | Certificate request form |
| POST | `/certificates/request` | Submit certificate request |
| GET | `/certificate-success` | Success confirmation page |

### Authenticated Routes

| Method | Endpoint | Purpose |
|--------|----------|---------|
| GET | `/dashboard` | User dashboard |
| GET | `/profile` | User profile |
| PATCH | `/profile` | Update profile |
| DELETE | `/profile` | Delete account |
| GET | `/announcements` | View announcements |

### Admin Routes (`/admin/*`)

| Method | Endpoint | Purpose |
|--------|----------|---------|
| GET | `/admin/certificate-requests` | List all requests |
| GET | `/admin/certificate-requests/{id}` | View request details |
| POST | `/admin/certificate-requests/{id}/approve` | Approve & generate certificate |
| POST | `/admin/certificate-requests/{id}/reject` | Reject request |
| GET | `/admin/certificate-logs` | View issued certificates |
| GET | `/admin/certificate-logs/{id}/download` | Download certificate PDF |
| GET | `/admin/appointments` | Manage appointments |
| POST | `/admin/appointments` | Create appointment |
| GET | `/admin/announcements` | Manage announcements |
| POST | `/admin/announcements` | Post announcement |

---

## 📁 Project Structure

```
brgy-clearance/
│
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── CertificateController.php        # Certificate requests
│   │   │   ├── AppointmentController.php        # Appointments
│   │   │   ├── AnnouncementController.php       # Announcements
│   │   │   └── Admin/
│   │   │       ├── CertificateRequestController.php   # Admin approvals
│   │   │       ├── CertificateLogController.php      # Certificate history
│   │   │       └── ...
│   │   ├── Requests/
│   │   │   ├── PublicCertificateRequest.php     # Public form validation
│   │   │   ├── StoreCertificateRequest.php      # Authenticated form validation
│   │   │   ├── StoreAppointmentRequest.php
│   │   │   ├── StoreAnnouncementRequest.php
│   │   │   └── StoreResidentRequest.php
│   │   ├── Middleware/
│   │   │   └── AdminMiddleware.php              # Admin authorization
│   │   └── Responses/
│   │       └── ApiResponse.php                  # Consistent API responses
│   │
│   ├── Models/
│   │   ├── Resident.php
│   │   ├── CertificateLog.php
│   │   ├── CertificateRequest.php               # NEW: Request model
│   │   ├── Appointment.php
│   │   ├── Announcement.php
│   │   └── User.php
│   │
│   ├── Services/
│   │   └── CertificateService.php               # Certificate generation logic
│   │
│   ├── Mail/
│   │   └── BarangayClearanceMail.php            # Email templates
│   │
│   ├── Exceptions/
│   │   ├── CertificateGenerationException.php
│   │   └── AppointmentException.php
│   │
│   ├── Providers/
│   │   └── AppServiceProvider.php               # Service registration
│   │
│   └── AppConstants.php                         # App-wide constants
│
├── database/
│   ├── migrations/
│   │   ├── 0001_01_01_000000_create_users_table.php
│   │   ├── 2026_01_08_152712_create_residents_table.php
│   │   ├── 2026_01_08_152816_create_certificate_logs_table.php
│   │   ├── 2026_01_08_173523_create_appointments_table.php
│   │   ├── 2026_01_08_173553_create_announcements_table.php
│   │   ├── 2026_01_18_000000_add_admin_to_users_table.php
│   │   ├── 2026_01_18_000005_create_certificate_requests_table.php  # NEW
│   │   └── ... (index migrations)
│   ├── factories/
│   │   └── UserFactory.php
│   └── seeders/
│       └── DatabaseSeeder.php
│
├── resources/
│   ├── views/
│   │   ├── certificates/
│   │   │   ├── public-request.blade.php         # Public form
│   │   │   ├── public-success.blade.php         # Submission confirmation
│   │   │   ├── request.blade.php                # Authenticated form
│   │   │   └── ...
│   │   ├── admin/
│   │   │   ├── certificate_requests/
│   │   │   │   ├── index.blade.php              # Request queue
│   │   │   │   └── show.blade.php               # Request details
│   │   │   ├── certificate_logs/
│   │   │   └── ...
│   │   ├── layouts/
│   │   │   ├── app.blade.php
│   │   │   └── guest.blade.php
│   │   ├── emails/
│   │   │   └── barangay_clearance.blade.php
│   │   └── components/
│   │
│   ├── css/
│   │   └── app.css                              # Tailwind styles
│   │
│   └── js/
│       ├── app.js
│       └── bootstrap.js
│
├── routes/
│   ├── web.php                                  # All web routes
│   ├── auth.php                                 # Authentication routes
│   └── console.php
│
├── storage/
│   ├── app/
│   │   └── certificates/                        # Generated PDFs
│   └── logs/
│
├── tests/
│   ├── Unit/
│   │   └── CertificateServiceTest.php           # Service tests
│   └── Feature/
│
├── bootstrap/
│   └── app.php                                  # App configuration
│
├── config/
│   ├── app.php                                  # App settings
│   ├── auth.php                                 # Auth settings
│   ├── database.php                             # Database settings
│   ├── mail.php                                 # Mail settings
│   ├── queue.php                                # Queue settings
│   └── ...
│
├── public/
│   ├── index.php                                # Application entry point
│   └── storage/                                 # Public file storage
│
├── composer.json                                # PHP dependencies
├── package.json                                 # Node.js dependencies
├── vite.config.js                               # Vite configuration
├── tailwind.config.js                           # Tailwind configuration
├── postcss.config.js                            # PostCSS configuration
├── phpunit.xml                                  # PHPUnit configuration
└── README.md                                    # This file
```

---

## 💻 Development

### Running the Application

#### Local Development Server
```bash
php artisan serve
```
Access at `http://localhost:8000`

#### With Queue & Logging
```bash
composer run dev
```
This runs:
- Laravel development server
- Queue listener (for emails)
- Logging (Pail)
- Vite dev server (asset compilation)

### Hot Module Replacement (HMR)
Assets automatically reload in development:
```bash
npm run dev
```

### Building for Production
```bash
npm run build
php artisan optimize:all
```

---

## 🧪 Testing

### Run All Tests
```bash
composer test
```

### Run Specific Test
```bash
php artisan test tests/Unit/CertificateServiceTest.php
```

### Test Coverage
```bash
php artisan test --coverage
```

### Sample Tests Included
- `CertificateServiceTest` - Tests certificate generation logic
- Tests for control number generation
- Tests for different certificate types
- Validation tests for form requests

---

## ✨ Code Quality

### Run Code Style Formatter
```bash
./vendor/bin/pint
```

### Check Code Standards
```bash
./vendor/bin/pint --test
```

### Key Code Quality Features
- ✅ Full PHP type hints on all methods
- ✅ Comprehensive PHPDoc documentation
- ✅ PSR-12 code style compliance
- ✅ SOLID principles implementation
- ✅ Proper exception handling
- ✅ Input validation on all endpoints
- ✅ SQL injection prevention (Eloquent)
- ✅ CSRF protection
- ✅ Role-based authorization

---

## 🔐 Security Features

- **Authentication** - Email/password with verified email requirement
- **Authorization** - Admin middleware for protected routes
- **CSRF Protection** - Laravel's built-in CSRF middleware
- **Input Validation** - Form Request validation classes
- **Password Hashing** - bcrypt hashing for passwords
- **SQL Injection Prevention** - Eloquent parameter binding
- **Email Verification** - Email verification middleware
- **Rate Limiting** - (Can be added to routes)
- **Secure Headers** - Configurable security headers

---

## 🤝 Contributing

Contributions are welcome! Please feel free to submit a Pull Request.

---

## 📝 License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
