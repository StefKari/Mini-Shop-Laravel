# Mini Shop App - Mini E-commerce Marketplace API

Laravel 12 REST API application for peer-to-peer marketplace where users can create products and purchase products from other users.

## Features

### Authentication
- JWT (JSON Web Token) authentication
- User registration and login
- Protected API endpoints

### User Management
- New user registration
- Login with JWT token generation
- View all users
- View individual user details

### Product Management
- Create products with name and price
- View all products
- View individual product details
- Automatic duplicate prevention (same user, name, price)

### Order Management
- Create orders to purchase products
- View all orders
- View individual order details
- **Business logic**: Users cannot purchase their own products

## Technology Stack

- **Framework**: Laravel 12.0
- **Authentication**: JWT (tymon/jwt-auth v2.1)
- **Database**: MySQL
- **PHP**: 8.2+
- **Testing**: PHPUnit 11.0
- **Code Style**: Laravel Pint 1.13

## Requirements

- PHP 8.2 or higher
- Composer 2.x
- MySQL 5.7+ or MariaDB 10.3+
- Extensions: OpenSSL, PDO, Mbstring, Tokenizer, XML, Ctype, JSON, BCMath

## Installation

```bash
# Clone repository
git clone <repository-url>
cd mini-app-laravel

# Install dependencies (requires PHP 8.2+)
composer install

# Create .env file
cp .env.example .env

# Generate application key
php artisan key:generate

# Generate JWT secret
php artisan jwt:secret

# Configure database in .env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=qwertify
DB_USERNAME=root
DB_PASSWORD=

# Create database and run migrations
php artisan migrate

# Start application
php artisan serve
```

## API Endpoints

### Authentication (Public)

| Method | Endpoint | Description |
|--------|----------|-------------|
| POST | `/api/register` | Register new user |
| POST | `/api/login` | Login and get JWT token |

**Registration example:**
```json
POST /api/register
{
  "name": "Slobodan Petrovic",
  "email": "sloba@example.com",
  "password": "sloba12345"
}
```

**Login example:**
```json
POST /api/login
{
  "email": "sloba@example.com",
  "password": "sloba12345"
}
```

**Response:**
```json
{
  "success": true,
  "token": "eyJ0eXAiOiJKV1QiLCJhbGc..."
}
```

### Users (Requires JWT)

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/api/users` | List all users |
| GET | `/api/user/{id}` | Get user details |

### Products (Requires JWT)

| Method | Endpoint | Description |
|--------|----------|-------------|
| POST | `/api/product/create` | Create product |
| GET | `/api/products` | List all products |
| GET | `/api/product/{id}` | Get product details |

**Create product example:**
```json
POST /api/product/create
Headers: Authorization: Bearer <jwt_token>
{
  "user_id": 1,
  "name": "Termostat Devi",
  "price": "520e"
}
```

### Orders (Requires JWT)

| Method | Endpoint | Description |
|--------|----------|-------------|
| POST | `/api/order/create` | Create order |
| GET | `/api/orders` | List all orders |
| GET | `/api/order/{id}` | Get order details |

**Create order example:**
```json
POST /api/order/create
Headers: Authorization: Bearer <jwt_token>
{
  "user_id": 2,
  "product_id": 5
}
```

## Authentication

All protected endpoints require JWT token in header:

```
Authorization: Bearer <your_jwt_token>
```

**Token TTL**: 60 minutes
**Refresh TTL**: 14 days

## Database Structure

### Users
- `id` - Unique identifier
- `name` - User name
- `email` - Email (unique)
- `password` - Encrypted password
- `locale` - Language preference (optional)

### Products
- `id` - Unique identifier
- `user_id` - Product owner
- `name` - Product name
- `price` - Product price

### Orders
- `id` - Unique identifier
- `user_id` - Buyer
- `product_id` - Purchased product

## Business Rules

1. **Product duplicates**: Users cannot create identical products (same name and price)
2. **Self-purchase prevention**: Users cannot purchase their own products
3. **Authentication**: All product and order endpoints require JWT token

## API Responses

**Success response:**
```json
{
  "success": true,
  "message": "Action completed successfully",
  "data": { }
}
```

**Error response:**
```json
{
  "success": false,
  "message": "Error description"
}
```

## Development

```bash
# Start development server
php artisan serve

# Run tests (if available)
php artisan test
```

## License

Open-source application.
