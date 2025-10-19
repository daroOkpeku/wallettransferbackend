# Backend API Setup

This backend API is built with **Laravel Passport**. Follow the instructions below to set up and run the application.

## Installation

1. **Install dependencies**

```bash
composer install
php artisan install:api --passport
php artisan passport:keys
php artisan serve
php artisan schedule:run
php artisan queue:work
```
