# TeaGarden

An e-commerce web application for a tea and teaware store, built with **Laravel 11**, **Filament**, and **Tailwind CSS**.

**Live Demo:** [teagarden.onrender.com](https://teagarden.onrender.com/)

## Features

- Product catalog with 60+ seeded tea and teaware products across 6 categories.
- Shopping cart and order checkout flow.
- **WayForPay** payment gateway integration.
- **Nova Poshta** API integration for delivery options.
- Custom admin panel powered by **Filament** for catalog, orders, and content management.
- Background queue support.
- Dockerized development environment using Docker Compose.

## Tech Stack

| Category | Technologies |
|---|---|
| Backend | PHP 8.4, Laravel 11 |
| Admin Panel | Filament, Livewire |
| Frontend | JavaScript (ES6+), Tailwind CSS, Vite |
| Database | MySQL 8.0, TiDB Cloud (production) |
| Payments | WayForPay |
| Delivery | Nova Poshta API |
| Infrastructure | Docker, Docker Compose, Render |

## Getting Started

### Prerequisites

- Git
- Docker Desktop or Docker Engine
- Docker Compose

### Option 1: Docker (Recommended)

Docker Compose automatically starts the Laravel application and MySQL database.

**1. Clone the repository**

```bash
git clone https://github.com/DimaL-svg/TeaGarden.git
cd TeaGarden
```

**2. Create the environment file**

```bash
cp .env.example .env
```

**3. Build and start the containers**

```bash
docker compose up --build
```

**4. Open the application**

- Storefront: http://localhost:8000
- Admin panel: http://localhost:8000/admin

To stop the containers:

```bash
docker compose down
```

To stop containers and remove the local database volume:

```bash
docker compose down -v
```

### Option 2: Manual Installation

**Prerequisites:**
- PHP 8.3+
- Composer
- Node.js and npm
- MySQL 8.0+

**1. Clone the repository**

```bash
git clone https://github.com/DimaL-svg/TeaGarden.git
cd TeaGarden
```

**2. Install dependencies**

```bash
composer install
npm install
```

**3. Configure the environment**

```bash
cp .env.example .env
php artisan key:generate
```

Update your `.env` file with your database credentials and API configuration:

- Database connection
- WayForPay credentials
- Nova Poshta API key

**4. Run migrations and seed the database**

```bash
php artisan migrate --seed
php artisan storage:link
php artisan filament:assets
```

**5. Build frontend assets**

```bash
npm run build
```

**6. Start the development server**

```bash
php artisan serve
```

The application will be available at http://localhost:8000.

## Project Structure

- `app/` — Application logic, models, and services.
- `database/` — Migrations, factories, and seeders.
- `resources/` — Frontend resources and views.
- `routes/` — Application routes.
- `public/` — Public assets.
- `docker-compose.yml` — Docker services configuration.

## Author

**Dmytro Lytvynenko**

GitHub: [@DimaL-svg](https://github.com/DimaL-svg)
