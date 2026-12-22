# TeaGarden — E-Commerce Tea Store

Full-stack e-commerce web application for a Chinese tea store, built with **Laravel 11**, **Filament**, **Tailwind CSS**, and **MySQL**.

The application features a product catalog with weight and price variants, shopping cart, order checkout, Nova Poshta delivery integration, WayForPay online payments, and an administrative panel.

- **Live Demo:** [teagarden.onrender.com](https://teagarden.onrender.com)
- **Backend:** PHP 8.4, Laravel 11
- **Frontend:** Tailwind CSS, JavaScript, Vite
- **Admin Panel:** Filament
- **Database:** MySQL 8.0 (TiDB Cloud in production)
- **Infrastructure:** Docker, Docker Compose, Render

---

## Features

- Product catalog with categories, subcategories, and weight/price variants.
- Shopping cart and order checkout.
- **Nova Poshta API** integration for selecting cities, branches, and parcel lockers.
- Graceful fallback when the Nova Poshta API key is not configured.
- **WayForPay** online payment integration (Sandbox mode).
- **Filament** admin panel for managing products, categories, and orders.
- Automatic database migrations and seeding during Docker startup.
- Preconfigured local administrator account.

## Local Setup (Docker)

### Prerequisites

- Git
- Docker Desktop or Docker Engine
- Docker Compose

### 1. Clone the repository

```bash
git clone https://github.com/DimaL-svg/TeaGarden.git
cd TeaGarden
```

### 2. Create the environment file

```bash
cp .env.example .env
```

### 3. Build and start containers

```bash
docker compose up --build
```

On startup, the container automatically:

- Generates `APP_KEY` if it is not configured.
- Runs database migrations.
- Seeds the database with 60 products, categories, and a default local admin account.

### 4. Open the application

- **Storefront:** http://localhost:8000
- **Admin Panel:** http://localhost:8000/admin

### Default Local Admin Credentials

| Field | Value |
|---|---|
| Email | `admin@teagarden.local` |
| Password | `holy8975` |

> **Note:** These credentials are intended exclusively for local development. Never use them in a public production environment.

If you encounter a `No application encryption key` error, run:

```bash
docker compose exec app php artisan key:generate
```

Then restart the application container.

## Payment Testing

> **Important:** The project uses the **WayForPay Sandbox** (`test_merch_n1`). Never enter real bank card details during checkout. Use the gateway's officially supported test card details instead.

Example test card:

| Field | Value |
|---|---|
| Card Number | `4242 4242 4242 4242` |
| Expiry Date | Any future date (e.g. `12/28`) |
| CVV | Any 3 digits (e.g. `123`) |

### Local Webhook Limitation

When running locally at `localhost:8000`, WayForPay cannot reach your local server to send payment callbacks.

As a result, orders may remain in the **"Очікує оплати" (Pending Payment)** status in the database and admin panel.

This is expected behavior during local development and does not necessarily indicate a payment integration issue.

## Integrations

- **WayForPay:** Online payment processing with Sandbox support.
- **Nova Poshta:** Delivery location selection through the official API.
- **Filament:** Administrative interface for managing store data.

## Author

**Dmytro Lytvynenko**

[GitHub Profile](https://github.com/DimaL-svg)

[GitHub Repository](https://github.com/DimaL-svg/TeaGarden)
