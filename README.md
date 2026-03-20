# Cyclone Store

Mobile-first e-commerce watch store built with PHP, Bootstrap 5, Vanilla JS, and MySQL.

## Tech Stack
- **Backend**: PHP 8+
- **Frontend**: Bootstrap 5 + Vanilla JavaScript (SPA)
- **Database**: MySQL (XAMPP)
- **Pattern**: PHP partials + fetch() content swapping

## Setup Instructions

1. Place this folder in `htdocs/cyclone-store/` in XAMPP
2. Start XAMPP (Apache + MySQL)
3. Create database: `cyclone_store`
4. Import `database/schema.sql` and `database/seed.sql`
5. Visit: `http://localhost/cyclone-store/`

## Project Structure

```
cyclone-store/
├── index.php                   # SPA shell
├── api/                        # JSON API endpoints
├── pages/                      # PHP view partials
├── database/                   # DB connection and schema
├── assets/                     # CSS and JS files
└── temp/                       # Temporary files (gitignored)
```

## Features

- Single Page Application (SPA) navigation
- Product catalog with filtering and search
- Shopping cart (session-based)
- User authentication
- Order management
- Mobile-responsive design
- UPI/Razorpay payment integration

## License

MIT License
