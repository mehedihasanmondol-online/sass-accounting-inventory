# SaaS Accounting & Inventory System

A comprehensive, web-based Accounting and Inventory management solution built with a custom PHP backend and AngularJS frontend. This application is designed as a SaaS (Software as a Service) platform, supporting multi-tenancy, Point of Sale (POS), and Attendance machine integration.

## 🚀 Project Overview

This project provides a robust platform for businesses to manage their finances, inventory, and employees. It features a responsive Single Page Application (SPA) frontend and a RESTful-like PHP API backend. Key capabilities include offline support via PWA (Progressive Web App) technologies, integration with biometric attendance devices, and extensive reporting.

## ✨ Key Features

*   **Accounting Management**:
    *   Chart of Accounts
    *   General Ledger, Trial Balance, Income Statement
    *   Monthly Gross Profit Analysis
    *   Online Receipt Collection
*   **Inventory & Stock**:
    *   Item Management & Valuation
    *   Stock Analysis & Reporting
    *   Barcode & QR Code generation
*   **Point of Sale (POS)**:
    *   Web-based POS interface
    *   Thermal Printer support (`mike42/escpos-php`)
    *   Offline capabilities
*   **Attendance System**:
    *   Integration with ZKTeco/iClock biometric devices (`machine-controller`)
    *   Real-time attendance tracking
*   **SaaS Features**:
    *   Domain management & verification (`vesta-domain-add.php`)
    *   Subscription management (Suspend/Unregister domains)
    *   Automated payments
*   **User & Security**:
    *   JWT-based Authentication
    *   Role-based Access Control
    *   Secure Session Management
*   **Modern Web Features**:
    *   **PWA**: Offline support using Service Workers & IndexedDB (`JsStore`).
    *   **Responsive UI**: Built with UIKit and Altair Admin theme.
    *   **Push Notifications**: Web Push integration.

## 🛠 Technology Stack

### Backend
*   **Language**: PHP (Custom Architecture)
*   **Dependency Manager**: Composer
*   **Database**: MySQL
*   **Key Libraries**:
    *   `google/apiclient`: Google Cloud & API integration
    *   `firebase/php-jwt`: JSON Web Tokens for security
    *   `guzzlehttp/guzzle`: HTTP Client
    *   `phpmailer/phpmailer`: Email services
    *   `dompdf/dompdf`: PDF generation (Invoices, Reports)
    *   `intervention/image`: Image processing
    *   `mike42/escpos-php`: ESC/POS printer driver

### Frontend
*   **Framework**: AngularJS (v1.x)
*   **UI Library**: UIKit (Almost Flat theme)
*   **Template**: Altair Admin
*   **Data Storage**: JsStore (IndexedDB wrapper) for offline data
*   **Scripting**: jQuery, Service Warriors for PWA

## 📂 Project Structure

```
├── api/                  # Backend API endpoints
│   ├── authentication/   # Login & Auth logic
│   ├── chart-of-accounts/# Accounting specific endpoints
│   ├── item/             # Inventory/Item endpoints
│   ├── payment/          # Payment gateway integrations
│   └── ...
├── controllers/          # Core application logic & Libraries
│   └── packages/         # Composer dependencies (vendor)
├── machine-controller/   # Biometric device communication logic
├── templates/            # Frontend application templates
│   └── app/              # Main AngularJS App (SPA)
├── public/               # Publicly accessible assets
├── index.php             # Application entry point
├── define.php            # Global constants & configuration
└── PushPullServiceWorker.js # Service Worker for offline/sync
```

## ⚙️ Installation & Setup

1.  **Clone the repository**:
    ```bash
    git clone <repository-url>
    cd sass-accounting-inventory
    ```

2.  **Install Backend Dependencies**:
    ```bash
    cd controllers/packages
    composer install
    ```

3.  **Database Configuration**:
    *   Create a MySQL database.
    *   The application includes an installer. Navigate to the root URL (e.g., `http://localhost/sass-accounting-inventory/`).
    *   If the database is not configured, it will redirect to `/install` to set up the database connection and admin account.

4.  **Server Requirements**:
    *   PHP >= 7.4 (Recommended)
    *   MySQL / MariaDB
    *   Apache/Nginx with URL Rewriting enabled (for API routing).

## 📄 License

[Include License Information Here]