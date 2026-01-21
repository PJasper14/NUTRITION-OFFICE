# Setup Guide - Nutrition Office System

## Quick Start

### Step 1: Database Setup

1. Open **phpMyAdmin** (usually at `http://localhost/phpmyadmin`)
2. Click on **Import** tab
3. Choose file: `database/schema.sql`
4. Click **Go** to import

OR manually:

1. Open MySQL command line or phpMyAdmin SQL tab
2. Copy and paste the contents of `database/schema.sql`
3. Execute the SQL

### Step 2: Configure Database Connection

Edit `config/database.php`:

```php
define('DB_HOST', 'localhost');  // Usually 'localhost'
define('DB_USER', 'root');        // Your MySQL username
define('DB_PASS', '');            // Your MySQL password (empty for XAMPP default)
define('DB_NAME', 'nutrition_office');
```

### Step 3: Access the System

1. Make sure Apache and MySQL are running in XAMPP
2. Open your browser
3. Navigate to: `http://localhost/NUTRITION OFFICE/`
4. You should see the dashboard

## First Steps

1. **Add Household Profiles**
   - Click "Add New Household Profile" from dashboard
   - Fill in the BNS Form 1A
   - Save the data

2. **Create Survey Summary**
   - Click "Create Survey Summary"
   - Enter barangay and year
   - Click "Auto-Generate from Households" to populate data automatically
   - Review and save

3. **View Data**
   - Use "View All Households" to browse and search records

## Troubleshooting

### Database Connection Error
- Check if MySQL is running
- Verify database credentials in `config/database.php`
- Make sure database `nutrition_office` exists

### Page Not Found
- Check if Apache is running
- Verify the folder is in `htdocs` directory
- Check the URL path

### Form Not Saving
- Check database connection
- Verify all required fields are filled
- Check browser console for JavaScript errors

## Notes

- Default XAMPP MySQL password is empty (blank)
- All forms include validation
- Data is stored in MySQL database
- Forms can be printed from browser (Ctrl+P)
