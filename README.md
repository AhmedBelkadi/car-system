# 🚗 Enterprise Car Rental Management System

[![Laravel 12](https://img.shields.io/badge/Laravel-12.x-red.svg)](https://laravel.com)
[![PHP 8.2+](https://img.shields.io/badge/PHP-8.2%2B-blue.svg)](https://php.net)
[![Tailwind 4](https://img.shields.io/badge/Tailwind-4.x-38b2ac.svg)](https://tailwindcss.com)
[![License: MIT](https://img.shields.io/badge/License-MIT-yellow.svg)](https://opensource.org/licenses/MIT)

A high-performance, multi-tenant-ready car rental management platform engineered for scalability and professional operations. This system integrates advanced fleet management, automated rental workflows, and deep localization into a seamless user experience.

---

## 📖 Table of Contents
- [Project Overview](#project-overview)
- [Core Features](#core-features)
- [Technical Architecture](#technical-architecture)
- [Advanced Workflows](#advanced-workflows)
- [Database Schema](#database-schema)
- [Tech Stack](#tech-stack)
- [Installation Guide](#installation-guide)
- [Docker](#docker)
- [Testing & Quality Assurance](#testing--quality-assurance)
- [License](#license)

---

## 🌟 Project Overview

This platform is designed to handle the end-to-end lifecycle of a car rental business. From public-facing catalogs and multi-language reservations to internal administration including maintenance logs, financial reporting, and activity auditing.

### Target Personas:
1.  **Administrators:** Full system control, financial reporting, and configuration.
2.  **Agents:** Operational staff managing day-to-day bookings and fleet health.
3.  **Customers:** Users browsing availability, booking vehicles, and managing their rental history.

---

## 🚀 Core Features

### 🏛️ Powerful Administration
- **Fleet Intelligence:** Granular car management including technical specs (fuel type, transmission, mileage) and multi-image galleries.
- **Maintenance Records:** Comprehensive logs of repairs and costs to track TCO (Total Cost of Ownership).
- **Financial Exports:** One-click generation of Excel rental reports and PDF contracts.
- **Dynamic Content:** Integrated Blog system and CMS-style Page management.
- **Global Settings:** Centralized control over SEO meta-tags, branding, and contact details.

### 🏢 Operational Excellence (Agents)
- **Reservation Conversion:** Upgrade a confirmed reservation into an active rental contract.
- **Fleet Control:** Real-time visibility into car status (Available, Rented, Maintenance).
- **Review Moderation:** Tools to manage and respond to customer feedback.

### 👤 Premium Customer Experience
- **Advanced Filtering:** Search by category, price range, brand, and vehicle features.
- **Multilingual UI:** Full localized support for English and French.
- **Dashboard:** Personal workspace for tracking reservations and managing profiles.
- **Automated Alerts:** Real-time notifications via email/system when rentals are created or status changes.

---

## 🏗️ Technical Architecture

### 🛡️ Security & Access Control
The system employs a custom **RBAC (Role-Based Access Control)** middleware (`CheckRole`) that validates user types against specific route namespaces.
- `admin/*`: Restricted to the 'admin' role.
- `agent/*`: Restricted to 'agent' or 'admin' roles.
- `customer/*`: Authenticated user routes.

### 🔍 Audit & Logging
Powered by the `LogsActivity` trait, the system automatically tracks:
- Record creation, updates, and deletions.
- User ID responsible for the action.
- Differential "properties" (old vs new values).
- Contextual descriptions stored in an `activity_logs` table.

### ⚡ Performance Optimization
- **Caching Layer:** System settings are cached for 24 hours using Laravel's Cache facade to reduce DB load.
- **Asset Pipeline:** Vite 6 with `@tailwindcss/vite` for blazing-fast JIT styling and JS bundling.
- **Eloquent Optimization:** Strategic use of `withCount()` and eager loading to prevent N+1 query issues.

---

## ⚙️ Advanced Workflows

### 1. Reservation-to-Rental Lifecycle
1.  **Reservation:** Customer creates a booking intent.
2.  **Approval:** Admin/Agent reviews and confirms availability.
3.  **Conversion:** A one-click process converts the reservation into a `Rental` record, generating a unique contract.
4.  **Lifecycle End:** Upon return, the car status is updated, and the rental is marked 'completed'.

### 2. Localization Logic
A dedicated `SetLocale` middleware manages the application's language state based on user preference stored in the session, allowing dynamic translation of the entire UI (EN/FR).

---

## 🗄️ Database Schema

| Table | Purpose |
| :--- | :--- |
| `users` | Core user data with role association. |
| `cars` | Inventory data including specs and status. |
| `rentals` | Active financial transactions and duration. |
| `reservations` | Booking intents and date-locking logic. |
| `maintenances` | Repair logs and downtime tracking. |
| `activity_logs` | System-wide audit trails. |
| `settings` | Dynamic key-value configuration. |

---

## 🛠️ Tech Stack

- **Framework:** Laravel 12.x
- **Frontend:** Tailwind CSS 4.x, Vite 6.x
- **Infrastructure:** PHP 8.2+, SQLite/MySQL, Redis (Optional for caching)
- **Reporting:**
  - `maatwebsite/excel`: Spreadsheet generation.
  - `barryvdh/laravel-dompdf`: Dynamic PDF creation.
- **Dev Tools:** Laravel Sail, Tinker, PHPUnit/Pest.

---

## 📦 Installation Guide

### Prerequisites
- PHP >= 8.2
- Composer
- Node.js & NPM
- SQLite (or MySQL)

### Steps
```bash
# 1. Clone & Dependencies
git clone https://github.com/AhmedBelkadi/car-system.git && cd car-system
composer install
npm install

# 2. Environment Setup
cp .env.example .env
php artisan key:generate

# 3. Database & Storage
touch database/database.sqlite
php artisan migrate --seed
php artisan storage:link

# 4. Launch
npm run dev
# In a new terminal
php artisan serve
```

---

## 🐳 Docker

A ready-to-use Docker setup is included for running the app without a local PHP/Node toolchain.

```bash
docker compose up -d --build
docker compose exec app php artisan migrate --seed
```

The app will be available at `http://localhost:8000`.

---

## 🧪 Testing & Quality Assurance

```bash
# Run all tests
php artisan test

# Targeted verification
php artisan test --filter SettingsHelperTest
php artisan test --filter ReportControllerTest
```

---

## 📄 License

This software is released under the **MIT License**. See [LICENSE](LICENSE) for details.

---

Built with ❤️ by [Ahmed Belkadi](https://github.com/AhmedBelkadi)
