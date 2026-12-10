# SAÉ CAFE ROJEL – Customer Relationship Management (CRM)

A web-based Customer Relationship Management (CRM) and Loyalty Membership System developed for **Saé Cafe Rojel** using Laravel.

The application helps manage customer memberships, transactions, loyalty points, reward redemptions, and customer activity through three dedicated user roles: Admin, Staff/Kasir, and Customer.

## Features

- Customer registration and authentication using Email OTP verification.
- Customer membership management and unique member QR codes.
- Transaction recording and automatic loyalty point calculation.
- Loyalty point balance and transaction history.
- Reward and stock management.
- Reward redemption with unique redemption codes and QR codes.
- Redemption verification by Staff.
- Automated pending redemption expiration.
- Customer notifications and activity history.
- Admin dashboard and transaction reports.
- Responsive interfaces for desktop, tablet, and mobile devices.

## Business Flow

1. **Customer Registration**  
   Customers register by providing their name, email address, password, and password confirmation.

2. **Email OTP Verification**  
   The system sends a One-Time Password (OTP) to the customer's registered email address using Laravel Mail and SMTP configuration. OTP codes are valid for 5 minutes and can only be used once.

3. **Membership Creation**  
   After successful verification, the customer receives a membership account, a unique member code, and a QR code identifier.

4. **Customer Verification**  
   Staff can search for customers or scan their membership QR codes to identify registered members.

5. **Transaction Recording**  
   Staff records customer purchases manually through the application.

6. **Automatic Loyalty Point Calculation**  
   The system automatically calculates loyalty points based on the following rule:

   **Rp10,000 = 1 Point**

   Earned points are recorded in the customer's point history.

7. **Reward Management**  
   Admin manages available rewards, required points, reward descriptions, images, and stock quantities.

8. **Reward Redemption Request**  
   Customers can submit reward redemption requests using their available points. The system generates a unique redemption code and QR code with a `Pending` status.

9. **Redemption Verification**  
   Staff verifies the redemption request. Points are deducted and reward stock is reduced only after successful confirmation.

10. **Automatic Redemption Expiration**  
    Pending redemption requests that remain unconfirmed for more than 24 hours are automatically changed to `Failed`. The reserved points are released, and the customer's actual point balance remains intact.

11. **Customer Notifications and History**  
    Customers can view updated point balances, transaction history, redemption history, and notifications.

## User Roles

### Admin

- Manage customer membership data.
- Manage rewards, reward images, and stock.
- Monitor transaction records.
- View customer point history.
- Monitor reward redemption records.
- Access dashboards and reports.

### Staff / Cashier

- Search and verify customer memberships.
- Scan customer QR codes.
- Record customer transactions.
- Calculate and record loyalty points automatically.
- Scan and verify reward redemption QR codes.
- Confirm or reject redemption requests according to the redemption rules.

### Customer

- Register and verify an account through Email OTP.
- Log in and log out.
- View and update profile information.
- View membership code and QR code.
- Check available loyalty points.
- Browse available rewards.
- Submit reward redemption requests.
- View transaction and redemption history.
- Receive system notifications.

## Technology Stack

- **Backend:** Laravel (PHP)
- **Frontend:** Blade Templates, HTML, CSS, JavaScript
- **Database:** MySQL
- **Authentication:** Laravel Authentication and API Authentication
- **Email Service:** Laravel Mail with SMTP
- **QR Code:** QR Code generation and scanning
- **Build Tools:** Node.js, NPM, and Vite

## Requirements

Before installing the application, make sure the following tools are available:

- PHP 8.4 or compatible version required by the project dependencies.
- Composer.
- MySQL or MariaDB.
- Node.js and NPM.
- Git.
- Laragon or another compatible local development environment.

## Installation and Setup

### 1. Clone the Repository

```bash
git clone https://github.com/sabrinadevi/SaeCaffe_CRM_Web.git
cd SaeCaffe_CRM_Web
```

### 2. Install PHP Dependencies

```bash
composer install
```

### 3. Configure Environment Variables

Copy the example environment file:

```cmd
copy .env.example .env
```

Configure the database connection and email SMTP credentials in the `.env` file.

### 4. Generate Application Key

```bash
php artisan key:generate
```

### 5. Configure the Database

Create a MySQL database named `sae_cafe_magang` or use another database name of your choice.

Update the following variables in `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=sae_cafe_magang
DB_USERNAME=root
DB_PASSWORD=
```

Run the database migrations:

```bash
php artisan migrate --seed
```

**Important:** Do not use `php artisan migrate:fresh` on a database containing important data because it will drop existing tables and recreate them.

The repository also includes `sae_cafe_CRM.sql`, which contains database table structures without customer or transaction records. The Laravel migrations are the recommended method for initializing a new development database.

### 6. Configure Email OTP

Configure the SMTP settings in `.env` to enable Email OTP verification.

For Gmail SMTP, provide the appropriate email address and an application password.

Make sure the following environment variables are configured:

- `MAIL_MAILER`
- `MAIL_HOST`
- `MAIL_PORT`
- `MAIL_USERNAME`
- `MAIL_PASSWORD`
- `MAIL_FROM_ADDRESS`
- `MAIL_FROM_NAME`

Email OTP is used for customer registration verification and password recovery.

### 7. Create Storage Symbolic Link

```bash
php artisan storage:link
```

This command connects the public storage directory to Laravel's storage system so reward images can be accessed by the application.

### 8. Install Frontend Dependencies

```bash
npm install
npm run build
```

### 9. Run the Application

```bash
php artisan serve
```

Open the application in your browser:

```text
http://127.0.0.1:8000
```

## Automated Redemption Expiration

The application includes an automated process for handling pending reward redemption requests.

- Pending redemption requests have a maximum processing period of 24 hours.
- Requests that exceed the expiration period are automatically marked as `Failed`.
- Unconfirmed redemption requests do not permanently deduct customer points.
- Customers receive notifications about redemption status changes.

The expiration process is registered in Laravel's task scheduler through `routes/console.php`.

For Windows environments, configure Windows Task Scheduler to execute:

```bash
php artisan schedule:run
```

Set the scheduled task to run periodically (every 5 minutes is sufficient for the current Windows setup).

Make sure the PHP executable path and Laravel project directory are configured correctly.

## Responsive Navigation

The application provides responsive navigation layouts for different screen sizes.

- **Desktop (1025px and above):** Sidebar remains open without hamburger or close buttons.
- **Tablet and Mobile (1024px and below):** Sidebar transforms into a navigation drawer.
- **Hamburger Button:** Opens the navigation drawer.
- **Close Button (X):** Closes the navigation drawer.

The same responsive navigation behavior is implemented for Admin and Staff interfaces. The Customer interface uses a Figma-inspired header with a mobile navigation drawer.

## Database and Data Security

- Sensitive environment variables must be stored in `.env`.
- The `.env` file must never be committed to a public repository.
- The `.env.example` file contains placeholder configuration values only.
- Database backups containing actual customer information must not be publicly shared.
- Customer passwords and authentication tokens must be protected.
- Use secure credentials and SMTP configuration in production environments.

## Project Structure

```text
SaeCaffe_CRM_Web/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   └── Middleware/
│   ├── Models/
│   ├── Notifications/
│   └── Services/
├── bootstrap/
├── config/
├── database/
│   ├── factories/
│   ├── migrations/
│   └── seeders/
├── docs/
├── public/
├── resources/
│   ├── css/
│   ├── js/
│   └── views/
├── routes/
├── storage/
├── tests/
├── .env.example
├── composer.json
├── package.json
├── sae_cafe_CRM.sql
└── README.md
```

## Project Purpose

SAÉ CAFE ROJEL CRM is designed to improve customer relationship management and encourage customer loyalty through an integrated membership and reward system.

The application provides a more organized way to manage customer information, purchases, loyalty points, and reward redemptions while supporting efficient daily cafe operations.