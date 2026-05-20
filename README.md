# Parish Reservation System


## Update  
This repository is a copy from an older version (Last changed: 2024) to implement environment file reading and remove SMTP credentials from source code.

---

## Overview

---

## Features

- **User-friendly Interface** — Intuitive UI for parishioners and administrators
- **Event Reservations** — Users can easily book services or events online
- **Admin Dashboard** — Manage reservations, users, events, and announcements
- **Payment Processing** — Support for GCash and PayMaya payment methods
- **Email Notifications** — Automated reminders and confirmation emails
- **Secure Configuration** — Environment-based secrets management (no credentials in source code)
- **Composer Integration** — Efficient PHP dependency management  

## Requirements

- [XAMPP](https://www.apachefriends.org/index.html) (Version 7.4 or higher)
- [Composer](https://getcomposer.org/)
- Web browser (Chrome, Firefox, Safari, Edge)
- Git (optional, for cloning)  

## Installation

### 1. Install XAMPP
Download and install from [apache friends](https://www.apachefriends.org/).

### 2. Install Composer
Download from [getcomposer.org](https://getcomposer.org/) and ensure it's accessible globally via command line.

### 3. Clone or Download Repository
**Via Git:**
```bash
git clone https://github.com/jhadeo/ParishReservation.git
cd ParishReservation
```
**Or download as ZIP and extract.**

### 4. Move to XAMPP `htdocs`
Copy the `ParishReservation` folder to your XAMPP directory:
- **Windows**: `C:\xampp\htdocs\ParishReservation`
- **macOS/Linux**: `/opt/lampp/htdocs/ParishReservation`

### 5. Install PHP Dependencies
```bash
cd /path/to/ParishReservation
composer install
```

### 6. Configure Environment Variables
Copy the example environment file:
```bash
cp .env.example .env
```

Edit `.env` with your database and email credentials

**⚠️ Important:** `.env` is ignored by git and should never be committed. Store actual credentials securely.

### 7. Setup Database
1. Start Apache and MySQL via XAMPP Control Panel
2. Open [phpMyAdmin](http://localhost/phpmyadmin)
3. Create a new database (e.g., `parishdb`)
4. Click **Import** and upload the SQL file from the repository
5. Verify the database name matches `DB_NAME` in your `.env` file

### 8. Verify Installation
Navigate to `http://localhost/ParishReservation/` in your browser. You should see the login page.  

## Running the Application

1. Start XAMPP — Launch Apache and MySQL services from XAMPP Control Panel
2. Open browser — Navigate to `http://localhost/ParishReservation/`
3. Login — Use admin or user credentials to access the system  

## Troubleshooting

| Issue | Solution |
|-------|----------|
| Apache/MySQL won't start | Check if ports 80/443 or 3306 are in use; reconfigure in XAMPP settings |
| Database connection failed | Verify DB credentials in `.env` match your setup; ensure MySQL is running |
| Composer errors | Delete `vendor/` folder and `composer.lock`, then run `composer install` again |
| 404 errors | Confirm files are in `htdocs` and navigate to `http://localhost/ParishReservation/` |
| Email not sending | Verify SMTP credentials in `.env`; enable "Less secure apps" on Gmail if needed |

## Security Notes

- **Never commit `.env` file** — It contains sensitive credentials
- **Use app passwords** — For Gmail, generate an [app-specific password](https://support.google.com/accounts/answer/185833)
- **Database backups** — Regularly back up your `parishdb` database
- **Update dependencies** — Run `composer update` periodically to patch vulnerabilities

## License

This project is licensed under the [MIT License](LICENSE).