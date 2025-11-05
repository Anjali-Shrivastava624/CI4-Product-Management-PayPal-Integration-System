# CI4 Product Management & PayPal Integration System

A modern e-commerce application built with CodeIgniter 4 featuring product management and PayPal payment integration.

## Features

- 🛍️ **Product Management**: CRUD operations for products with image upload
- 💳 **PayPal Integration**: Secure payment processing via PayPal
- 👤 **User Authentication**: Login/Register system with session management
- 📊 **Dashboard**: Analytics with KPI cards (Products, Orders, Revenue)
- 🛒 **My Purchases**: Order history tracking
- 🎨 **Modern UI**: Bootstrap 5 with responsive design

## Installation

1. Clone the repository:
```bash
git clone https://github.com/Anjali-Shrivastava624/CI4-Product-Management-PayPal-Integration-System.git
cd CI4-Product-Management-PayPal-Integration-System
```

2. Install dependencies:
```bash
composer install
```

3. Configure environment:
- Copy `env` file and rename to `.env`
- Update database credentials
- Add PayPal credentials:
```
PAYPAL_CLIENT_ID=your_client_id
PAYPAL_SECRET=your_secret_key
PAYPAL_ENV=sandbox
```

4. Run migrations:
```bash
php spark migrate
```

## PayPal Setup

1. Get your PayPal Client ID and Secret from [PayPal Developer Dashboard](https://developer.paypal.com/)
2. Add them to your `.env` file
3. For testing, use PayPal Sandbox environment

## Usage

### Product Management
- Create products with images, descriptions, and prices
- View all products in a responsive grid layout
- Edit and delete products

### Payment Flow
1. Login to your account
2. Browse products
3. Click on a product to view details
4. Click "🛒 Buy Now via PayPal" button
5. Complete payment via PayPal
6. View order in "My Purchases"

## Technologies Used

- CodeIgniter 4
- Bootstrap 5
- PayPal SDK
- MySQL
- jQuery & Toastr (notifications)

## Project Structure

```
app/
├── Controllers/
│   ├── Auth.php          # Authentication
│   ├── Products.php      # Product CRUD
│   ├── Payments.php      # PayPal integration
│   ├── Orders.php        # Order management
│   └── Dashboard.php     # Dashboard
├── Models/
│   ├── UserModel.php
│   ├── ProductModel.php
│   └── OrderModel.php
├── Views/
│   ├── products/         # Product views
│   ├── payments/         # Payment success/cancel
│   ├── orders/           # My purchases
│   └── auth/             # Login/Register
└── Database/
    └── Migrations/       # Database migrations
```

## License

MIT License

## Author

Anjali Shrivastava
