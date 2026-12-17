# 🩸 Blood Shield

### Blood Donation Management System

Blood Shield is a web-based blood donation management system designed to organize donor information, manage blood donations, track available blood units, and simplify blood request management.

The project aims to make blood bank operations more organized, accessible, and efficient through a simple and responsive web application.

---

## 🌐 Deployment Status

- **Hosting Platform:** Render
- **Application URL:** not available
- **GitHub Repository:** https://github.com/CIS-Ahmad/Blood-Shield

> **Deployment Notice:** The Laravel application has been deployed to Render, but the website is not currently fully operational. The application depends on a Microsoft SQL Server database that is currently hosted locally on the developer's computer. Since Render cannot directly access this local database, database-dependent features cannot work in the deployed environment.

> Cloud database hosting and migration of the existing database, including its data, are required before the website can become fully functional online.

---

## ✨ Features

### Dashboard
- Overview of registered donors.
- Total donations.
- Available blood units.
- Today's donations.

### Donor Management
- View registered donors.
- Register new donors.
- View individual donor profiles.
- Search for donors using their unique ID.
- Check email availability before registration.
- Prevent duplicate email registration.

### Donation Management
- Search for donors.
- Retrieve donor information from the database.

### Blood Storage
- View available blood units.
- Display availability by blood type.
- Exclude expired or unavailable donations.

### Blood Request Management
- Create blood requests.
- Select blood type and requested quantity.
- Check available stock.
- Automatically update blood availability when a request is created.
- View request history.

### Admin Management
- Admin authentication.
- Main administrator verification through email.
- Create and manage administrator accounts.
- Protected administrator deletion with email verification.

---

## 🛠️ Technologies Used

| Technology | Purpose |
|---|---|
| PHP 8.4 | Backend programming |
| Laravel 13 | Web application framework |
| Microsoft SQL Server | Database management |
| Eloquent ORM | Database interaction |
| HTML5 | Page structure |
| CSS3 | Styling |
| Bootstrap 5 | Responsive UI |
| JavaScript | Frontend interactions |
| Bootstrap Icons | Interface icons |
| Laravel Blade | Templating engine |
| Resend | Email delivery |
| Git & GitHub | Version control |
| Render | Application hosting |

---

## 🗄️ Database

Blood Shield uses Microsoft SQL Server as its database management system.

The database includes the following main tables:

- `Admin`
- `Person`
- `Blood_Type`
- `Blood_Donation`
- `Blood_Req`

The application uses Laravel Eloquent models and relationships to communicate with the database.

**Current database status:**

The database is configured and working in the local development environment. However, it has not yet been hosted online.

The existing database structure and records need to be migrated to a cloud-hosted SQL Server instance before the deployed application can operate correctly.

---

## 📸 Application Pages

The system currently includes:

1. Dashboard
2. Donors
3. Add New Donor
4. Donor Details
5. Donations
6. Blood Storage
7. Blood Requests
8. Admin Management
9. Login
10. About Us

---

## ⚙️ Installation

Follow these steps to run Blood Shield locally.

### Prerequisites

- PHP 8.4 or compatible version.
- Composer.
- Microsoft SQL Server.
- SQL Server PHP extensions (`sqlsrv` and `pdo_sqlsrv`).
- Node.js and npm (if frontend dependencies are needed).
- Git.

### 1. Clone the repository

```bash
git clone https://github.com/CIS-Ahmad/Blood-Shield.git
```

### 2. Navigate to the project directory

```bash
cd Blood-Shield
```

### 3. Install PHP dependencies

```bash
composer install
```

### 4. Create the environment file

```bash
copy .env.example .env
```

### 5. Generate the application key

```bash
php artisan key:generate
```

### 6. Configure the database

Create or restore the BloodShield database in SQL Server.

Configure your `.env` file:

```env
DB_CONNECTION=sqlsrv
DB_HOST=YOUR_SQL_SERVER_HOST
DB_PORT=
DB_DATABASE=BloodShield
DB_USERNAME=YOUR_DATABASE_USERNAME
DB_PASSWORD=YOUR_DATABASE_PASSWORD
```

Make sure the existing database tables and relationships are available.

### 7. Configure email (optional)

Blood Shield uses Resend for email verification.

```env
MAIL_MAILER=resend
RESEND_API_KEY=YOUR_RESEND_API_KEY
MAIL_FROM_ADDRESS=YOUR_SENDER_ADDRESS
MAIL_FROM_NAME="Blood Shield"
```

Never upload your actual `.env` file or API credentials to GitHub.

### 8. Install frontend dependencies (if required)

```bash
npm install
```

### 9. Start the development server

```bash
php artisan serve
```

Open:

`http://127.0.0.1:8000`

---

## 🚧 Development Status

Blood Shield is actively under development.

### Completed
- Laravel application structure.
- SQL Server database integration locally.
- Eloquent models and relationships.
- Donor registration and management.
- Database-backed authentication.
- Email verification using Resend.
- Administrator management.
- Blood storage calculations.
- Blood request creation and stock updates.
- Initial deployment to Render.

### Planned
- Host SQL Server in a cloud environment.
- Migrate the existing database structure and records.
- Connect the Render application to the hosted database.
- Test all features in the online environment.
- Complete donation recording and history management.
- Additional testing and security improvements.

---

## 🎯 Project Goal

The goal of Blood Shield is to provide a simple and organized platform for managing blood donors, donations, blood requests, and blood availability.

The project aims to improve the organization of blood bank operations and provide a foundation for a more complete blood bank management system.

---

## 👨‍💻 Developer

**ICE**

GitHub: [@CIS-Ahmad](https://github.com/CIS-Ahmad)

---

## 📄 License

This project is open-source and currently intended for educational and demonstration purposes.
