# Transport Tracking System (PHP + MySQL)

A complete transport consignment tracking system with secure admin authentication and a clean responsive UI.

## Features

- Admin login panel with secure password hashing
- Tracking ID auto generation
- Payment status support (`Paid`, `Unpaid`, `Partial`)
- Optional show/hide expected delivery date for clients
- Client portal hides last location and exact status date/time
- Delivered consignments auto-close
- Responsive Bootstrap-based UI

## Folder Structure

```text
Transport-tracking-system/
├── admin/
│   ├── dashboard.php
│   ├── login.php
│   ├── logout.php
│   └── update-status.php
├── assets/
│   └── css/
│       └── style.css
├── config/
│   ├── app.php
│   └── database.php
├── database/
│   └── schema.sql
├── includes/
│   ├── auth.php
│   └── functions.php
├── partials/
│   ├── footer.php
│   └── header.php
├── index.php
├── track.php
└── README.md
```

## Setup

1. Import schema:
   - Open MySQL client (phpMyAdmin or CLI)
   - Run `database/schema.sql`
2. Update database credentials in `config/database.php`.
3. Serve project via Apache/Nginx with PHP 8+.
4. Login as admin:
   - Username: `admin`
   - Password: `Admin@123`

## Security Notes

- Passwords are stored with `password_hash`.
- Authentication validates using `password_verify`.
- Session ID regeneration is enabled on login.
- CSRF tokens are used on all forms.
- PDO prepared statements are used for SQL operations.
