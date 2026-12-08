# Project Using Laravel 1 — E-Commerce Product Card UI

A Laravel-based e-commerce project focused on building a clean, Nike-inspired product card component — covering the product data layer (migrations, models, seeders) as well as the front-end presentation (Blade components styled with Tailwind CSS).

This is a personal learning/practice project built to strengthen Laravel + Blade + Tailwind skills in a realistic e-commerce context.

## ✨ Features

- **Reusable Product Card component** built with Blade
- **Best Seller badge** (shown conditionally per product)
- **Product image carousel** with dot indicators
- **Product name, description, and price display**
- **Wishlist button** (heart icon toggle)
- **Buy Now** call-to-action button
- **Stock status indicator**
- **Responsive grid layout** for desktop-focused browsing

## 🛠️ Tech Stack

- [Laravel](https://laravel.com) — PHP web application framework
- Blade — Laravel's native templating engine
- [Tailwind CSS](https://tailwindcss.com) — utility-first CSS styling
- [Vite](https://vitejs.dev) — front-end build tooling
- MySQL / SQLite (via Laravel migrations) — product data storage

## 📂 Key Components

- `database/migrations` — Products table schema
- `app/Models` — Product model
- `app/Http/Controllers` — ProductController for handling product data
- `resources/views/components` — ProductCard Blade component
- `database/seeders` — ProductSeeder with sample product data
- `routes/web.php` — Routes for product listing/detail pages

## 🚀 Getting Started

### Prerequisites
- PHP >= 8.1
- Composer
- Node.js & npm
- A local database (MySQL, SQLite, etc.)

### Installation

```bash
# Clone the repository
git clone https://github.com/Ginger2-code/Project-using-larevel1.git
cd Project-using-larevel1

# Install PHP dependencies
composer install

# Install JS dependencies
npm install

# Copy the example environment file and generate an app key
cp .env.example .env
php artisan key:generate

# Configure your database connection in .env, then run migrations
php artisan migrate

# (Optional) Seed sample product data
php artisan db:seed

# Build front-end assets
npm run build
# or, for development with hot reload:
npm run dev
```

### Running the App

```bash
php artisan serve
```

Then visit `http://127.0.0.1:8000` in your browser.

## 📌 Status

This project is a work in progress, built as part of learning Laravel and front-end UI design. Features and structure may continue to change as new concepts are practiced.

## 📄 License

This project is open-sourced for learning purposes under the [MIT license](https://opensource.org/licenses/MIT).
