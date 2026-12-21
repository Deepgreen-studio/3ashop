# 3ashop

3ashop is a point of sale and inventory management application built with Laravel 13 and PHP 8.4, based on Ultimate POS.

## Features

- Fast POS screen with product grid, cart, discounts, tax and multiple payment methods
- Stock management: purchases, opening stock, adjustments, transfers and returns
- Sales, purchase, expense and profit/loss reports
- Hand cash tracking per location and staff
- Multi-location and role-based user access

## Installation

1. Copy `.env.example` to `.env` and set your database credentials.
2. Install dependencies: `composer install`
3. Generate the app key: `php artisan key:generate`
4. Run migrations: `php artisan migrate --seed`
5. Start the server: `php artisan serve`

## Security Vulnerabilities

If you discover a security vulnerability, please send an e-mail to haqueamirul25@gmail.com. All security vulnerabilities will be promptly addressed.

## Author

Amirul Haque — [haqueamirul25@gmail.com](mailto:haqueamirul25@gmail.com)
