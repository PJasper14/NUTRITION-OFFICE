# Nutrition Office System - Cabuyao City

A web-based system for digitizing and managing household nutrition profiles and survey summaries for the City Nutrition Office of Cabuyao, Laguna.

## Features

1. **Household Profile (BNS Form 1A)**
   - Digital entry form matching the official BNS Form 1A
   - Captures detailed household information including:
     - Location (Barangay, Purok/Sito)
     - Household identification
     - Family members by age classification
     - Father, Mother, and Caregiver information
     - Household practices (Family Planning, Toilet Type, Water Source, etc.)

2. **Family Profile Survey Summary**
   - Aggregated summary form for barangay-level data
   - Auto-generation from household records
   - Manual data entry option
   - Comprehensive statistics and summaries

3. **Dashboard**
   - Overview statistics
   - Quick access to all features
   - Recent household profiles

4. **View Households**
   - Browse all household records
   - Filter by barangay
   - Search functionality
   - Pagination support

## Requirements

- PHP 7.4 or higher
- MySQL/MariaDB 5.7 or higher
- Apache web server (XAMPP recommended)
- Modern web browser

## Installation

1. **Database Setup**
   - Open phpMyAdmin or MySQL command line
   - Import the database schema:
     ```sql
     source database/schema.sql
     ```
   - Or manually execute the SQL file in phpMyAdmin

2. **Database Configuration**
   - Edit `config/database.php` with your database credentials:
     ```php
     define('DB_HOST', 'localhost');
     define('DB_USER', 'root');
     define('DB_PASS', '');
     define('DB_NAME', 'nutrition_office');
     ```

3. **Web Server Setup**
   - Place the project folder in your web server directory (e.g., `htdocs` for XAMPP)
   - Ensure Apache and MySQL services are running
   - Access the system via: `http://localhost/NUTRITION OFFICE/`

## Usage

### Adding Household Profiles

1. Navigate to "Household Profile" from the main menu
2. Fill in all required fields (marked with *)
3. The system automatically calculates total members based on age group entries
4. Click "Save Household Profile" to submit

### Creating Survey Summary

1. Navigate to "Survey Summary" from the main menu
2. Enter basic information (Barangay, Year, etc.)
3. Option 1: Click "Auto-Generate from Households" to automatically populate data
4. Option 2: Manually enter summary data
5. Review and click "Save Survey Summary"

### Viewing Households

1. Navigate to "View Households" from the main menu
2. Use filters to search by barangay or household number/name
3. Browse through paginated results

## File Structure

```
NUTRITION OFFICE/
├── assets/
│   ├── css/
│   │   └── style.css          # Main stylesheet
│   └── js/
│       └── main.js            # JavaScript functions
├── config/
│   └── database.php           # Database configuration
├── database/
│   └── schema.sql             # Database schema
├── includes/
│   ├── header.php             # Page header
│   └── footer.php             # Page footer
├── index.php                  # Dashboard
├── household_form.php         # BNS Form 1A entry form
├── process_household.php      # Household form handler
├── summary_form.php           # Survey summary form
├── process_summary.php        # Summary form handler
├── generate_summary.php       # Auto-generate summary from households
├── view_households.php        # View all households
└── README.md                  # This file
```

## Forms Digitized

1. **BNS Form No. 1A - HOUSEHOLD PROFILE**
   - Philippine Plan of Action for Nutrition
   - Edited 18 March 2024
   - All columns (C1-C34) implemented

2. **FAMILY PROFILE Survey Summary 2026**
   - City Nutrition Office - Cabuyao
   - All sections and categories implemented

## Notes

- All data is stored in MySQL database
- Forms include validation for required fields
- Auto-calculation features for totals
- Responsive design for desktop and mobile devices
- Data can be exported or printed from the view pages

## Support

For issues or questions, contact the City Nutrition Office - Cabuyao, Laguna.
