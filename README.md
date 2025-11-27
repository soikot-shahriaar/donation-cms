# 🎯 Donation Tracking CMS

A comprehensive web-based donation management system built with PHP and MySQL. This CMS allows organizations to efficiently track donors, manage donations, and generate reports for their fundraising activities.

## 🚀 Technologies Used

- **Backend**: PHP 7.4+
- **Database**: MySQL 5.7+
- **Frontend**: HTML5, CSS3, JavaScript
- **Framework**: Bootstrap 5.3.0
- **Icons**: Font Awesome 6.0.0
- **Charts**: Chart.js
- **Server**: Apache (XAMPP/WAMP/LAMP)

## 📋 Project Overview

The Donation Tracking CMS is a complete solution for non-profit organizations, charities, and fundraising campaigns to manage their donation processes. It provides a user-friendly interface for administrators to track donors, record donations, manage campaigns, and generate comprehensive reports.

### Key Features

✅ **Donor Management**
- Add, edit, and delete donor information
- Search and filter donors
- Track donor types (Individual, Organization, Foundation)
- Complete contact information management

✅ **Donation Tracking**
- Record donations with detailed information
- Multiple payment method support
- Campaign assignment
- Receipt status tracking
- Transaction ID management

✅ **Campaign Management**
- Create and manage fundraising campaigns
- Set goals and deadlines
- Track campaign progress
- Generate campaign-specific reports

✅ **Reporting & Analytics**
- Comprehensive donation reports
- Donor retention analysis
- Campaign performance metrics
- Financial summaries
- Custom date range reports

✅ **User Management**
- Admin user authentication
- Role-based access control
- User activity monitoring
- Secure login/logout system

✅ **Dashboard & Statistics**
- Real-time donation statistics
- Visual charts and graphs
- Recent activity overview
- Quick action buttons

## 👥 User Roles

### Administrator
- Full access to all system features
- Manage donors and donations
- Create and edit campaigns
- Generate reports
- Manage user accounts
- System configuration

### Manager (Future Implementation)
- Limited administrative access
- View and edit donations
- Basic reporting access
- Donor management

## 📁 Project Structure

```
donation-cms/
├── admin/                          # Admin panel files
│   ├── includes/                   # Admin templates
│   │   ├── header.php             # Admin header template
│   │   └── footer.php             # Admin footer template
│   ├── dashboard.php              # Main dashboard
│   ├── donors.php                 # Donors management
│   ├── donations.php              # Donations management
│   ├── donor_add.php              # Add new donor
│   ├── donation_add.php           # Add new donation
│   ├── campaigns.php              # Campaigns (under construction)
│   ├── reports.php                # Reports (under construction)
│   ├── users.php                  # Users (under construction)
│   ├── login.php                  # Admin login
│   └── logout.php                 # Admin logout
├── assets/                        # Static assets
│   ├── css/
│   │   └── style.css             # Custom styles
│   └── js/
│       └── script.js             # Custom JavaScript
├── config/                       # Configuration files
│   └── database.php              # Database configuration
├── includes/                     # Core PHP classes
│   ├── bootstrap.php             # Application bootstrap
│   ├── Database.php              # Database connection class
│   ├── User.php                  # User management class
│   ├── Donor.php                 # Donor management class
│   ├── Donation.php              # Donation management class
│   ├── Campaign.php              # Campaign management class
│   └── functions.php             # Utility functions
├── .htaccess                     # Apache configuration
├── database.sql                  # Database schema
├── index.php                     # Main entry point
└── README.md                     # This file
```

## 🛠️ Setup Instructions

### Prerequisites
- PHP 7.4 or higher
- MySQL 5.7 or higher
- Apache web server
- XAMPP/WAMP/LAMP stack

### Installation Steps

1. **Download/Clone the Project**
   ```bash
   # Clone or download the project to your web server directory
   # For XAMPP: C:\xampp\htdocs\donation-cms\
   # For WAMP: C:\wamp\www\donation-cms\
   # For LAMP: /var/www/html/donation-cms/
   ```

2. **Configure Database**
   - Open `config/database.php`
   - Update database credentials:
     ```php
     define('DB_HOST', 'localhost');
     define('DB_NAME', 'donation_cms');
     define('DB_USER', 'root');        // Your MySQL username
     define('DB_PASS', '');            // Your MySQL password
     ```
   - **Note**: The `BASE_URL` is automatically configured based on your server setup and will work without port numbers (e.g., `http://localhost/donation-cms` instead of `http://localhost:8080/donation-cms`)

3. **Create Database**
   ```bash
   # Using MySQL command line
   mysql -u root -p
   CREATE DATABASE donation_cms;
   USE donation_cms;
   SOURCE database.sql;
   
   # Or using phpMyAdmin
   # 1. Create new database named 'donation_cms'
   # 2. Import database.sql file
   ```

4. **Configure Web Server**
   - Ensure Apache mod_rewrite is enabled
   - Set proper file permissions (755 for directories, 644 for files)

5. **Access the Application**
   ```
   http://localhost/donation-cms/
   ```

### Default Login Credentials
- **Username**: `admin`
- **Password**: `admin123`

⚠️ **Important**: Change the default password after first login!

## 📖 Usage

### Getting Started
1. Access the application URL
2. Login with admin credentials
3. Start by adding donors using the "Add New Donor" button
4. Record donations using the "Add New Donation" button
5. View and manage data through the respective pages

### Managing Donors
- Navigate to **Donors** page
- Use search functionality to find specific donors
- Click action buttons to view, edit, or delete donors
- Add new donors with complete contact information

### Recording Donations
- Navigate to **Donations** page
- Select donor from dropdown
- Enter donation amount and date
- Choose payment method and campaign (optional)
- Add transaction ID and notes as needed
- Mark receipt status

### Viewing Reports
- Access **Dashboard** for overview statistics
- Use **Reports** page for detailed analytics (under construction)
- Monitor campaign progress and donor retention

## 🎯 Intended Use

This Donation Tracking CMS is designed for:

### Non-Profit Organizations
- Track donor relationships
- Manage fundraising campaigns
- Generate financial reports
- Maintain donor databases

### Charities & Foundations
- Record and track donations
- Manage donor communications
- Monitor campaign effectiveness
- Ensure compliance and transparency

### Fundraising Campaigns
- Organize donation drives
- Track campaign progress
- Manage multiple campaigns
- Generate campaign reports

### Educational Institutions
- Alumni donation tracking
- Scholarship fund management
- Event fundraising
- Donor relationship management

### Religious Organizations
- Tithing and offering tracking
- Special project fundraising
- Member contribution management
- Financial transparency

## 🔧 Customization

### Adding New Features
- Extend existing classes in `includes/` directory
- Add new admin pages in `admin/` directory
- Modify database schema as needed
- Update CSS styles in `assets/css/style.css`

### Database Modifications
- Backup existing data before changes
- Update `database.sql` for new installations
- Modify relevant PHP classes
- Test thoroughly before deployment

### Styling Customization
- Edit `assets/css/style.css` for visual changes
- Modify Bootstrap classes for layout changes
- Update Font Awesome icons as needed
- Customize color scheme in CSS variables

## 🛡️ Security Features

- Password hashing with bcrypt
- SQL injection prevention
- XSS protection
- CSRF token validation
- Input sanitization
- Session management
- Secure file access controls

## 📊 Database Schema

### Core Tables
- **users**: Admin user accounts
- **donors**: Donor information
- **donations**: Donation records
- **campaigns**: Fundraising campaigns

### Key Relationships
- Donations linked to donors and campaigns
- User activity logging
- Soft delete functionality
- Audit trail maintenance


## 🤝 Contributing

This project is maintained by RiverTheme. For customizations, enhancements, or commercial use, please contact RiverTheme for licensing options.

---

# 📄 License

**License for RiverTheme**

RiverTheme makes this project available for demo, instructional, and personal use. You can ask for or buy a license from [RiverTheme.com](https://RiverTheme.com) if you want a pro website, sophisticated features, or expert setup and assistance. A Pro license is needed for production deployments, customizations, and commercial use.

**Disclaimer**

The free version is offered "as is" with no warranty and might not function on all devices or browsers. It might also have some coding or security flaws. For additional information or to get a Pro license, please get in touch with [RiverTheme.com](https://RiverTheme.com).

---

**© 2025 RiverTheme. All rights reserved.** 