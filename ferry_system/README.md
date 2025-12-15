# ByahIsla - Ferry Ticket Reservation System

A comprehensive ferry booking and management system built with HTML, Tailwind CSS, JavaScript, PHP, and MySQL on XAMPP. Designed for ferry operators across Mindanao.

## Features

### User Features
- **User Registration & Login** - Secure account creation and authentication
- **Search Ferry Trips** - Search available routes by origin, destination, and date
- **View Trip Details** - See ferry details, schedules, and available ticket classes
- **Book Tickets** - Multiple ticket classes (Economy, Business, VIP) with different amenities
- **Passenger Details** - Collect passenger information during booking
- **Reservation Confirmation** - Unique booking code and confirmation summary
- **View My Reservations** - Access all bookings with status tracking
- **Cancel Reservation** - Cancel bookings with automatic seat restoration
- **User Profile Management** - Update personal information and change password
- **Secure Payment** - Multiple payment methods (Credit Card, Debit Card, Mobile Money, Cash)
- **Payment Success Confirmation** - Transaction receipt and booking details

### Admin Features
- **Admin Dashboard** - Overview with key statistics
- **Manage Ferry Fleet** - Add, edit, and manage ferries
- **Manage Routes** - Create and manage ferry routes with pricing
- **Manage Schedules** - Set schedules with ticket availability
- **Manage Ticket Classes** - Configure Economy, Business, and VIP options
- **Manage Reservations** - View, filter, and update all bookings
- **User Management** - View and manage all registered users
- **Reports & Analytics**
  - Daily reports with booking and revenue stats
  - Monthly reports with utilization metrics
  - Revenue tracking and passenger counts

### System Features
- **MySQL Database** - Comprehensive relational database schema
- **Ticket Availability Control** - Prevent overbooking with real-time seat tracking
- **Automatic Seat Restoration** - Seats restored when bookings are cancelled
- **Multi-Tier Pricing** - Different prices for different ticket classes
- **Responsive Design** - Works on all devices (Mobile, Tablet, Desktop)
- **Security** - Password hashing, input validation, SQL injection prevention
- **Session Management** - Secure user authentication

## Database Schema

### Tables
- **users** - User accounts with roles (admin, customer)
- **ferries** - Ferry fleet management
- **routes** - Ferry routes with pricing
- **schedules** - Ferry schedules with dates and times
- **ticket_classes** - Ticket type definitions (Economy, Business, VIP)
- **schedule_classes** - Available classes per schedule with seat counts
- **bookings** - Reservation records
- **passengers** - Passenger details per booking
- **payments** - Payment transaction history

## Project Structure

```
ferry_system/
├── index.php                          # Home page
├── logout.php                         # Logout script
├── assets/
│   ├── css/
│   │   └── style.css                 # Custom styles
│   ├── js/
│   │   ├── main.js                   # Main JavaScript
│   │   └── booking.js                # Booking page script
│   └── images/                       # Image assets
├── database/
│   └── schema.sql                    # Complete database schema
├── includes/
│   ├── navbar.php                    # Navigation bar
│   └── footer.php                    # Footer component
├── pages/
│   ├── login.php                     # User login
│   ├── register.php                  # User registration
│   ├── booking.php                   # Search and book trips
│   ├── trip_details.php              # Trip information page
│   ├── passenger_form.php            # Passenger details form
│   ├── confirmation.php              # Booking confirmation
│   ├── checkout.php                  # Payment page
│   ├── payment_success.php           # Payment confirmation
│   ├── my_bookings.php               # User bookings list
│   ├── profile.php                   # User profile management
│   └── admin/
│       ├── dashboard.php             # Admin dashboard
│       ├── manage_ferries.php        # Ferry management
│       ├── manage_routes.php         # Route management
│       ├── manage_schedules.php      # Schedule management
│       ├── manage_reservations.php   # Reservation management
│       ├── manage_users.php          # User management
│       └── reports.php               # Reports and analytics
└── php/
    ├── config.php                    # Database configuration
    ├── functions.php                 # Core business logic
    └── api.php                       # API endpoints
```

## Installation & Setup

### 1. Prerequisites
- XAMPP installed and running
- PHP 7.4 or higher
- MySQL 5.7 or higher

### 2. Database Setup
1. Open phpMyAdmin: `http://localhost/phpmyadmin`
2. Create new database: `ferry_system`
3. Import the schema:
   - Navigate to the Import tab
   - Select `database/schema.sql`
   - Click Import

### 3. Configuration
Update `php/config.php` if needed:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'ferry_system');
```

### 4. Start the System
1. Start Apache and MySQL from XAMPP Control Panel
2. Open browser: `http://localhost/ferry_system`

## Default Admin Account

Create an admin account by running this SQL in phpMyAdmin:

```sql
INSERT INTO users (username, email, password, full_name, phone, role) 
VALUES ('admin', 'admin@ferrysystem.com', '$2y$10$YOUR_HASHED_PASSWORD', 'Admin User', '+1-555-0000', 'admin');
```

To hash a password, use: `echo password_hash("yourpassword", PASSWORD_BCRYPT);`

## Security Features

- **Password Hashing** - bcrypt algorithm for secure password storage
- **Prepared Statements** - SQL injection prevention
- **Session Management** - Secure user authentication
- **Input Validation** - All user inputs validated
- **Role-Based Access Control** - Admin vs Customer permissions
- **Transaction Safety** - Database transactions for critical operations

## Payment Methods

The system supports:
- Credit Card
- Debit Card
- Mobile Money
- Cash (Pay at Terminal)

## Ticket Classes

### Economy
- Basic seating
- Standard facilities
- Base price

### Business
- Reserved seating
- Complimentary beverages
- Priority boarding
- 1.5x base price

### VIP
- Premium seating
- Meals included
- Priority support
- Lounge access
- 2x base price

##  Reports Available

### Daily Report
- Total bookings
- Total passengers
- Total revenue
- Confirmed bookings count

### Monthly Report
- Total bookings
- Total passengers
- Total revenue
- Average booking value

##  Key Functions

### User Functions
- `register_user()` - Create new user account
- `login_user()` - Authenticate user
- `update_user_profile()` - Update user details
- `change_user_password()` - Change password

### Booking Functions
- `search_trips()` - Search available trips
- `create_booking_with_class()` - Create booking with ticket class
- `get_booking_details()` - Get full booking information
- `cancel_booking()` - Cancel and restore seats

### Admin Functions
- `get_dashboard_stats()` - Dashboard statistics
- `get_daily_report()` - Daily analytics
- `get_monthly_report()` - Monthly analytics
- `get_all_users()` - User management

##  Technology Stack

- **Frontend**
  - HTML5
  - Tailwind CSS
  - JavaScript (ES6+)

- **Backend**
  - PHP 7.4+
  - MySQL 5.7+

- **Tools**
  - XAMPP
  - phpMyAdmin

## User Flow

### Customer Journey
1. Register/Login
2. Search trips by route and date
3. View trip details with ticket classes
4. Select passengers and complete details
5. Review confirmation
6. Proceed to payment
7. Receive payment confirmation
8. Access booking in "My Bookings"
9. Option to cancel or download ticket

### Admin Workflow
1. Login to admin portal
2. View dashboard statistics
3. Manage ferries, routes, schedules
4. Configure ticket availability
5. Monitor reservations
6. Generate reports
7. Manage users

## Troubleshooting

### Database Connection Error
- Ensure MySQL is running in XAMPP
- Verify credentials in `php/config.php`
- Check database exists: `ferry_system`

### Page Not Found
- Ensure Apache is running
- Check URL is: `http://localhost/ferry_system`
- Verify all files are in correct directories

### Login Issues
- Clear browser cache and cookies
- Verify user exists in database
- Check password is correct


## Future Enhancements

- [*] Email notifications for bookings
- [ ] SMS confirmations
- [ ] PDF ticket downloads
- [ ] Seat selection UI
- [ ] Multi-language support
- [ ] Mobile app
- [ ] Advanced analytics dashboard
- [*] Integration with payment gateways
- [ ] Cancellation and refund automation
- [ ] Real-time seat availability updates
