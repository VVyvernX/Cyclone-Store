# Cyclone Store - Setup Instructions

## Quick Setup Guide

### Prerequisites
- XAMPP (or similar PHP/MySQL environment)
- Web browser (Chrome, Firefox, Safari, Edge)
- Text editor (VS Code recommended)

### Step 1: Install XAMPP
1. Download XAMPP from https://www.apachefriends.org/
2. Install XAMPP with Apache and MySQL components
3. Start Apache and MySQL from XAMPP Control Panel

### Step 2: Project Setup
1. Copy the `cyclone-store` folder to `htdocs/` in your XAMPP installation
   - Windows: `C:/xampp/htdocs/cyclone-store/`
   - Mac: `/Applications/XAMPP/htdocs/cyclone-store/`
   - Linux: `/opt/lampp/htdocs/cyclone-store/`

### Step 3: Database Setup
1. Open phpMyAdmin: http://localhost/phpmyadmin
2. Create new database:
   - Database name: `cyclone_store`
   - Collation: `utf8mb4_unicode_ci`
3. Import database files:
   - Click on `cyclone_store` database
   - Click "Import" tab
   - Import `database/schema.sql` first
   - Then import `database/seed.sql`

### Step 4: Database Connection
1. Copy `database/connection.example.php` to `database/connection.php`
2. Edit `database/connection.php` if needed:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_NAME', 'cyclone_store');
   define('DB_USER', 'root');  // Your MySQL username
   define('DB_PASS', '');      // Your MySQL password
   ```

### Step 5: Access the Application
Open your web browser and navigate to:
```
http://localhost/cyclone-store/
```

## Test Accounts

After setup, you can use these test accounts:

### Admin Account
- **Email**: admin@cyclone.store
- **Password**: password

### Customer Account
- **Email**: test@example.com
- **Password**: password

### Demo Account
- **Email**: demo@cyclone.store
- **Password**: password

## Features to Test

### 1. Product Browsing
- View home page with featured products
- Browse product categories
- Search for products
- Filter by price, brand, category
- Sort products

### 2. Product Details
- Click on any product to view details
- View product images and specifications
- Add products to cart

### 3. Shopping Cart
- Add multiple products to cart
- Update quantities
- Remove items from cart
- Apply promo codes (try: SAVE10, FREESHIP)

### 4. Checkout Process
- Proceed to checkout with items in cart
- Fill shipping information
- Select payment method (UPI, Card, COD)
- Place order

### 5. User Authentication
- Register new account
- Login with existing account
- Logout functionality

### 6. Order Management
- View order history
- Check order status
- Cancel pending orders

## Troubleshooting

### Common Issues

#### 1. Database Connection Error
```
Error: Database connection failed
```
**Solution**: Check your MySQL credentials in `database/connection.php`

#### 2. 404 Not Found Error
```
Not Found: The requested URL was not found on this server
```
**Solution**: Ensure the project is in the correct XAMPP htdocs folder

#### 3. Blank White Page
**Solution**: Enable PHP error display in `php.ini`:
```ini
display_errors = On
error_reporting = E_ALL
```

#### 4. Images Not Loading
**Solution**: 
- Check if `assets/images/` folder exists
- Verify image file paths in database
- Add your own product images to `assets/images/`

#### 5. Cart Not Working
**Solution**: Ensure PHP sessions are enabled:
```ini
session.save_path = "C:/xampp/tmp"
session.auto_start = 0
```

### XAMPP Port Issues
If default ports are occupied:
- Apache: Change port from 80 to 8080
- MySQL: Change port from 3306 to 3307
- Access via: `http://localhost:8080/cyclone-store/`

## File Permissions (Linux/Mac)
```bash
chmod -R 755 cyclone-store/
chmod -R 777 cyclone-store/temp/
```

## Development Tips

### 1. Enable Error Reporting
Add this to `index.php` for development:
```php
error_reporting(E_ALL);
ini_set('display_errors', 1);
```

### 2. Debug API Calls
Use browser developer tools to check:
- Network tab for API requests
- Console for JavaScript errors
- Application tab for session data

### 3. Database Testing
Use phpMyAdmin to:
- Verify data insertion
- Check table structures
- Run custom queries

### 4. Mobile Testing
Test responsive design:
- Chrome DevTools device emulation
- Real mobile devices
- Different screen sizes

## Production Deployment

### Security Checklist
- [ ] Change default database passwords
- [ ] Disable PHP error display
- [ ] Implement HTTPS/SSL
- [ ] Set proper file permissions
- [ ] Validate all user inputs
- [ ] Use prepared statements (already implemented)

### Performance Optimization
- [ ] Enable PHP OPcache
- [ ] Optimize images
- [ ] Implement caching
- [ ] Use CDN for static assets

## Support

For issues and questions:
1. Check browser console for errors
2. Verify XAMPP services are running
3. Review database connection settings
4. Test with different browsers

## Next Steps

After successful setup:
1. Add your own product images
2. Customize colors and branding
3. Add payment gateway integration
4. Implement email notifications
5. Add admin panel for product management

---

**Happy Coding! 🚀**
