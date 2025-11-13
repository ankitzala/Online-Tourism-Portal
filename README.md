# Online Tourism Portal

An online tourism management platform built with PHP and JavaScript to help travelers explore packages, manage bookings, and handle user activities. The project supports admin and user roles, interactive interfaces, and dynamic content display.

## Features

- **User Registration & Authentication** — Secure login and registration system for users
- **Booking Management** — Users can browse and book holiday packages
- **Admin Panel** — Comprehensive admin dashboard for managing users, holidays, and orders
- **Password Management** — Change password functionality for both users and admins
- **Responsive UI** — Clean and responsive design using CSS and JavaScript
- **File Upload** — Support for documentation and image uploads
- **Order Tracking** — View and manage booking orders

## Project Structure

```
Online-Tourism-Portal/
├── Css/                      # Stylesheets and CSS assets
├── Documentetion/            # Project documentation and resources
├── contact/                  # Contact forms and processing scripts
├── content2/                 # Extended content and data scripts
├── database/                 # Database scripts and migrations
├── images/                   # Static images and media files
├── report/                   # Report generation functionality
├── index.php                 # Main entry point
├── admin.php                 # Admin login page
├── ahome.php                 # Admin dashboard home
├── home.php                  # User homepage
├── book.php                  # Booking management
├── Detail.php                # Package details view
├── holiday.php               # Holiday packages listing
├── orders.php                # Order management
├── newReg.php                # New user registration
├── changePassword.php        # User password change
├── changePasswordAdmin.php   # Admin password change
├── logout.php                # Session logout
└── style.css                 # Main stylesheet
```

## Technologies Used

- **Backend:** PHP
- **Database:** MySQL
- **Frontend:** HTML5, CSS3, JavaScript
- **Libraries:** Bootstrap (via ex2.css/ex2.js), Custom JavaScript (sld.js)

## Getting Started

### Prerequisites

- PHP 7.x or newer
- MySQL/MariaDB database
- Apache/Nginx web server
- Modern web browser

### Installation

1. **Clone the Repository**
   ```bash
   git clone https://github.com/ankitzala/Online-Tourism-Portal.git
   cd Online-Tourism-Portal
   ```

2. **Set Up Local Environment**
   - Install XAMPP, LAMP, or WAMP stack
   - Copy the project folder to your web server directory:
     - XAMPP: `htdocs/`
     - WAMP: `www/`
     - LAMP: `/var/www/html/`

3. **Configure Database**
   - Create a new MySQL database
   - Import the database schema from the `/database/` directory (if available)
   - Update database connection settings in `app.php` or `setting.php`

4. **Run the Application**
   - Start your web server (Apache/MySQL)
   - Navigate to `http://localhost/Online-Tourism-Portal` in your browser
   - Access admin panel at `http://localhost/Online-Tourism-Portal/admin.php`

## Usage

### For Users
1. Register a new account via the registration page
2. Browse available holiday packages
3. Book packages and manage your orders
4. Update your profile and change password

### For Admins
1. Login through the admin panel (`admin.php`)
2. Manage holiday packages and user bookings
3. View and process customer orders
4. Generate reports and analytics

## Configuration

Update database connection settings in your configuration files:

```php
// Example configuration
$servername = "localhost";
$username = "your_username";
$password = "your_password";
$dbname = "tourism_portal";
```

## Contributing

Contributions are welcome! Please follow these steps:

1. Fork the repository
2. Create a new branch (`git checkout -b feature/YourFeature`)
3. Commit your changes (`git commit -m 'Add some feature'`)
4. Push to the branch (`git push origin feature/YourFeature`)
5. Open a Pull Request

## License

This project is developed for educational purposes. Please refer to the `/Documentetion/` folder for more details on usage rights.

## Contact

For questions or support, please open an issue on GitHub.

## Acknowledgments

- Built as a practical learning project
- Uses Bootstrap framework for responsive design
- Implements standard web security practices

---

**Note:** Make sure to configure your database credentials and test all functionalities in a local environment before deploying to production.