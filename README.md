# ClinicPro HIMS v1.1
## Healthcare Information Management System

A complete, self-installable Clinic/Hospital management solution built with PHP and MySQL. Features 5 role-based modules, real-time notifications with sound alerts, prescription PDF generation, bulk data import, and profile image management.

---

## Installation

1. **Upload** — Extract the ZIP to your web server root (e.g., `public_html/`)
2. **Open** — Navigate to `https://yourdomain.com/`
3. **Install** — The 5-step wizard handles everything:
   - Requirements check → Database setup → Clinic info → Admin account → Done!
4. **Login** — Use your admin credentials
5. **Secure** — Delete the `/install` folder after installation

## Requirements

- PHP 7.4+ (PDO, PDO_MySQL, mbstring, JSON, session)
- MySQL 5.7+ or MariaDB 10.3+
- Apache with mod_rewrite
- Compatible with **ServerByt Blaze** and similar shared hosting

## Git Setup

```bash
cd clinic-hims
git init
git add .
git commit -m "Initial commit - ClinicPro HIMS v1.1"
git remote add origin https://github.com/YOUR_USERNAME/clinic-hims.git
git push -u origin main
```

The `.gitignore` is pre-configured to exclude `config/database.php`, `config/installed.lock`, and uploaded user content.

---

## Features

### Core Features (All Roles)
- **Live Clock** — Real-time clock synced to clinic timezone (configurable)
- **Real-Time Notifications** — Polling-based notifications with **audible chime alerts** (Web Audio API)
- **Profile Images** — Every user (doctor, receptionist, pharmacist, lab tech) has an uploadable avatar; placeholder SVGs included
- **Clinic Logo** — Uploadable clinic logo displayed in sidebar, login page, and prescription PDFs
- **Role-Based Access** — Strict role enforcement across all modules

### Super Admin Module
- User management with **avatar upload** and per-doctor **follow-up prescription window** config
- Patient management (CRUD)
- **Bulk Upload** — Import medicines and lab tests via CSV with downloadable sample templates
- Appointment, billing, and lab catalog management
- 5 report types (Revenue, Patient, Appointment, Pharmacy, Lab) with print
- Activity audit log
- Full settings (clinic info, logo, timezone, billing, follow-up days)

### Doctor Module
- Patient queue with token system
- Full consultation workflow (symptoms → examination → diagnosis → treatment → prescription → lab orders)
- **Follow-Up Prescriptions** — Doctors can add follow-up prescriptions to completed consultations within a configurable time window (default: 7 days, adjustable per-doctor by admin)
- **Prescription PDF** — View and print/download professionally formatted prescriptions
- Lab test ordering with **automatic lab technician notification**
- Prescription creation with **automatic pharmacist notification**
- Patient medical history review
- Weekly schedule management

### Receptionist Module
- Patient registration and search (AJAX)
- Appointment booking with **automatic doctor notification**
- Check-in and token queue management
- **Prescription Access** — View and print/download any prescription as PDF
- Itemized billing with multiple payment methods
- Vitals recording (BP, pulse, temp, SpO2, weight/height/BMI, blood sugar)

### Pharmacy Module
- Prescription queue from doctors with **real-time audio alerts for new prescriptions**
- Medicine dispensing with inventory matching and stock validation
- Full inventory management with stock adjustments
- Low stock and expiry alerts
- Stock movement audit log

### Lab Module
- Lab order processing with **audio alerts for new orders**
- Status workflow (Ordered → Sample Collected → Processing → Completed)
- Result entry with abnormal flagging
- **Automatic doctor notification** when results are completed
- Test catalog and statistics

---

## v1.1 Changelog

1. **Profile Images** — Clinic logo + user avatars throughout the system with SVG placeholders
2. **Bulk Upload** — CSV import for medicines and lab tests with downloadable sample templates
3. **Prescription PDF** — Professional prescription print/PDF accessible to doctors and receptionists
4. **Live Clock** — Real-time timezone-aware clock in the topbar (replaces static date)
5. **Follow-Up Prescriptions** — Doctors can add follow-up prescriptions within a configurable window
6. **Real-Time Notifications** — Polling with Web Audio API chime for doctors (appointments), pharmacy (prescriptions), and lab (orders)

## Database (20 tables)

users, patients, appointments, vitals, medical_records, prescriptions, prescription_items, medicines, medicine_stock_log, pharmacy_dispensing, pharmacy_dispensing_items, lab_test_catalog, lab_orders, lab_order_items, billing, billing_items, clinic_settings, activity_log, notifications, doctor_schedules

## Security

- bcrypt password hashing
- Role-based access control
- PDO prepared statements (SQL injection prevention)
- XSS output escaping
- .htaccess security headers
- Activity logging

## File Structure

```
clinic-hims/
├── index.php, login.php, logout.php, dashboard.php
├── .htaccess, .gitignore
├── install/                    # Web installer wizard
│   ├── index.php
│   └── sql/schema.sql, migration_v1.1.sql
├── config/                     # Auto-generated (gitignored)
├── includes/                   # Core PHP
│   ├── db.php, auth.php, functions.php, header.php, footer.php
├── assets/
│   ├── css/style.css
│   ├── js/app.js              # Live clock, notification polling, audio alerts
│   └── img/                   # SVG placeholders
├── api/
│   ├── search_patients.php, notifications.php
│   ├── prescription_pdf.php, download_sample.php
├── modules/
│   ├── superadmin/ (11 pages) — incl. bulk_upload.php
│   ├── doctor/ (7 pages)      — incl. follow-up prescriptions
│   ├── receptionist/ (7 pages)— incl. prescriptions.php
│   ├── pharmacy/ (6 pages)
│   └── lab/ (5 pages)
└── uploads/                    # User content (gitignored)
    ├── avatars/, logos/, patients/, documents/
```

---

Built with PHP, MySQL, and care for healthcare workflows.
