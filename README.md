# Laravel E-Commerce RESTful API

A secure and scalable RESTful API for e-commerce applications, built with **Laravel 11**. Features Sanctum authentication, a persistent shopping cart, inventory control, an atomic checkout flow, and Stripe payment integration.

## Features

- **Authentication & Security** – Registration, login, and token-based protection via Laravel Sanctum.
- **Product & Category Management** – Dynamic catalog listing, detailed views, and automatic stock tracking.
- **Shopping Cart** – Persistent, user-based cart (add / update / remove) with real-time stock validation.
- **Order Processing & Checkout** – Atomic checkout handling, order total calculation, and status tracking.
- **Payments** – Integration-ready for Stripe Checkout API.

## Tech Stack

| Layer | Technology |
|---|---|
| Framework | Laravel 11.x |
| Language | PHP 8.2+ |
| Auth | Laravel Sanctum |
| Database | MySQL / SQLite |
| Payments | Stripe |
| API Testing | Postman |

## Getting Started

### Prerequisites
- PHP >= 8.2
- Composer
- MySQL or SQLite
- Stripe API keys (for payment testing)

### Installation

```bash
git clone https://github.com/Hassanmekawy/e-commerce-api.git
cd e-commerce-api
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
# Add STRIPE_KEY and STRIPE_SECRET to .env
php artisan serve
```

## API Endpoints

| Method | Endpoint | Description |
|---|---|---|
| POST | `/api/register` | Register a new user |
| POST | `/api/login` | Authenticate and receive a Sanctum token |
| GET | `/api/products` | List products (with category filtering) |
| GET | `/api/products/{id}` | Product detail |
| POST | `/api/cart` | Add item to cart |
| PUT | `/api/cart/{id}` | Update cart item quantity |
| DELETE | `/api/cart/{id}` | Remove item from cart |
| POST | `/api/checkout` | Create an order and initiate Stripe payment |
| GET | `/api/orders` | List authenticated user's orders |

## Postman Collection

A Postman collection with all endpoints and example requests is available at: `docs/postman_collection.json` *(add link once exported)*.

## License

This project is open-sourced for portfolio and learning purposes.
