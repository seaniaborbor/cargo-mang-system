# Shipping Container & Cargo Management System

## 📋 Project Overview

A comprehensive web-based system for managing shipping containers, cargo tracking, customer management, payment processing, and business reporting. Built with CodeIgniter 4, MySQL, Bootstrap 5, and modern UI/UX principles.

---

## 🚀 Features

### Core Modules
- **Authentication System** - Secure login with role-based access (Admin, Staff, Viewer)
- **Dashboard** - Real-time statistics, charts, and business overview
- **Container Management** - Full CRUD operations with status tracking
- **Customer Management** - Customer profiles with outstanding balance tracking
- **Cargo Tracking** - Multi-pricing cargo items with auto-calculation
- **Payment Management** - Track partial/full payments against cargo
- **Reports Module** - Revenue, container, customer, and payment reports with filters
- **Activity Log** - Complete audit trail of all user actions
- **System Settings** - Configure company info, currency, email, and API settings
- **User Guide** - Interactive wiki-style guide with AI chat assistant

### Key Features
- ✅ Real-time dashboard with auto-refresh (15 seconds)
- ✅ Smart charts (daily/monthly based on data range)
- ✅ Export to Excel/CSV functionality
- ✅ Printable receipts and reports
- ✅ Email notifications (password reset)
- ✅ AI chat assistant (OpenRouter API integration)
- ✅ Responsive design (works on mobile, tablet, desktop)
- ✅ Print-friendly views
- ✅ Profile picture upload
- ✅ Multi-pricing per cargo item

---

## 🛠️ Tech Stack

| Technology | Version | Purpose |
|------------|---------|---------|
| PHP | 8.2+ | Backend Language |
| CodeIgniter | 4.7.0 | PHP Framework |
| MySQL | 5.7+ | Database |
| Bootstrap | 5.3 | CSS Framework |
| jQuery | 3.7+ | JavaScript Library |
| Chart.js | 4.4 | Charts & Graphs |
| Owl Carousel | 2.3 | Carousel/Slider |
| SweetAlert2 | 11 | Popup Notifications |
| DataTables | 1.13 | Table Sorting & Filtering |
| PHPMailer | ^6.9 | Email Sending |

---

## 📦 Installation Guide

### Prerequisites
- PHP 8.2 or higher
- MySQL 5.7 or higher
- Composer
- Apache/Nginx web server (XAMPP/WAMP/MAMP)

### Step 1: Clone/Download the Project
```bash
git clone https://github.com/yourusername/shipping-cargo-management.git
cd shipping-cargo-management
```

### Step 2: Install PHP Dependencies
```bash
composer install
```

### Step 3: Configure Environment
Copy `.env.example` to `.env` and update:
```env
CI_ENVIRONMENT = development

# Database
database.default.hostname = localhost
database.default.database = shipcargomngdb
database.default.username = root
database.default.password = 

# App URL
app.baseURL = 'http://localhost:8080/'

# Encryption Key (generate random 32 chars)
encryption.key = your-random-32-character-key

# Email Configuration (optional)
EMAIL_FROM_ENV = 1
SMTP_HOST = localhost
SMTP_PORT = 1025
SMTP_ENCRYPTION = none
EMAIL_FROM_NAME = "Your Company"
EMAIL_FROM_ADDRESS = noreply@company.com
```

### Step 4: Create Database
```sql
CREATE DATABASE shipcargomngdb;
```

### Step 5: Run Migrations
```bash
php spark migrate
```

### Step 6: Start the Server
```bash
php spark serve
```

### Step 7: Login
- URL: `http://localhost:8080`
- Username: `admin`
- Password: `password`

---

## 📁 Project Structure

```
app/
├── Config/              # Configuration files
├── Controllers/         # Application controllers
│   ├── Auth.php        # Authentication
│   ├── Dashboard.php   # Dashboard
│   ├── Containers.php  # Container management
│   ├── Customers.php   # Customer management
│   ├── Cargo.php       # Cargo tracking
│   ├── Payments.php    # Payment management
│   ├── Reports.php     # Reports & analytics
│   ├── Settings.php    # System settings
│   ├── ActivityLog.php # Activity log
│   └── Guide.php       # User guide & AI chat
├── Models/             # Database models
├── Views/              # View templates
│   ├── auth/          # Login, forgot password, reset password
│   ├── containers/    # Container views
│   ├── customers/     # Customer views
│   ├── cargo/         # Cargo views
│   ├── payments/      # Payment views
│   ├── reports/       # Report views
│   ├── settings/      # Settings views
│   ├── users/         # User management views
│   ├── activity/      # Activity log views
│   └── guide/         # User guide views
├── Database/
│   └── Migrations/     # Database migrations
└── Helpers/            # Custom helper functions

public/
├── uploads/
│   └── profile_pictures/  # User profile images
├── assets/
│   └── css/               # Custom CSS
└── index.php
```

---

## 👥 User Roles

| Role | Permissions |
|------|-------------|
| **Admin** | Full access - all modules including Users, Settings, Activity Log |
| **Staff** | Limited access - can view, add, edit, but not delete |
| **Viewer** | Read-only access - can only view data |

---

## 🔧 Configuration

### Email Setup (MailHog for Local Testing)

**MailHog SMTP Settings:**
```
SMTP Host: localhost
SMTP Port: 1025
Encryption: none
Username: (leave empty)
Password: (leave empty)
```

**Gmail SMTP Settings (Production):**
```
SMTP Host: smtp.gmail.com
SMTP Port: 587
Encryption: tls
Username: your-email@gmail.com
Password: app-password (not regular password)
```

### AI Chat Assistant (OpenRouter API)

1. Get API key from [OpenRouter](https://openrouter.io/keys)
2. Go to Settings → AI Assistant Settings
3. Enter API key and select model
4. Test connection

---

## 📊 Database Schema

| Table | Description |
|-------|-------------|
| `users` | User accounts and authentication |
| `containers` | Shipping container details |
| `customers` | Customer information |
| `cargo_items` | Cargo shipment records |
| `cargo_pricing` | Multi-pricing for cargo items |
| `payments` | Payment transactions |
| `activity_logs` | Audit trail |
| `settings` | System configuration |

---

## 🧪 Testing

### Default Admin Login
- Username: `admin`
- Password: `password`

### Demo Data
Run the following SQL to insert demo data:
```sql
-- Insert sample containers
INSERT INTO containers (container_no, seal_no, loading_date, eta, consignee_name, destination, status)
VALUES ('MRSU8772835', 'CN0589245', '2026-01-21', '2026-03-18', 'City Lion Incorporated', 'MONROVIA', 'IN TRANSIT');

-- Insert sample customers
INSERT INTO customers (customer_name, phone) VALUES
('Y T J', '0778909091'),
('THOMAS KALLON', '0770196795');
```

---

## 📝 API Endpoints

| Endpoint | Method | Description |
|----------|--------|-------------|
| `/dashboard/getStats` | GET | Real-time dashboard stats |
| `/cargo/getPricing/{id}` | GET | Get cargo pricing details |
| `/cargo/getReceipt/{id}` | GET | Get cargo receipt data |
| `/payments/getUnpaidCargos` | GET | Get unpaid cargo for customer |
| `/guide/getHelp` | POST | AI chat assistant |
| `/settings/testApi` | POST | Test OpenRouter API |

---

## 🖨️ Printing Features

The system supports printing for:
- Container details with cargo list
- Payment receipts
- Customer statements
- Reports (export to PDF via browser print)

Print views include company logo, address, and footer from settings.

---

## 🔒 Security Features

- Password hashing (bcrypt)
- CSRF protection on all forms
- XSS filtering
- SQL injection prevention (raw PDO for PHP 8.2+)
- Role-based access control
- Session management
- Activity logging

---

## 🐛 Troubleshooting

### Common Issues

**1. "Class not found" errors**
```bash
composer dump-autoload
```

**2. Migration errors**
```bash
php spark migrate:refresh
```

**3. Email not sending**
- Verify SMTP settings
- Check if MailHog is running: `mailhog`
- View emails at `http://localhost:8025`

**4. Permission issues for uploads**
```bash
chmod -R 755 public/uploads/
```

**5. PHP 8.2 compatibility**
- The system uses raw PDO queries to avoid CodeIgniter's binding issues on PHP 8.2

---

## 📱 Responsive Design

The system is fully responsive and works on:
- Desktop (1920x1080 and above)
- Laptop (1366x768)
- Tablet (iPad, Android tablets)
- Mobile (iPhone, Android phones)

---

## 🤝 Support

For support, contact:
- Email: support@shippingcargo.com
- Documentation: [Wiki Page]
- Issues: [GitHub Issues]

---

## 📄 License

This project is proprietary and confidential. Unauthorized copying, distribution, or use is prohibited.

---

## 🙏 Acknowledgements

- CodeIgniter 4 Framework
- Bootstrap 5
- jQuery
- Chart.js
- Owl Carousel
- SweetAlert2
- DataTables
- PHPMailer

---

## 📅 Version History

| Version | Date | Changes |
|---------|------|---------|
| 1.0.0 | 2026-04-23 | Initial release - Complete system |

---

## 🎯 Future Enhancements

- [ ] Mobile app (React Native)
- [ ] REST API for third-party integration
- [ ] Automated email reminders for payments
- [ ] Barcode/QR code scanning for containers
- [ ] Multi-language support
- [ ] Advanced analytics dashboard
- [ ] SMS notifications

---

**Developed with ❤️ for City Lion Incorporated**