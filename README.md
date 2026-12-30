# TAU Blog: Multi-User Blog Platform with REST API and JWT

- **Full name:** Akinwumi Al-Ameen Ajibola
- **Matric no:** 24/10MSS058
- **Course:** TAU-SEN 305, Advanced Web Application Development
- **PHP:** 8.4.1
- **Laravel:** 13.49.0

## Features

- Blade and Bootstrap website: register, login, published posts with pagination, search and category filter
- Users create, edit and delete their own posts, and add or delete their own comments
- REST API under `/api/v1` using JsonResource
- JWT authentication with `php-open-source-saver/jwt-auth`
- Feature tests for JWT and protected routes

## Setup

```bash
git clone https://github.com/Al-Ameen-glitch/tau-sen305-holiday-24-10mss058.git
cd tau-sen305-holiday-24-10mss058
composer install
cp .env.example .env
php artisan key:generate
php artisan jwt:secret
touch database/database.sqlite
php artisan migrate --seed
php artisan serve
```

Open http://127.0.0.1:8000

**Demo login:** demo@example.com / password

## API testing

Import `docs/api_collection.json` into Postman and run requests 01 to 18 in order.

## Tests

```bash
php artisan test
```

## Screenshots

See the `screenshots/` folder.
