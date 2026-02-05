# BidBid - Online Auction Platform

## 📋 What is BidBid?

**BidBid** is a complete online auction platform where users can buy and sell products through competitive bidding. It's a web-based system that connects buyers and sellers in a secure and user-friendly environment.

## 🎯 What This Website Does

### For Buyers (Users):
- **Browse Products**: View available items organized by categories (cars, jewelry, houses, collectibles, etc.)
- **Place Bids**: Participate in live auctions by placing bids on products
- **Track Auctions**: Monitor active bids and auction status
- **Make Payments**: Complete secure transactions for won auctions
- **File Complaints**: Report issues through the complaint system

### For Sellers:
- **List Products**: Create product listings with images, descriptions, and starting prices
- **Manage Auctions**: Convert products to active bids with time durations
- **Monitor Sales**: Track auction progress and bids in real-time
- **Handle Transactions**: Process payments from winning bidders

### For Administrators:
- **Manage Products**: Create, edit, and delete product listings
- **Convert to Bids**: Transform products into active auction bids
- **User Management**: Oversee all users, sellers, and system activities
- **System Control**: Full administrative control over the platform

### Additional Features:
- **Complaint System**: Dedicated complaint officers handle user and seller disputes
- **Customer Support**: Support agents assist users with inquiries and issues
- **Secure Authentication**: User registration, login, and session management
- **Payment Processing**: Integrated payment system for completed auctions

## 🛠️ Technology Stack

- **Frontend**: HTML, CSS, JavaScript
- **Backend**: PHP
- **Database**: MySQL
- **Server**: Apache (via XAMPP/WAMP) or PHP built-in server

## 🚀 Quick Start

1. **Install XAMPP** (includes PHP, MySQL, Apache)
2. **Start Services**: Apache and MySQL from XAMPP Control Panel
3. **Setup Database**: 
   - Create database `auc`
   - Import `sql/database.sql`
4. **Copy Project**: Place in `C:\xampp\htdocs\`
5. **Access**: Open `http://localhost/MLB_03.02_07/` in your browser

For detailed setup instructions, see [RUN_PROJECT_STEPS.md](RUN_PROJECT_STEPS.md)

## 📁 Project Structure

```
MLB_03.02_07/
├── admin/              # Admin dashboard and management
├── seller/             # Seller dashboard and profile
├── user/               # User complaint system
├── complain-officer/   # Complaint handling system
├── custermer-support/  # Customer support interface
├── register/           # User registration
├── include/            # Database connection and functions
├── sql/                # Database schema and data
├── styles/             # CSS stylesheets
├── js/                 # JavaScript files
├── images/             # Images and assets
└── index.php           # Home page
```

## 👥 User Roles

1. **Guest/User**: Browse products, place bids, make payments
2. **Seller**: List products, manage auctions, handle sales
3. **Admin**: Full system administration
4. **Complaint Officer**: Handle user and seller complaints
5. **Customer Support Agent**: Assist users with support requests

## 🔐 Default Accounts

Default accounts are created in the database. Check `sql/database.sql` for initial user data.

## 📝 Features

✅ User Registration & Authentication  
✅ Product Listing & Management  
✅ Live Auction Bidding System  
✅ Payment Processing  
✅ Complaint Management System  
✅ Customer Support Interface  
✅ Admin Dashboard  
✅ Seller Dashboard  
✅ Category-based Product Organization  
✅ Real-time Auction Tracking  

## 📄 License

This project is created for educational purposes.

## 👨‍💻 Development Team

- Mithun - CEO
- Biyuni - Lead Designer  
- Kaveen - Senior Developer
- Himasha - Product Manager
- Trishan - Customer Support Lead

---

**Note**: This is a web-based auction platform built with PHP and MySQL. Make sure to configure your database connection in `include/connection.php` before running.


