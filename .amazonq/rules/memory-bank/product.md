# Product Overview — NGIS Market Management System

## Purpose
NGIS Market (Nigerian GIS Market) is a web-based administration platform for managing formal markets in Nigeria. It digitises the full lifecycle of market governance: shop enumeration, billing, payment collection, insurance, and compliance reporting — replacing paper-based processes with a structured, auditable system.

## Value Proposition
- Centralised registry of all shops across multiple markets with GIS geometry support
- Automated bill generation with dimension-based rent calculation and penalty enforcement
- Multi-channel payment collection (Paystack, Flutterwave, cash) with receipt generation
- Full audit trail on every financial action
- SMS notifications to shop owners for reminders and receipts
- Role-based access control for admin staff and enumerators

## Key Features

### Enumeration & Shop Registry
- Enumerators register shops with owner details, dimensions, QR codes, and GPS coordinates
- Shops organised by Market → Market Line → Shop Category hierarchy
- QR code generation per shop for field identification
- Photo capture and storage per shop

### Billing Engine
- Bulk bill generation wizard: select markets/lines/categories → preview amounts → confirm → async job
- Dimension-adjusted rent formula: `base_rent × (length × width / 10)`
- Insurance auto-calculated at 10% of adjusted rent
- Per-shop amount overrides before generation
- Idempotent generation (skip if bill already exists for shop+year+bill_type)
- Penalty application on overdue bills
- Bill statuses: unpaid → partial → paid / overdue / waived / cancelled

### Payment Processing
- Payments linked to bills with partial payment support
- Paystack and Flutterwave gateway integration
- PDF receipt generation (DomPDF)
- Payment receipt SMS dispatch

### Reporting & Compliance
- Excel exports for bills and shops (Maatwebsite Excel)
- Audit log on every create/update/delete action
- Dashboard KPIs: revenue, pending bills, shop counts, enumerator activity

### Notifications
- SMS via SmsService (configurable gateway)
- Bill reminders, payment receipts, and custom notifications
- IMERMS notification model for system-level alerts

## Target Users
- **Market Authority Admins** — full access to all modules
- **Finance Officers** — billing, payments, reports
- **Enumerators** — shop registration and field data collection
- **Market Supervisors** — read-only reporting and oversight

## Currency
Nigerian Naira (₦) throughout all financial displays and calculations.
