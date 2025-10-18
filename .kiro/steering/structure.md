# Project Structure & Organization

## File Naming Conventions
- **Main Pages**: `{module}.php` (e.g., `members.php`, `expenses.php`)
- **Functions**: `{module}_functions.php` (e.g., `member_functions.php`)
- **Handlers**: `{module}_handler.php` (e.g., `expense_handler.php`)
- **JavaScript**: `{module}.js` or `{module}_charts.js`
- **Statistics**: `{module}_statistics_handler.php`
- **PDF Exports**: `{module}_pdf_export.php`

## Core Architecture Patterns

### Database Layer
- **config.php**: Main database connection and authentication
- **config/db_connect.php**: Alternative database connection
- **PDO with prepared statements**: All database queries use parameterized queries
- **Session-based authentication**: `requireLogin()` function for protected pages

### Page Structure Pattern
```php
<?php
require_once 'config.php';
requireLogin(); // Authentication check

// Page logic here

?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<!-- HTML content -->
```

### Multi-tenant Architecture
- All tables include `association_id` foreign key
- Session stores `$_SESSION['association_id']` for data isolation
- Election periods tracked via `period_display` field

## Key Directories

### Core Application
- **Root**: Main application pages and entry points
- **config/**: Database configuration files
- **ajax/**: AJAX endpoint handlers
- **ajax_handlers/**: Additional AJAX processing

### Assets & Resources
- **css/**: Stylesheets (main: `style.css`)
- **js/**: JavaScript files and charts
- **images/**: Static images, logos, member photos
- **uploads/**: User-uploaded files (documents, receipts, logos)
- **font/**: Custom Arabic fonts (Tajawal)

### External Libraries
- **tcpdf/**: PDF generation library
- **Accounts_3/**: Separate PyQt5 desktop accounting application

### Data Management
- **sql/**: SQL scripts and migrations
- **backup/**: Database backup files

## Module Organization

### Member Management
- `members.php` - Member listing
- `manage_member.php` - Individual member management
- `member_functions.php` - Member-related functions
- `member_handler.php` - Form processing

### Financial Management
- `income.php`, `expenses.php` - Financial tracking
- `treasury_balance.php` - Balance overview
- `financial_report.php` - Financial reporting

### Meeting & Activity Management
- `meetings.php`, `activities_list.php` - Event management
- `meeting_details.php`, `activities_details.php` - Detailed views

### Office Management
- `office.php` - Board member management
- `election_periods.php` - Term management
- `association_info.php` - Association details

## Code Style Guidelines
- **Arabic Comments**: Use Arabic for user-facing text and comments
- **RTL Layout**: All pages use `dir="rtl"` and RTL Bootstrap
- **Consistent Navigation**: Standard navbar structure across all pages
- **Error Handling**: Try-catch blocks for database operations
- **Security**: Input validation and prepared statements mandatory