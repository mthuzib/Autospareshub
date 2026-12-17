# Auto Spares Hub

Auto Spares Hub is a Laravel-based marketplace concept that connects customers with automotive spare-parts suppliers. It supports customer shopping and quotation requests, vendor product and order management, and administrative oversight.

## Features

- Customer registration, login, product browsing and shopping cart.
- Checkout and order records.
- Business registration with administrator approval and rejection.
- Vendor dashboards for managing products, orders and quotation responses.
- Administrative management of businesses, users, products, categories, orders and transactions.
- Customer quotation requests and supplier responses.

## Tech Stack

- **Backend:** PHP 8.2+, Laravel 12
- **Database:** MySQL or another Laravel-supported database
- **Frontend:** Blade, JavaScript, Bootstrap and Vite
- **Additional tooling:** Composer and npm

## Local Setup

1. Clone the repository and enter the project directory:
   ```bash
   git clone https://github.com/mthuzib/Autospareshub.git
   cd Autospareshub
   ```

2. Install dependencies:
   ```bash
   composer install
   npm install
   ```

3. Create your local environment file and application key:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. Configure your database and other required settings in `.env`, then run migrations:
   ```bash
   php artisan migrate
   ```

5. Build frontend assets and start the development server:
   ```bash
   npm run dev
   php artisan serve
   ```

   For a production asset build, run `npm run build`.

## Notes

- Configure database, mail and other service credentials in your local `.env` file. Never commit that file or publish real credentials.
- This repository is a development project; review configuration, access controls and payment/order workflows before using it in production.

## License

No project-specific licence is currently specified.
