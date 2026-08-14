# BinaryPro — Professional Binary MLM Management Software

![BinaryPro Banner](https://img.shields.io/badge/Laravel-12.x-red?style=for-the-badge&logo=laravel)
![PHP](https://img.shields.io/badge/PHP-8.3%20%7C%208.5-blue?style=for-the-badge&logo=php)
![TailwindCSS](https://img.shields.io/badge/Tailwind_CSS-v4-38bdf8?style=for-the-badge&logo=tailwindcss)
![MySQL](https://img.shields.io/badge/MySQL-8.0+-orange?style=for-the-badge&logo=mysql)
![License](https://img.shields.io/badge/License-Commercial-green?style=for-the-badge)

**BinaryPro** by **WebMistry** is an enterprise-grade, high-performance Binary MLM Management System built for commercial distribution, CodeCanyon, Codester, and enterprise direct-selling corporations.

---

## Key Highlights & Core Architecture

* **High-Performance Binary Genealogy Engine**:
  * Hybrid Adjacency List + Closure Table + Materialized Path indexing for instant sub-tree traversal without recursive query overhead.
  * Real-time automated Business Volume (BV) & Personal Volume (PV) propagation.
  * Interactive, lazy-loading visual Binary Tree explorer with zoom, search, and 1-click spot placement.
  * Unilevel direct sponsor tree and filterable downline directories.

* **Configuration-Driven Compensation Engine**:
  * 100% database-backed compensation rules (No hardcoded payouts).
  * Pair matching calculator supporting **1:1 balanced** and **2:1 / 1:2 dynamic ratios**.
  * Automated Carry-Forward calculation on stronger leg with configurable flush percentages.
  * Daily, weekly, and monthly capping enforcement per package or globally.
  * Direct referral bonus calculator, rank achievement bonuses, and leadership rewards.
  * Instant commission rollback and financial reversal pipeline for refunded orders.

* **Double-Entry Wallet & Ledger System**:
  * Multi-wallet architecture: **Main Wallet**, **Income Wallet**, and **Fund Wallet**.
  * Immutable double-entry ledger with UUIDs, balance before/after tracking, and atomic row-level locking (`lockForUpdate`).
  * Secure peer-to-peer (P2P) member transfers and internal wallet conversions protected by Transaction Security PINs.

* **E-PIN & Activation Engine**:
  * Cryptographic E-PIN generator for package activations.
  * Batch E-PIN generation for admins and member fund wallet purchases.
  * P2P E-PIN transfers to downline members.

* **Withdrawal & Compliance (KYC) Desk**:
  * Multi-stage payout approval pipeline with real-time fee deductions and TDS/tax withholding.
  * Identity proof upload and review desk (National ID, Passport, Driving License).

* **Complete REST API (v1)**:
  * Full JSON REST API with Laravel Sanctum token authentication for mobile app development (iOS/Android) and third-party integrations.

* **Graphical Web Installer & Setup Wizard**:
  * Guided 4-step browser installer validating server requirements, directory permissions, database migrations, and super admin creation.

---

## Demo Login Credentials

The system comes pre-seeded with realistic network data and demo accounts:

| Role | Username | Email | Password | Transaction PIN |
| :--- | :--- | :--- | :--- | :--- |
| **Master Super Admin** | `admin` | `admin@binarypro.test` | `password123` | `1234` |
| **Corporate Root Member** | `root` | `root@binarypro.test` | `password123` | `1234` |
| **Left Team Leader** | `alex_left` | `alex@binarypro.test` | `password123` | `1234` |
| **Right Team Leader** | `sarah_right` | `sarah@binarypro.test` | `password123` | `1234` |

---

## Quick Installation & Setup

### Requirements
* PHP 8.3 or higher
* SQLite 3 or MySQL 8.0+
* Composer 2.x
* Node.js & npm

### Local Development Setup
```bash
# 1. Clone or navigate to the project directory
cd binarypro

# 2. Install dependencies
composer install
npm install

# 3. Environment configuration
cp .env.example .env
php artisan key:generate

# 4. Migrate database and seed initial demo network
php artisan migrate:fresh --seed

# 5. Start local server
php artisan serve
```
Visit `http://127.0.0.1:8000` in your web browser.

---

## Scheduled Tasks & Cron Configuration

Add the following standard cron job to your production server to automate daily matching cycles:

```bash
* * * * * cd /path-to-your-project && php artisan schedule:run >> /dev/null 2>&1
```

To manually trigger a matching cycle via CLI:
```bash
php artisan binary:run-matching
php artisan binary:evaluate-ranks
```

---

## Running the Automated Test Suite

BinaryPro includes a deterministic mathematical test suite covering binary pair calculations, carry-forward retention, daily capping, wallet race condition prevention, and API endpoints:

```bash
php artisan test
```

---

## Commercial Distribution & White-Label Readiness

BinaryPro is developed by **WebMistry** and designed for seamless white-labeling and commercial deployment.

&copy; {{ date('Y') }} WebMistry Technologies. All rights reserved.
