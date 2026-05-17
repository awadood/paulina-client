# Paulina — Platform API

Paulina is a comprehensive, multi-tenant business management platform built for service-based businesses. The API serves as the backbone of every feature in the Paulina ecosystem, providing secure, role-aware endpoints for bookings, billing, HR, payroll, accounting, customer management, inventory, marketing, and more.

---

## Table of Contents

- [Overview](#overview)
- [Architecture](#architecture)
- [Authentication & Security](#authentication--security)
- [Roles & Permissions](#roles--permissions)
- [Modules](#modules)
  - [Core Configuration](#core-configuration)
  - [Branches](#branches)
  - [Booking & Scheduling](#booking--scheduling)
  - [Billing & Sales](#billing--sales)
  - [Customer Management](#customer-management)
  - [Employee Management](#employee-management)
  - [Attendance](#attendance)
  - [Payroll](#payroll)
  - [Inventory & Products](#inventory--products)
  - [Services](#services)
  - [Expense Management](#expense-management)
  - [Tax Engine](#tax-engine)
  - [Promotions & Discounts](#promotions--discounts)
  - [Marketing](#marketing)
  - [Surveys & Feedback](#surveys--feedback)
  - [Chart of Accounts](#chart-of-accounts)
  - [Reporting](#reporting)
  - [User Management](#user-management)
- [Activity Audit Trail](#activity-audit-trail)
- [Multi-Tenancy](#multi-tenancy)
- [Getting Started](#getting-started)
- [Environment Variables](#environment-variables)

---

## Overview

The Paulina API is a modular monolith built on **Laravel 11** (PHP 8.2+) with **PostgreSQL** as the primary database. It exposes a RESTful JSON API consumed by the Paulina web client and any third-party integrations. The platform supports multiple independent business clients (tenants) within a single deployment, each with full data isolation and independently configurable settings.

---

## Architecture

- **Framework**: Laravel 11 (PHP 8.2+)
- **Database**: PostgreSQL
- **Authentication**: Laravel Sanctum (session + CSRF cookie)
- **Authorization**: Spatie Laravel Permission (RBAC)
- **Audit Logging**: Spatie Laravel Activity Log
- **API Transformation**: Spatie Laravel Fractal (consistent JSON response shapes)
- **Modular Design**: 18 independent business packages, each owning its routes, models, controllers, and transformers
- **Queue**: Database-backed queue for async tasks (emails, exports, payroll calculations)

---

## Authentication & Security

All API endpoints (except registration) require an authenticated session established via Laravel Sanctum.

**Authentication flow:**
1. Client fetches a CSRF cookie from `GET /sanctum/csrf-cookie`
2. Client posts credentials to `POST /login`
3. Session is established; all subsequent requests carry the session cookie and CSRF header
4. `GET /api/user` returns the authenticated user's profile and permissions

**Security features:**
- CSRF protection on all state-mutating requests
- Stateful domain restriction — only trusted frontend origins may authenticate
- Short-lived session tokens with automatic expiration
- Role-based access control enforced at the route level
- Full activity audit trail on every data mutation

---

## Roles & Permissions

Paulina uses a hierarchical role system managed by Spatie Laravel Permission.

| Role | Description |
|---|---|
| **Admin** | Platform-level administrator. Manages tenants, system configuration, and all users. |
| **Client** | Business owner or manager. Full access to their tenant's data and settings. |
| **Employee** | Staff member. Access is scoped to relevant operational features (bookings, attendance, etc.). |

Permissions are enforced at the route level and can be customized per tenant to support granular access control scenarios.

---

## Modules

### Core Configuration

Each tenant maintains a fully configurable operating profile:

- **Currency** — Set the operating currency for all transactions
- **Timezone** — Configure the business timezone for scheduling and reporting
- **Fiscal Year** — Define the fiscal year start month
- **Month Closing Dates** — Set accounting period close dates
- **Booking Time Slot Length** — Configure appointment slot duration (e.g., 15, 30, 60 minutes)
- **Tax Rates** — Set GST and VAT rates independently
- **Card Deduction Rates** — Configure credit card and debit card processing fee percentages
- **Brand Color Code** — Store the tenant's primary brand color for UI theming
- **Legal Dates** — Define public holidays and special dates that affect scheduling and payroll

---

### Branches

Multi-location businesses are fully supported. Each tenant can operate one or more branches, each with its own configuration and staff allocation.

- Create and manage multiple branch locations
- Assign employees and specialists to specific branches
- Branch-scoped scheduling, reporting, and revenue visibility

---

### Booking & Scheduling

The booking engine manages the full appointment lifecycle.

- Create, update, and cancel appointments
- Specialist allocation and availability management
- Configurable time slot lengths per business
- Real-time time slot availability queries by specialist
- Booking state machine: pending → confirmed → in-progress → completed → cancelled
- Business hours configuration per branch
- Direct conversion of bookings into invoices at checkout

---

### Billing & Sales

A complete sales and invoicing engine handles all financial transactions.

- Create bills from bookings or as standalone quick sales
- Line items support services, products, and packages in a single bill
- Real-time promotion and discount calculation at the point of sale
- Multiple payment method support (cash, credit card, debit card)
- Bill cancellation with reason tracking
- Refund processing tied to original transactions
- Open, cancelled, and recent bill queries for dashboard and reporting
- Card deduction rates applied automatically based on payment method

---

### Customer Management

Full customer lifecycle management from first visit to long-term retention.

- Customer profiles with contact details and visit preferences
- Customer groups for segmentation and targeted marketing
- Arrears tracking for outstanding balances
- Payment history per customer
- Customer search by name, phone, or email
- Full linkage between customers and their booking and billing history

---

### Employee Management

A complete Human Resources module manages the full employee lifecycle.

- Employee profiles with personal details, documents, and dependants
- Department and designation management
- Education level and professional qualification tracking
- Employment history and salary increment records
- Document management (contracts, certifications, ID copies)
- Dependant records for benefits administration
- Configurable HR attributes (marital status, education level, etc.)

---

### Attendance

Attendance tracking integrated with payroll and leave management.

- Daily attendance records per employee
- Leave type configuration (annual, sick, unpaid, and custom types)
- Leave request and approval workflow
- Attendance data feeds directly into monthly payroll calculations

---

### Payroll

A fully automated payroll engine calculates and processes employee compensation.

- Configurable salary structures per employee
- Allowances (transport, housing, meal, and custom types)
- Bonuses with date and amount tracking
- Deductions (taxes, loans, advances, and absences)
- Increment history with effective dates
- Monthly salary transaction generation
- Payroll summaries per period and per employee

---

### Inventory & Products

Stock and product management for retail and consumable items.

- Product catalog with grouping and categorization
- Stock item tracking with quantity visibility
- Product group management for organized cataloging
- Stock levels surfaced during billing and service delivery

---

### Services

The service catalog defines what the business offers to customers.

- Service definitions with pricing and expected duration
- Service group organization for structured menus
- Service search for fast lookup during billing and booking
- Services linked to specialist skills and scheduling availability

---

### Expense Management

Track and categorize all business operating expenses.

- Expense records with category, date, amount, and description
- Expense category management
- Expense data feeds into financial reporting and accounting journal entries

---

### Tax Engine

A flexible tax engine handles complex tax scenarios across jurisdictions.

- Tax class definitions (standard rate, zero rate, exempt, etc.)
- Tax rule configuration per service or product category
- GST and VAT support with independently configurable rates
- Tax calculations applied automatically at the billing stage

---

### Promotions & Discounts

Drive sales and customer retention with a built-in promotions engine.

- Promotion definitions with validity periods and applicability conditions
- Coupon code generation and redemption tracking
- Discount types — percentage-based and fixed-amount
- Discount rules by customer group, service, or product
- Real-time promotion calculation applied at the point of sale

---

### Marketing

Plan and execute marketing activities aligned to the business calendar.

- Marketing date planning for campaigns, seasonal promotions, and events
- Integration with the promotions and discount engine
- Marketing schedule visibility for the whole team

---

### Surveys & Feedback

Capture customer feedback and measure service quality.

- Custom survey creation with configurable questionnaires
- Multiple question types with selectable answer options
- Manual survey entry for in-person or phone feedback collection
- Survey summary reporting and action item tracking
- Feedback data linked to services and employees for performance insights

---

### Chart of Accounts

A full double-entry accounting system for financial management.

- Three-level chart of accounts (CoA Level 1, 2, 3)
- Journal entry creation and management
- Accounting entries generated automatically from billing, payroll, and expense transactions
- Financial period management aligned to the configured fiscal year and closing dates

---

### Reporting

The reporting engine aggregates data across all modules to give business owners clear operational and financial visibility.

- Revenue reports (daily, weekly, monthly, annual)
- Booking and appointment analytics
- Employee attendance and performance summaries
- Payroll and staff cost reports
- Customer retention and visit frequency reports
- Expense reports by category and period
- Tax liability reports per period
- Promotion and coupon effectiveness reports

---

### User Management

Platform user accounts are managed independently from customer and employee records.

- User registration with role assignment (Admin, Client, Employee)
- Welcome email on account creation
- Role and permission management per user
- User listing and administration for tenant managers

---

## Activity Audit Trail

Every data mutation in the system is captured in a full audit log, recording:

- The user who performed the action
- The model and record affected
- The before and after state of the data
- A precise timestamp of the event

This provides a complete, tamper-evident history of all platform activity, supporting compliance, dispute resolution, and operational oversight.

---

## Multi-Tenancy

Paulina is a true multi-tenant platform. Each business client has:

- Fully isolated data scoped by tenant identifier
- Independent configuration (currency, timezone, tax rates, business hours, etc.)
- Separate user, employee, and customer records
- Branch-level sub-tenancy for multi-location businesses
- No cross-tenant data access by design

---

## Getting Started

### Requirements

- PHP 8.2+
- PostgreSQL 14+
- Composer 2+

### Installation

```bash
# Clone the repository
git clone <repository-url> paulina-client
cd paulina-client

# Install PHP dependencies
composer install

# Copy environment file and configure
cp .env.example .env
php artisan key:generate

# Run database migrations
php artisan migrate

# Seed initial data
php artisan db:seed

# Start the development server
php artisan serve
```

---

## Environment Variables

| Variable | Description |
|---|---|
| `APP_NAME` | Application name (default: `Paulina`) |
| `APP_URL` | Backend base URL |
| `FRONTEND_URL` | Frontend application URL (used for CORS and email links) |
| `SANCTUM_STATEFUL_DOMAINS` | Comma-separated list of trusted frontend domains |
| `DB_CONNECTION` | Database driver (`pgsql`) |
| `DB_HOST` | Database host |
| `DB_PORT` | Database port (default: `5432`) |
| `DB_DATABASE` | Database name |
| `DB_USERNAME` | Database username |
| `DB_PASSWORD` | Database password |
| `MAIL_MAILER` | Mail driver for transactional emails |
| `QUEUE_CONNECTION` | Queue driver (default: `database`) |
| `CACHE_DRIVER` | Cache driver (default: `file`) |
