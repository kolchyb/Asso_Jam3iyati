# Technology Stack

## Backend
- **PHP**: Core server-side language
- **MySQL**: Primary database (associations_db)
- **PDO**: Database abstraction layer with prepared statements
- **Session Management**: PHP sessions for authentication

## Frontend
- **HTML5**: Semantic markup with RTL support (`dir="rtl"`)
- **CSS3**: Custom styling with Arabic font support (Tajawal)
- **Bootstrap 5**: RTL-enabled CSS framework
- **JavaScript**: Client-side interactivity and AJAX
- **Font Awesome**: Icon library

## Additional Components
- **TCPDF**: PDF generation library
- **PyQt5 Desktop App**: Separate accounting module (Accounts_3/)

## Database Configuration
- **Host**: localhost
- **Database**: associations_db
- **Charset**: utf8mb4 for proper Arabic support
- **Engine**: InnoDB with foreign key constraints

## Key Libraries & CDNs
- Bootstrap RTL: `https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css`
- Font Awesome: `https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css`
- Custom Font: Tajawal-Regular.ttf for Arabic typography

## Development Commands
```bash
# Start local development server
php -S localhost:8000

# Database setup
mysql -u root -p < database.sql

# For Python desktop component
cd Accounts_3
pip install -r requirements.txt
python main.py
```

## File Structure Conventions
- **Root level**: Main application files (PHP)
- **config/**: Database configuration
- **css/**: Stylesheets
- **js/**: JavaScript files
- **images/**: Static images and logos
- **uploads/**: User-uploaded files
- **tcpdf/**: PDF generation library
- **font/**: Custom fonts